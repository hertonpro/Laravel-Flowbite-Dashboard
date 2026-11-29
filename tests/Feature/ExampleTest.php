<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     *
     * @return void
     */
    public function test_the_application_returns_a_successful_response()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_site_icon_is_declared_on_public_and_login_pages()
    {
        $this->assertFileExists(public_path('icon.svg'));

        foreach (['/', '/contact', '/login'] as $path) {
            $this->get($path)->assertOk()
                ->assertSee('<link rel="icon" type="image/svg+xml" href="' . asset('icon.svg') . '" />', false);
        }
    }
}
