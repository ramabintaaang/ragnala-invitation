<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Test all static landing and marketing routes return successful response.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        $responseAbout = $this->get('/tentang');
        $responseAbout->assertStatus(200);

        $responsePricing = $this->get('/harga');
        $responsePricing->assertStatus(200);

        $responsePhysical = $this->get('/layanan/undangan-fisik');
        $responsePhysical->assertStatus(200);

        $responseTemplate = $this->get('/template');
        $responseTemplate->assertStatus(200);

        $responseTemplatesRedirect = $this->get('/templates');
        $responseTemplatesRedirect->assertRedirect('/template');
    }
}
