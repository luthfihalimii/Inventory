<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_populates_ready_to_login_accounts_for_all_roles(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $this->seed();

        // Role USER login dengan NRP.
        $this->post(route('login.store'), [
            'identity' => '3126600122',
            'password' => 'admin1234',
        ])->assertRedirect(route('dashboard'));
        $this->post(route('logout'));

        // Role ADMIN login dengan username.
        $this->post(route('login.store'), [
            'identity' => 'admin@ent.com',
            'password' => 'admin1234',
        ])->assertRedirect(route('dashboard'));
        $this->post(route('logout'));

        // Role SUPER_ADMIN login dengan username.
        $this->post(route('login.store'), [
            'identity' => 'superadmin@ent.com',
            'password' => 'admin1234',
        ])->assertRedirect(route('dashboard'));
    }
}
