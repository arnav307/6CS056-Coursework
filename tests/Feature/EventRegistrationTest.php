<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventRegistrationTest extends TestCase
{
    use RefreshDatabase;

    private function createEvent(int $capacity = 10): Event
    {
        return Event::create([
            'title' => 'Campus Tech Talk',
            'description' => 'An introduction to modern web development.',
            'category' => 'Seminar',
            'date' => '2027-02-10',
            'time' => '15:00:00',
            'location' => 'Auditorium A',
            'capacity' => $capacity,
        ]);
    }

    public function test_guest_is_redirected_to_login_when_attempting_to_register_for_event(): void
    {
        $event = $this->createEvent();

        $response = $this->post(route('events.register', $event));

        $response->assertRedirect(route('login'));
        $this->assertDatabaseCount('registrations', 0);
    }

    public function test_authenticated_student_can_register_for_an_event(): void
    {
        $student = User::factory()->create();
        $event = $this->createEvent(capacity: 5);

        $response = $this->actingAs($student)->post(route('events.register', $event));

        $response->assertRedirect(route('events.show', $event));
        $response->assertSessionHas('success', 'You have successfully registered for this event.');

        $this->assertDatabaseHas('registrations', [
            'user_id' => $student->id,
            'event_id' => $event->id,
            'status' => 'registered',
        ]);
    }

    public function test_duplicate_registration_is_prevented(): void
    {
        $student = User::factory()->create();
        $event = $this->createEvent(capacity: 5);

        Registration::create([
            'user_id' => $student->id,
            'event_id' => $event->id,
            'status' => 'registered',
        ]);

        $response = $this->actingAs($student)->post(route('events.register', $event));

        $response->assertRedirect(route('events.show', $event));
        $response->assertSessionHas('error', 'You are already registered for this event.');

        $this->assertDatabaseCount('registrations', 1);
    }

    public function test_event_capacity_is_enforced(): void
    {
        $firstStudent = User::factory()->create();
        $secondStudent = User::factory()->create();
        $event = $this->createEvent(capacity: 1);

        Registration::create([
            'user_id' => $firstStudent->id,
            'event_id' => $event->id,
            'status' => 'registered',
        ]);

        $response = $this->actingAs($secondStudent)->post(route('events.register', $event));

        $response->assertRedirect(route('events.show', $event));
        $response->assertSessionHas('error', 'This event has reached its maximum capacity.');

        $this->assertDatabaseCount('registrations', 1);
        $this->assertDatabaseMissing('registrations', [
            'user_id' => $secondStudent->id,
            'event_id' => $event->id,
        ]);
    }

    public function test_non_student_cannot_register_for_an_event(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $event = $this->createEvent(capacity: 5);

        $response = $this->actingAs($admin)->post(route('events.register', $event));

        $response->assertForbidden();
        $this->assertDatabaseCount('registrations', 0);
    }

    public function test_event_details_page_reflects_registration_and_capacity_state(): void
    {
        $student = User::factory()->create();
        $otherStudent = User::factory()->create();
        $event = $this->createEvent(capacity: 1);

        $this->get(route('events.show', $event))
            ->assertOk()
            ->assertSee('1 spot remaining')
            ->assertSee('log in');

        $this->actingAs($student)
            ->get(route('events.show', $event))
            ->assertOk()
            ->assertSee('Register for Event');

        Registration::create([
            'user_id' => $student->id,
            'event_id' => $event->id,
            'status' => 'registered',
        ]);

        $this->actingAs($student)
            ->get(route('events.show', $event))
            ->assertOk()
            ->assertSee('0 spots remaining')
            ->assertSee('You are registered for this event.');

        $this->actingAs($otherStudent)
            ->get(route('events.show', $event))
            ->assertOk()
            ->assertSee('This event is at full capacity.');
    }
}
