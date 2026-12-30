<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createEvent(string $title = 'Campus Tech Talk', int $capacity = 5): Event
    {
        return Event::create([
            'title' => $title,
            'description' => 'An introduction to modern web development.',
            'category' => 'Seminar',
            'date' => '2027-02-10',
            'time' => '15:00:00',
            'location' => 'Auditorium A',
            'capacity' => $capacity,
        ]);
    }

    public function test_guest_is_redirected_to_login_when_accessing_registrations_or_cancelling(): void
    {
        $student = User::factory()->create();
        $event = $this->createEvent();
        $registration = Registration::create([
            'user_id' => $student->id,
            'event_id' => $event->id,
            'status' => 'registered',
        ]);

        $this->get(route('registrations.index'))
            ->assertRedirect(route('login'));

        $this->delete(route('registrations.destroy', $registration))
            ->assertRedirect(route('login'));

        $this->assertDatabaseHas('registrations', [
            'id' => $registration->id,
            'status' => 'registered',
        ]);
    }

    public function test_non_student_cannot_access_registrations_or_cancel(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create();
        $event = $this->createEvent();
        $registration = Registration::create([
            'user_id' => $student->id,
            'event_id' => $event->id,
            'status' => 'registered',
        ]);

        $this->actingAs($admin)
            ->get(route('registrations.index'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->delete(route('registrations.destroy', $registration))
            ->assertForbidden();
    }

    public function test_student_sees_empty_state_when_they_have_no_registrations(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)
            ->get(route('registrations.index'))
            ->assertOk()
            ->assertSee('No registrations yet');
    }

    public function test_student_sees_only_their_own_registrations_and_statuses(): void
    {
        $student = User::factory()->create();
        $otherStudent = User::factory()->create();

        $registeredEvent = $this->createEvent('AI Workshop');
        $cancelledEvent = $this->createEvent('Robotics Meetup');
        $otherEvent = $this->createEvent('Private Seminar');

        Registration::create([
            'user_id' => $student->id,
            'event_id' => $registeredEvent->id,
            'status' => 'registered',
        ]);

        Registration::create([
            'user_id' => $student->id,
            'event_id' => $cancelledEvent->id,
            'status' => 'cancelled',
        ]);

        Registration::create([
            'user_id' => $otherStudent->id,
            'event_id' => $otherEvent->id,
            'status' => 'registered',
        ]);

        $this->actingAs($student)
            ->get(route('registrations.index'))
            ->assertOk()
            ->assertSee('AI Workshop')
            ->assertSee('Registered')
            ->assertSee('Robotics Meetup')
            ->assertSee('Cancelled')
            ->assertDontSee('Private Seminar');
    }

    public function test_student_can_cancel_their_own_registration_and_free_capacity(): void
    {
        $student = User::factory()->create();
        $otherStudent = User::factory()->create();
        $event = $this->createEvent('Limited Workshop', capacity: 1);

        $registration = Registration::create([
            'user_id' => $student->id,
            'event_id' => $event->id,
            'status' => 'registered',
        ]);

        $response = $this->actingAs($student)
            ->delete(route('registrations.destroy', $registration));

        $response->assertRedirect(route('registrations.index'));
        $response->assertSessionHas('success', 'Your registration has been cancelled.');

        $this->assertDatabaseHas('registrations', [
            'id' => $registration->id,
            'status' => 'cancelled',
        ]);

        $this->actingAs($otherStudent)
            ->post(route('events.register', $event))
            ->assertRedirect(route('events.show', $event))
            ->assertSessionHas('success', 'You have successfully registered for this event.');

        $this->assertDatabaseHas('registrations', [
            'user_id' => $otherStudent->id,
            'event_id' => $event->id,
            'status' => 'registered',
        ]);
    }

    public function test_student_can_cancel_from_event_page_and_reregister(): void
    {
        $student = User::factory()->create();
        $event = $this->createEvent('Design Sprint', capacity: 2);

        $registration = Registration::create([
            'user_id' => $student->id,
            'event_id' => $event->id,
            'status' => 'registered',
        ]);

        $this->actingAs($student)
            ->delete(route('registrations.destroy', $registration), [
                'redirect_to' => 'event',
            ])
            ->assertRedirect(route('events.show', $event))
            ->assertSessionHas('success', 'Your registration has been cancelled.');

        $this->actingAs($student)
            ->get(route('events.show', $event))
            ->assertOk()
            ->assertSee('Register for Event');

        $this->actingAs($student)
            ->post(route('events.register', $event))
            ->assertRedirect(route('events.show', $event))
            ->assertSessionHas('success', 'You have successfully registered for this event.');

        $this->assertDatabaseHas('registrations', [
            'id' => $registration->id,
            'status' => 'registered',
        ]);
    }

    public function test_student_cannot_cancel_another_students_registration(): void
    {
        $student = User::factory()->create();
        $otherStudent = User::factory()->create();
        $event = $this->createEvent();

        $otherRegistration = Registration::create([
            'user_id' => $otherStudent->id,
            'event_id' => $event->id,
            'status' => 'registered',
        ]);

        $this->actingAs($student)
            ->delete(route('registrations.destroy', $otherRegistration))
            ->assertForbidden();

        $this->assertDatabaseHas('registrations', [
            'id' => $otherRegistration->id,
            'status' => 'registered',
        ]);
    }

    public function test_cancelling_already_cancelled_registration_shows_error(): void
    {
        $student = User::factory()->create();
        $event = $this->createEvent();

        $registration = Registration::create([
            'user_id' => $student->id,
            'event_id' => $event->id,
            'status' => 'cancelled',
        ]);

        $this->actingAs($student)
            ->delete(route('registrations.destroy', $registration))
            ->assertRedirect(route('registrations.index'))
            ->assertSessionHas('error', 'This registration has already been cancelled.');

        $this->assertDatabaseHas('registrations', [
            'id' => $registration->id,
            'status' => 'cancelled',
        ]);
    }
}
