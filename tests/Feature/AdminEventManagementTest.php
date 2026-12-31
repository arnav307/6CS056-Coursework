<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminEventManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createEvent(array $overrides = []): Event
    {
        return Event::create(array_merge([
            'title' => 'Campus Tech Talk',
            'description' => 'An introduction to modern web development.',
            'category' => 'Seminar',
            'date' => '2027-02-10',
            'time' => '15:00:00',
            'location' => 'Auditorium A',
            'capacity' => 50,
        ], $overrides));
    }

    public function test_guest_is_redirected_to_login_for_all_admin_event_routes(): void
    {
        $event = $this->createEvent();

        $this->get(route('admin.events.index'))->assertRedirect(route('login'));
        $this->get(route('admin.events.create'))->assertRedirect(route('login'));
        $this->post(route('admin.events.store'), [])->assertRedirect(route('login'));
        $this->get(route('admin.events.edit', $event))->assertRedirect(route('login'));
        $this->put(route('admin.events.update', $event), [])->assertRedirect(route('login'));
        $this->delete(route('admin.events.destroy', $event))->assertRedirect(route('login'));
    }

    public function test_student_receives_forbidden_for_all_admin_event_routes(): void
    {
        $student = User::factory()->create();
        $event = $this->createEvent();

        $this->actingAs($student)->get(route('admin.events.index'))->assertForbidden();
        $this->actingAs($student)->get(route('admin.events.create'))->assertForbidden();
        $this->actingAs($student)->post(route('admin.events.store'), [])->assertForbidden();
        $this->actingAs($student)->get(route('admin.events.edit', $event))->assertForbidden();
        $this->actingAs($student)->put(route('admin.events.update', $event), [])->assertForbidden();
        $this->actingAs($student)->delete(route('admin.events.destroy', $event))->assertForbidden();
    }

    public function test_admin_can_view_event_management_page_and_navigation_link(): void
    {
        $admin = User::factory()->admin()->create();
        $student = User::factory()->create();
        $event = $this->createEvent(['title' => 'Robotics Expo']);

        $this->actingAs($admin)
            ->get(route('admin.events.index'))
            ->assertOk()
            ->assertSee('Manage Events')
            ->assertSee('Robotics Expo');

        $this->actingAs($student)
            ->get(route('events.index'))
            ->assertOk()
            ->assertDontSee(route('admin.events.index'));
    }

    public function test_admin_can_create_an_event(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.events.create'))
            ->assertOk()
            ->assertSee('Add Event');

        $payload = [
            'title' => 'Spring Hackathon',
            'description' => 'Build something awesome in 24 hours.',
            'category' => 'Tech',
            'date' => '2027-04-15',
            'time' => '09:00',
            'location' => 'Innovation Hub',
            'capacity' => 120,
        ];

        $this->actingAs($admin)
            ->post(route('admin.events.store'), $payload)
            ->assertRedirect(route('admin.events.index'))
            ->assertSessionHas('success', 'Event created successfully.');

        $this->assertDatabaseHas('events', [
            'title' => 'Spring Hackathon',
            'category' => 'Tech',
            'date' => '2027-04-15',
            'location' => 'Innovation Hub',
            'capacity' => 120,
        ]);
    }

    public function test_admin_event_creation_validates_required_fields(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.events.store'), [
                'title' => '',
                'capacity' => 0,
            ])
            ->assertSessionHasErrors(['title', 'description', 'category', 'date', 'time', 'location', 'capacity']);
    }

    public function test_admin_can_edit_an_event(): void
    {
        $admin = User::factory()->admin()->create();
        $event = $this->createEvent();

        $this->actingAs($admin)
            ->get(route('admin.events.edit', $event))
            ->assertOk()
            ->assertSee($event->title);

        $updatedPayload = [
            'title' => 'Updated Tech Talk',
            'description' => 'Updated description for the talk.',
            'category' => 'Workshop',
            'date' => '2027-03-20',
            'time' => '16:30',
            'location' => 'Room 404',
            'capacity' => 75,
        ];

        $this->actingAs($admin)
            ->put(route('admin.events.update', $event), $updatedPayload)
            ->assertRedirect(route('admin.events.index'))
            ->assertSessionHas('success', 'Event updated successfully.');

        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'title' => 'Updated Tech Talk',
            'category' => 'Workshop',
            'date' => '2027-03-20',
            'location' => 'Room 404',
            'capacity' => 75,
        ]);
    }

    public function test_admin_can_delete_an_event(): void
    {
        $admin = User::factory()->admin()->create();
        $event = $this->createEvent(['title' => 'Cancelled Meetup']);

        $this->actingAs($admin)
            ->delete(route('admin.events.destroy', $event))
            ->assertRedirect(route('admin.events.index'))
            ->assertSessionHas('success', 'Event deleted successfully.');

        $this->assertDatabaseMissing('events', [
            'id' => $event->id,
        ]);
    }
}
