<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_view_login_and_register_pages(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Student Log In');
        $this->get(route('register'))->assertOk()->assertSee('Student Registration');
    }

    public function test_student_can_register_an_account(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Alex Student',
            'email' => 'alex@university.edu',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success', 'Registration confirmed. Please log in.');
        $this->assertGuest();
        $this->assertDatabaseHas('users', [
            'name' => 'Alex Student',
            'email' => 'alex@university.edu',
            'role' => 'student',
        ]);
    }

    public function test_student_can_log_in_with_valid_credentials(): void
    {
        $student = User::factory()->create([
            'password' => 'password123',
        ]);

        $response = $this->post(route('login'), [
            'email' => $student->email,
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('events.index'));
        $this->assertAuthenticatedAs($student);
    }

    public function test_student_cannot_log_in_with_invalid_credentials(): void
    {
        $student = User::factory()->create([
            'password' => 'password123',
        ]);

        $response = $this->from(route('login'))->post(route('login'), [
            'email' => $student->email,
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_student_can_log_out(): void
    {
        $student = User::factory()->create();

        $response = $this->actingAs($student)->post(route('logout'));

        $response->assertRedirect(route('events.index'));
        $this->assertGuest();
    }
}
