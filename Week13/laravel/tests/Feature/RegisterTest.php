<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    private array $valid = [
        'email' => 'budi@example.com',
        'password' => 'rahasia123',
        'password_confirmation' => 'rahasia123',
    ];

    public function test_data_valid_disimpan_dengan_password_hash(): void
    {
        $this->post('/register', $this->valid)
            ->assertRedirect('/register')
            ->assertSessionHas('register_success');

        $this->assertTrue(Hash::check('rahasia123', User::sole()->password));
    }

    public function test_data_kosong_ditolak(): void
    {
        $this->post('/register', [])
            ->assertSessionHasErrors(['email', 'password', 'password_confirmation']);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_data_salah_ditolak(): void
    {
        $this->post('/register', ['email' => 'bukan-email', 'password' => '123', 'password_confirmation' => '456'])
            ->assertSessionHasErrors(['email', 'password', 'password_confirmation']);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_email_harus_unik(): void
    {
        $this->post('/register', $this->valid);
        $this->post('/register', $this->valid)->assertSessionHasErrors('email');

        $this->assertDatabaseCount('users', 1);
    }
}
