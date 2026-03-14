<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_returns_backend_status_response(): void
    {
        $response = $this->get(route('home'));

        $response
            ->assertOk()
            ->assertSee('VCET backend is running');
    }
}
