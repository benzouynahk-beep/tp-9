<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Event;
use App\Models\Participant;
use App\Models\Speaker;
use Illuminate\Support\Facades\Hash; 

class DatabaseSeeder extends Seeder
{
    public function run()
    {
    
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'), 
            'is_admin' => true,
        ]);

        
        User::factory(5)->create();

       
        Speaker::factory(10)->create();

       
        Participant::factory(20)->create();

        
        Event::factory(10)->create()->each(function ($event) {
            $speakers = Speaker::inRandomOrder()->take(rand(2,5))->pluck('id');
            $event->speakers()->attach($speakers);

            $participants = Participant::inRandomOrder()->take(rand(5,10))->pluck('id');
            $event->participants()->attach($participants->mapWithKeys(function($id){
                return [$id => ['registered_at' => now()]];
            }));
        });
    }
}
