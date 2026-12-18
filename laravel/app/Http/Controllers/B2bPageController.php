<?php

namespace App\Http\Controllers;

use App\Mail\B2bLeadCreatedMail;
use App\Models\B2bLead;
use App\Models\Page;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;


class B2bPageController extends Controller
{
    public function home()
    {
        return view('b2b.home', [
            'seo' => SiteSetting::getValue('b2b_seo.home'),
            'price' => SiteSetting::getValue(SiteSetting::KEY_PRICE_DATA, []),
            'calcPricing' => SiteSetting::getValue(SiteSetting::KEY_CALCULATOR, []),
        ]);
    }

    public function price(): View
    {
        $priceData = SiteSetting::where('key', 'price_page_data')->value('value') ?? [];

        return view('b2b.price', [
            'seo' => SiteSetting::getValue('b2b_seo.price'),
            'price' => SiteSetting::getValue(SiteSetting::KEY_PRICE_DATA, []),
            'calcPricing' => SiteSetting::getValue(SiteSetting::KEY_CALCULATOR, []),
        ]);
    }

    public function cert()
    {
        return view('b2b.cert', [
            'seo' => SiteSetting::getValue('b2b_seo.cert'),
            'cert' => SiteSetting::getValue(SiteSetting::KEY_CERTIFICATES, []),
        ]);
    }

    public function media()
    {
        return view('b2b.media', [
            'seo' => SiteSetting::getValue('b2b_seo.media'),
            'media' => SiteSetting::getValue(SiteSetting::KEY_MEDIA, []),
        ]);
    }

    public function bolnitsa()
    {
        return view('b2b.services.bolnitsa', [
            'seo' => SiteSetting::getValue('b2b_seo.bolnitsa'),
        ]);
    }

    public function apteka()
    {
        return view('b2b.services.apteka', [
            'seo' => SiteSetting::getValue('b2b_seo.apteka'),
        ]);
    }

    public function mobile()
    {
        return view('b2b.services.mobile', [
            'seo' => SiteSetting::getValue('b2b_seo.mobile'),
        ]);
    }

    public function storeLead(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'company' => ['required', 'string', 'max:255'],
            'company_inn' => ['nullable', 'string', 'max:12'],
            'company_kpp' => ['nullable', 'string', 'max:9'],
            'company_address' => ['nullable', 'string', 'max:500'],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:32'],

            'from_calculator' => ['nullable', 'boolean'],
            'app_type' => ['nullable', 'string', 'max:20'],
            'tariff_name' => ['nullable', 'string', 'max:255'],
            'tariff_terms' => ['nullable', 'string', 'max:255'],
            'tariff_price' => ['nullable', 'string', 'max:50'],
            'is_annual' => ['nullable', 'boolean'],
            'has_platform' => ['nullable', 'boolean'],
            'licenses_seats' => ['nullable', 'integer', 'min:0'],
        ]);

        $lead = B2bLead::create([
            'company' => $validated['company'],
            'company_inn' => $validated['company_inn'] ?? null,
            'company_kpp' => $validated['company_kpp'] ?? null,
            'company_address' => $validated['company_address'] ?? null,
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'from_calculator' => $request->boolean('from_calculator'),
            'app_type' => $validated['app_type'] ?? null,
            'tariff_name' => $validated['tariff_name'] ?? null,
            'tariff_terms' => $validated['tariff_terms'] ?? null,
            'tariff_price' => $validated['tariff_price'] ?? null,
            'is_annual' => $request->boolean('is_annual'),
            'has_platform' => $request->boolean('has_platform'),
            'licenses_seats' => (int)($validated['licenses_seats'] ?? 0),
            'status' => 'new',
        ]);

        $mailSettings = SiteSetting::getValue('b2b_mail', []);
        if (isset($mailSettings['value']) && is_array($mailSettings['value'])) {
            $mailSettings = $mailSettings['value'];
        }

        $isEnabled = $mailSettings['enabled'] ?? true;

        $recipients = $mailSettings['recipients'] ?? ['megabyteplus@yandex.ru'];

        $recipients = array_filter((array)$recipients);

        if ($isEnabled && !empty($recipients)) {
            try {
                Mail::to($recipients)
                    ->send(new B2bLeadCreatedMail($lead));
            } catch (\Throwable $e) {
                Log::error("Ошибка отправки: заявка $lead->id; ошибка: " . $e->getMessage());
            }
        }

        return response()->json([
            'ok' => true,
            'id' => $lead->id,
        ], 201);
    }

    public function show(string $slug): View
    {
        $page = Page::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        return view('b2b.page', [
            'page' => $page,
            'seo' => [
                'title' => $page->title,
                'description' => $page->meta_description ?? '',
            ],
        ]);
    }
}
