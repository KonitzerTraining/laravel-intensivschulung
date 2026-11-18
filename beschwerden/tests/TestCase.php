<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    // Hilfsmethode für alle Tests: als Person mit Leitungsrolle anmelden (darf alles)
    // → Handbuch 16.3 „Rollen, Policies und Gates“
    protected function alsLeitung(): User
    {
        $user = User::factory()->leitung()->create();
        $this->actingAs($user);

        return $user;
    }
}
