<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    private const SUPPORTED_LOCALES = ['id', 'en'];

    /**
     * Menampilkan halaman utama portofolio & CV.
     */
    public function index(Request $request): View
    {
        $requestedLang = $request->query('lang');
        if (is_string($requestedLang) && in_array($requestedLang, self::SUPPORTED_LOCALES, true)) {
            $request->session()->put('locale', $requestedLang);
        }

        $locale = $this->resolveLocale($request);
        app()->setLocale($locale);

        return view('portfolio.index', [
            'locale' => $locale,
            'isEn' => $locale === 'en',
        ]);
    }

    /**
     * Mengganti bahasa aktif (ID / EN) dan menyimpannya ke session.
     */
    public function switchLocale(Request $request, string $locale): RedirectResponse
    {
        if (! in_array($locale, self::SUPPORTED_LOCALES, true)) {
            $locale = 'id';
        }

        $request->session()->put('locale', $locale);

        return redirect()->route('portfolio.index');
    }

    /**
     * Memvalidasi (via StoreContactMessageRequest) dan menyimpan pesan kontak ke database.
     */
    public function sendContact(StoreContactMessageRequest $request): RedirectResponse
    {
        $locale = $this->resolveLocale($request);
        app()->setLocale($locale);

        ContactMessage::create([
            ...$request->validated(),
            'locale' => $locale,
        ]);

        $successMessage = $locale === 'en'
            ? 'Thank you! Your message has been sent and saved successfully.'
            : 'Terima kasih! Pesan Anda sudah berhasil dikirim dan tersimpan.';

        return redirect(url('/#contact'))->with('contact_success', $successMessage);
    }

    private function resolveLocale(Request $request): string
    {
        $locale = $request->session()->get('locale', config('app.locale', 'id'));

        return in_array($locale, self::SUPPORTED_LOCALES, true) ? $locale : 'id';
    }
}
