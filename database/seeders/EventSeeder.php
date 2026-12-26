<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $events = [
            [
                'title' => 'AI & Machine Learning Workshop',
                'description' => 'Hands-on session covering neural networks, prompt engineering, and practical ML workflows using Python.',
                'category' => 'Workshop',
                'date' => '2027-01-15',
                'time' => '14:00:00',
                'location' => 'Engineering Building, Room 302',
                'capacity' => 60,
            ],
            [
                'title' => 'Campus Hackathon 2027',
                'description' => 'A 24-hour coding marathon where student teams build innovative solutions to real-world campus challenges.',
                'category' => 'Tech',
                'date' => '2027-01-22',
                'time' => '09:00:00',
                'location' => 'Innovation Hub, Main Hall',
                'capacity' => 150,
            ],
            [
                'title' => 'Spring Career & Internship Fair',
                'description' => 'Meet recruiters from leading tech, finance, and engineering companies for summer internships and graduate roles.',
                'category' => 'Career',
                'date' => '2027-02-03',
                'time' => '10:30:00',
                'location' => 'Student Union Grand Ballroom',
                'capacity' => 300,
            ],
            [
                'title' => 'Acoustic Night at the Quad',
                'description' => 'An evening of live acoustic performances by student bands and solo artists under the stars.',
                'category' => 'Music',
                'date' => '2027-02-10',
                'time' => '18:30:00',
                'location' => 'Central Campus Quad',
                'capacity' => 200,
            ],
            [
                'title' => 'Intramural 5-a-Side Football Cup',
                'description' => 'Friendly inter-departmental knockout football tournament. Register your squad and compete for the campus trophy.',
                'category' => 'Sports',
                'date' => '2027-02-18',
                'time' => '15:00:00',
                'location' => 'University Sports Complex, Pitch A',
                'capacity' => 120,
            ],
            [
                'title' => 'Cybersecurity Capture The Flag',
                'description' => 'Test your penetration testing, cryptography, and reverse engineering skills in a beginner-friendly CTF.',
                'category' => 'Tech',
                'date' => '2027-02-25',
                'time' => '13:00:00',
                'location' => 'Computer Science Lab 104',
                'capacity' => 50,
            ],
            [
                'title' => 'Startup Founders Fireside Chat',
                'description' => 'Alumni founders share lessons on fundraising, product-market fit, and launching a startup while at university.',
                'category' => 'Seminar',
                'date' => '2027-03-04',
                'time' => '17:00:00',
                'location' => 'Business School Auditorium',
                'capacity' => 180,
            ],
            [
                'title' => 'International Cultural Showcase',
                'description' => 'Celebrate campus diversity with traditional food stalls, dance performances, and cultural exhibits.',
                'category' => 'Cultural',
                'date' => '2027-03-12',
                'time' => '12:00:00',
                'location' => 'University Plaza',
                'capacity' => 250,
            ],
        ];

        foreach ($events as $event) {
            Event::updateOrCreate(
                [
                    'title' => $event['title'],
                    'date' => $event['date'],
                ],
                $event
            );
        }
    }
}
