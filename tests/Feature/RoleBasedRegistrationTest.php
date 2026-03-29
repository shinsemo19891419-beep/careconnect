<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class RoleBasedRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register_as_patient(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test Patient',
            'email' => 'patient@example.com',
            'phone' => '1234567890',
            'role' => 'patient',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('patient.profile.create'));

        $user = User::where('email', 'patient@example.com')->first();
        $this->assertEquals('patient', $user->role);
    }

    public function test_new_users_can_register_as_nurse(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test Nurse',
            'email' => 'nurse@example.com',
            'phone' => '0987654321',
            'role' => 'nurse',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('nurse.profile.create'));

        $user = User::where('email', 'nurse@example.com')->first();
        $this->assertEquals('nurse', $user->role);
    }

    public function test_patient_cannot_access_nurse_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => 'patient',
        ]);

        $response = $this->actingAs($user)->get('/nurse/dashboard');

        $response->assertStatus(403);
    }

    public function test_nurse_cannot_access_patient_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => 'nurse',
        ]);

        $response = $this->actingAs($user)->get('/patient/dashboard');

        $response->assertStatus(403);
    }
}
