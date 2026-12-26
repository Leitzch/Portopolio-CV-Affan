<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_affan_cv_and_web_projects_in_indonesian(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Muhamad Affan Febryan Tanjung');
        $response->assertSee('Universitas Telkom Jakarta');
        $response->assertSee('PT Indalex');
        $response->assertSee('UKM Basket');
        $response->assertSee('Web Fruvit');
        $response->assertSee('SIAR — Sistem Informasi Arsip');
        $response->assertSee('SIKOKIN — Sistem Informasi Kontrak Kinerja');
    }

    public function test_language_switcher_toggles_to_english_and_back(): void
    {
        $this->get('/lang/en')->assertRedirect('/');

        $enResponse = $this->get('/');
        $enResponse->assertStatus(200);
        $enResponse->assertSee('About Me');
        $enResponse->assertSee('Fruvit — Fresh Fruit Ordering Web');
        $enResponse->assertSee('SIAR — Archive');
        $enResponse->assertSee('SIKOKIN — Performance Contract System');

        $this->get('/lang/id')->assertRedirect('/');
        $this->get('/')->assertSee('Tentang Saya');
    }

    public function test_contact_form_validates_and_persists_message(): void
    {
        $invalid = $this->post('/contact', [
            'name' => '',
            'email' => 'not-an-email',
            'subject' => '',
            'message' => 'short',
        ]);

        $invalid->assertRedirect('/#contact');
        $invalid->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $valid = $this->post('/contact', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'subject' => 'Peluang Magang',
            'message' => 'Halo Affan, saya tertarik berdiskusi mengenai proyek web dan data.',
        ]);

        $valid->assertRedirect(url('/#contact'));
        $valid->assertSessionHas('contact_success');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'subject' => 'Peluang Magang',
        ]);
        $this->assertSame(1, ContactMessage::count());
    }
}
