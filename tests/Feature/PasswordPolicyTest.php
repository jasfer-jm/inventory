<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PasswordPolicyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_weak_password_is_rejected(): void
    {
        $this->post('/register', [
            'name' => 'Weak User',
            'email' => 'weak@example.test',
            'password' => '12345678',
            'password_confirmation' => '12345678',
        ])->assertSessionHasErrors('password');

        $this->assertDatabaseMissing('users', ['email' => 'weak@example.test']);
    }

    public function test_strong_password_creates_standard_user(): void
    {
        $this->post('/register', [
            'name' => 'Strong User',
            'email' => 'strong@example.test',
            'password' => 'Str0ng!Passw0rd#26',
            'password_confirmation' => 'Str0ng!Passw0rd#26',
        ])->assertRedirect();

        $this->assertSame('user', User::where('email', 'strong@example.test')->first()->role);
    }

    public function test_cannot_register_as_admin_via_mass_assignment(): void
    {
        $this->post('/register', [
            'name' => 'Sneaky',
            'email' => 'sneaky@example.test',
            'password' => 'Str0ng!Passw0rd#26',
            'password_confirmation' => 'Str0ng!Passw0rd#26',
            'role' => 'admin',
        ]);

        $this->assertSame('user', User::where('email', 'sneaky@example.test')->first()->role);
    }
}
