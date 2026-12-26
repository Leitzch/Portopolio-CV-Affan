<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    private const SUPPORTED_LOCALES = ['id', 'en'];

    public function index(Request $request): View
    {
        $requestedLang = $request->query('lang');
        if (is_string($requestedLang) && in_array($requestedLang, self::SUPPORTED_LOCALES, true)) {
            $request->session()->put('locale', $requestedLang);
        }

        $locale = $this->resolveLocale($request);
        app()->setLocale($locale);

        $meta = config('portfolio.meta', []);
        $content = config("portfolio.content.{$locale}", config('portfolio.content.id', []));

        $categories = collect($content['projects']['items'] ?? [])
            ->pluck('category')
            ->filter()
            ->unique()
            ->values()
            ->all();

        return view('portfolio.index', [
            'locale' => $locale,
            'meta' => $meta,
            'content' => $content,
            'categories' => $categories,
        ]);
    }

    public function switchLocale(Request $request, string $locale): RedirectResponse
    {
        if (! in_array($locale, self::SUPPORTED_LOCALES, true)) {
            $locale = 'id';
        }

        $request->session()->put('locale', $locale);

        return redirect()->route('portfolio.index');
    }

    public function sendContact(Request $request): RedirectResponse
    {
        $locale = $this->resolveLocale($request);
        app()->setLocale($locale);

        $messages = $locale === 'id'
            ? [
                'name.required' => 'Nama wajib diisi.',
                'email.required' => 'Alamat email wajib diisi.',
                'email.email' => 'Format alamat email tidak valid.',
                'subject.required' => 'Subjek pesan wajib diisi.',
                'message.required' => 'Isi pesan wajib diisi.',
                'message.min' => 'Pesan minimal terdiri dari 10 karakter.',
            ]
            : [
                'name.required' => 'Please enter your name.',
                'email.required' => 'Please enter your email address.',
                'email.email' => 'Please enter a valid email address.',
                'subject.required' => 'Please enter a subject.',
                'message.required' => 'Please enter your message.',
                'message.min' => 'Message must be at least 10 characters.',
            ];

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ], $messages);

        if ($validator->fails()) {
            return redirect(url('/#contact'))
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();
        ContactMessage::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'locale' => $locale,
        ]);

        $successText = config(
            "portfolio.content.{$locale}.contact.form.success_message",
            'Terima kasih! Pesan Anda berhasil dikirim.'
        );

        return redirect(url('/#contact'))->with('contact_success', $successText);
    }

    private function resolveLocale(Request $request): string
    {
        $locale = $request->session()->get('locale', config('app.locale', 'id'));

        return in_array($locale, self::SUPPORTED_LOCALES, true) ? $locale : 'id';
    }
}
