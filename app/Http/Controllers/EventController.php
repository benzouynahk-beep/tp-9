<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Speaker;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PDF;
class EventController extends Controller
{
   
  public function index(Request $request)
{
    $query = Event::query();
    if ($request->filled('search')) {
        $search = $request->input('search');
        $query->where('title', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhere('location', 'like', "%{$search}%");
    }

   
    $events = $query->orderBy('date', 'desc')->paginate(10);

    return view('events.index', compact('events'));
}

public function edit(Event $event)
{
    $this->authorize('update', $event); 
    $speakers = Speaker::all();
    return view('events.edit', compact('event','speakers'));
}



   
    public function create()
    {
        $speakers = Speaker::all();
        return view('events.create', compact('speakers'));
    }

   
   public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'date' => 'required|date',
        'location' => 'required|string|max:255',
        'speakers' => 'nullable|array',
        'speakers.*' => 'exists:speakers,id',
    ]);

    $event = Event::create([
        'title' => $request->title,
        'description' => $request->description,
        'date' => $request->date,
        'location' => $request->location,
        'user_id' => Auth::id(),
    ]);

  
    if($request->speakers){
        $event->speakers()->sync($request->speakers);
    }

    return redirect()->route('events.index')->with('success','Event créé !');
}

 
    public function show(Event $event)
    {
        $event->load('participants','speakers');
        return view('events.show', compact('event'));
    }


     

   public function update(Request $request, Event $event)
{
    $this->authorize('update', $event);

    $request->validate([
        'title' => 'required|string|max:255',
        'date' => 'required|date',
        'location' => 'required|string|max:255',
        'speakers' => 'nullable|array',
        'speakers.*' => 'exists:speakers,id',
    ]);

    $event->update($request->only(['title','description','date','location']));

    if($request->speakers){
        $event->speakers()->sync($request->speakers);
    } else {
        $event->speakers()->detach();
    }

    return redirect()->route('events.index')->with('success','Event modifié !');
}


  public function destroy(Event $event)
{
    $this->authorize('delete', $event);

    $event->delete();
    return redirect()->route('events.index')->with('success','Event supprimé !');
}

    

public function generatePDF(Event $event)
{
    $event->load('participants','speakers');
    $pdf = PDF::loadView('events.pdf', compact('event'));
    return $pdf->download($event->title . '_details.pdf');
}


}
