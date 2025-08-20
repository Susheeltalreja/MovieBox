<?php

namespace Database\Seeders;

use App\Models\Register;
use App\Models\Review;
use App\Models\Show;
use App\Models\Ticket;
use App\Models\User;
use App\Models\Movie;
use App\Models\Booking;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        /*         User::factory()->create([
                    'name' => 'Test User',
                    'email' => 'test@example.com',
                ]); */
             Movie::factory(50)->create();
             Show::factory(50)->create()->each(function ($show) {
                 $ticket = Ticket::factory()->make();
                 $ticket->show_id = $show->Show_Id;
                 $ticket->save();
             });
             Booking::factory(50)->create();
             Review::factory(50)->create();
    }
}
