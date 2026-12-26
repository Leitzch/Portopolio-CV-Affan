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
        $response->assertSee('Web Siar');
        $response->assertSee('Web Si-Kokin');
    }

    public function test_language_switcher_toggles_to_english_and_back(): void
    {
        $this->get('/lang/en')->assertRedirect('/');

        $enResponse = $this->get('/');
        $enResponse->assertStatus(200);
        $enResponse->assertSee('About Me');
        $enResponse->assertSee('Fruvit Web');
        $enResponse->assertSee('Siar Web');
        $enResponse->assertSee('Si-Kokin Web');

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

        $invalid->assertRedirect(url('/#contact'));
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

    public function test_bilingual_config_keys_stay_in_sync(): void
    {
        $idContent = config('portfolio.content.id');
        $enContent = config('portfolio.content.en');

        $flatten = function (array $array, string $prefix = '') use (&$flatten): array {
            $keys = [];
            foreach ($array as $k => $v) {
                $full = $prefix === '' ? (string) $k : "{$prefix}.{$k}";
                if (is_array($v) && ! array_is_list($v)) {
                    $keys = array_merge($keys, $flatten($v, $full));
                } else {
                    $keys[] = $full;
                }
            }
            sort($keys);

            return $keys;
        };

        $this->assertSame($flatten($idContent), $flatten($enContent));
    }
}
