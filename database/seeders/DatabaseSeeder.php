<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Category;
use App\Models\Difficulty;
use App\Models\Course;
use App\Models\CourseSession;

class DatabaseSeeder extends Seeder

{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'trainer1@example.com'],
            [
                'name' => 'Test Trainer',
                'password' => Hash::make('password'),
                'role' => 'trainer',
                'bio' => 'Erfahrener Fitnesstrainer für Kurse im Bereich Kraft und Ausdauer.',
                'phone' => '+43 660 1234567',
                'contact_email' => 'trainer1@example.com',
            ]
        );

        User::updateOrCreate(
            ['email' => 'participant1@example.com'],
            [
                'name' => 'Test Teilnehmer',
                'password' => Hash::make('password'),
                'role' => 'participant',
            ]
        );
        $categories = [
            ['name' => 'Yoga', 'slug' => 'yoga', 'description' => 'Kurse für Beweglichkeit, Entspannung und Körperbewusstsein.'],
            ['name' => 'Krafttraining', 'slug' => 'krafttraining', 'description' => 'Training zum Aufbau von Kraft und Muskulatur.'],
            ['name' => 'Ausdauer', 'slug' => 'ausdauer', 'description' => 'Kurse zur Verbesserung der Kondition.'],
            ['name' => 'Mobility', 'slug' => 'mobility', 'description' => 'Beweglichkeit, Stabilität und Prävention.'],
            ['name' => 'HIIT', 'slug' => 'hiit', 'description' => 'Intensives Intervalltraining.'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }

        $difficulties = [
            ['name' => 'Anfänger', 'slug' => 'anfaenger', 'sort_order' => 1],
            ['name' => 'Fortgeschritten', 'slug' => 'fortgeschritten', 'sort_order' => 2],
            ['name' => 'Profi', 'slug' => 'profi', 'sort_order' => 3],
        ];

        foreach ($difficulties as $difficulty) {
            Difficulty::updateOrCreate(
                ['slug' => $difficulty['slug']],
                $difficulty
            );
        }
        $trainer = User::where('email', 'trainer1@example.com')->first();

        $yoga = Category::where('slug', 'yoga')->first();
        $mobility = Category::where('slug', 'mobility')->first();
        $kraft = Category::where('slug', 'krafttraining')->first();
        $ausdauer = Category::where('slug', 'ausdauer')->first();

        $anfaenger = Difficulty::where('slug', 'anfaenger')->first();
        $fortgeschritten = Difficulty::where('slug', 'fortgeschritten')->first();

        $course1 = Course::updateOrCreate(
            ['title' => 'Morning Yoga'],
            [
                'user_id' => $trainer->id,
                'difficulty_id' => $anfaenger->id,
                'description' => 'Ein entspannter Yoga-Kurs für den Start in den Tag.',
                'location' => 'Fitnessraum 1',
                'max_participants' => 12,
                'price' => 15,
                'requirements' => 'Bequeme Kleidung und Matte mitbringen.',
                'is_public' => true,
            ]
        );

        $course1->categories()->sync([
            $yoga->id,
            $mobility->id,
        ]);

        CourseSession::updateOrCreate(
            [
                'course_id' => $course1->id,
                'starts_at' => '2026-06-10 09:00:00',
            ],
            [
                'duration_minutes' => 60,
                'note' => 'Bitte 10 Minuten früher erscheinen.',
                'status' => 'planned',
            ]
        );

        CourseSession::updateOrCreate(
            [
                'course_id' => $course1->id,
                'starts_at' => '2026-06-17 09:00:00',
            ],
            [
                'duration_minutes' => 60,
                'note' => 'Fortsetzung des Morning-Yoga-Kurses.',
                'status' => 'planned',
            ]
        );

        $course2 = Course::updateOrCreate(
            ['title' => 'Functional Strength'],
            [
                'user_id' => $trainer->id,
                'difficulty_id' => $fortgeschritten->id,
                'description' => 'Krafttraining mit funktionalen Übungen für den ganzen Körper.',
                'location' => 'Kraftraum',
                'max_participants' => 8,
                'price' => 18,
                'requirements' => 'Sportkleidung und Trinkflasche mitbringen.',
                'is_public' => true,
            ]
        );

        $course2->categories()->sync([
            $kraft->id,
            $ausdauer->id,
        ]);

        CourseSession::updateOrCreate(
            [
                'course_id' => $course2->id,
                'starts_at' => '2026-06-12 18:00:00',
            ],
            [
                'duration_minutes' => 75,
                'note' => 'Intensives Ganzkörpertraining.',
                'status' => 'planned',
            ]
        );
    }
}
