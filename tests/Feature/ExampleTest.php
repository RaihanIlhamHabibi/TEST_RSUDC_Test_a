<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_homepage_and_guest_dashboard_redirects(): void
    {
        $this->get('/')->assertRedirect(route('dashboard'));

        $this->get('/dashboard')->assertRedirect(route('login'));
    }
}
