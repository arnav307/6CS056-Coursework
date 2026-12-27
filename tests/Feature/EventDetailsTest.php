<?php

namespace Tests\Feature;

use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventDetailsTest extends TestCase
{
    use RefreshDatabase;

    public function test_events_index_includes_view_details_link_for_each_event(): void
    {
        $event = Event::create([
            'title' => 'AI & Machine Learning Workshop',
            'description' => 'Hands-on session covering neural networks.',
            'category' => 'Workshop',
            'date' => '2027-01-15',
            'time' => '14:00:00',
            'location' => 'Engineering Building, Room 302',
            'capacity' => 60,
        ]);

        $response = $this->get(route('events.index'));

        $response->assertOk();
        $response->assertSee('View details');
        $response->assertSee(route('events.show', $event));
    }

    public function test_event_details_page_displays_complete_event_information(): void
    {
        $event = Event::create([
            'title' => 'Campus Hackathon 2027',
            'description' => 'A 24-hour coding marathon where student teams build solutions.',
            'category' => 'Tech',
            'date' => '2027-01-22',
            'time' => '09:00:00',
            'location' => 'Innovation Hub, Main Hall',
            'capacity' => 150,
        ]);

        $response = $this->get(route('events.show', $event));

        $response->assertOk();
        $response->assertSee('Campus Hackathon 2027');
        $response->assertSee('A 24-hour coding marathon where student teams build solutions.');
        $response->assertSee('Tech');
        $response->assertSee('Friday, Jan 22, 2027');
        $response->assertSee('9:00 AM');
        $response->assertSee('Innovation Hub, Main Hall');
        $response->assertSee('150');
        $response->assertSee(route('events.index'));
    }

    public function test_invalid_event_ids_return_not_found(): void
    {
        $this->get('/events/999999')->assertNotFound();
        $this->get('/events/invalid-id')->assertNotFound();
    }
}
