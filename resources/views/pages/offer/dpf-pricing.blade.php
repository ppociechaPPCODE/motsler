@extends('layouts.app')

@section('title', __('offer_dpf_pricing.seo_title'))
@section('meta_description', __('offer_dpf_pricing.seo_description'))

@section('content')
@php
    $l = app()->getLocale();
    $products = [
        [
            'id' => 'slr-basic',
            'name' => 'SLR Basic',
            'price' => '79000',
            'audience' => __('offer_dpf_pricing.models_basic_audience'),
            'feature' => __('offer_dpf_pricing.models_basic_feature'),
            'power' => __('offer_dpf_pricing.models_power_basic'),
            'includes' => __('offer_dpf_pricing.includes_basic'),
        ],
        [
            'id' => 'slr-premium',
            'name' => 'SLR Premium',
            'price' => '89000',
            'audience' => __('offer_dpf_pricing.models_premium_audience'),
            'feature' => __('offer_dpf_pricing.models_premium_feature'),
            'power' => __('offer_dpf_pricing.models_power_premium'),
            'includes' => __('offer_dpf_pricing.includes_premium'),
        ],
        [
            'id' => 'slr-premium-plus',
            'name' => 'SLR Premium Plus',
            'price' => '99000',
            'audience' => __('offer_dpf_pricing.models_premium_plus_audience'),
            'feature' => __('offer_dpf_pricing.models_premium_plus_feature'),
            'power' => __('offer_dpf_pricing.models_power_premium_plus'),
            'includes' => __('offer_dpf_pricing.includes_premium'),
        ],
        [
            'id' => 'slr-dual-core',
            'name' => 'SLR Dual Core',
            'price' => '139000',
            'audience' => __('offer_dpf_pricing.models_dual_core_audience'),
            'feature' => __('offer_dpf_pricing.models_dual_core_feature'),
            'power' => __('offer_dpf_pricing.models_power_dual_core'),
            'includes' => __('offer_dpf_pricing.includes_premium'),
        ],
    ];
@endphp

<div class="space-y-0">
    <section class="border-b border-[#e2e8f0] bg-white px-5 py-16 sm:px-10 sm:py-20">
        <div class="mx-auto w-full max-w-[1200px]">
            <h1 class="text-balance text-3xl font-bold leading-tight text-primary sm:text-4xl md:text-5xl">{{ __('offer_dpf_pricing.hero_h1') }}</h1>
            <p class="mt-6 max-w-[52rem] text-base leading-7 text-zinc-700 sm:text-lg sm:leading-8">{{ __('offer_dpf_pricing.hero_lead') }}</p>
        </div>
    </section>

    <section class="bg-[#edf2f7] px-5 py-16 sm:px-10 sm:py-20">
        <div class="mx-auto w-full max-w-[1200px]">
            <h2 class="text-center text-2xl font-semibold leading-tight text-primary sm:text-3xl">{{ __('offer_dpf_pricing.models_heading') }}</h2>
            <div class="mt-10 overflow-x-auto rounded-[20px] border border-[#e2e8f0] shadow-[0_12px_48px_-28px_rgba(36,67,150,.15)]">
                <table class="w-full min-w-[min(100%,720px)] border-collapse text-left text-sm sm:text-base">
                    <thead>
                        <tr class="bg-primary text-white">
                            <th class="px-3 py-4 font-semibold sm:px-5 sm:py-5">{{ __('offer_dpf_pricing.table_model') }}</th>
                            <th class="px-3 py-4 font-semibold sm:px-5 sm:py-5">{{ __('offer_dpf_pricing.table_price') }}</th>
                            <th class="px-3 py-4 font-semibold sm:px-5 sm:py-5">{{ __('offer_dpf_pricing.table_audience') }}</th>
                            <th class="px-3 py-4 font-semibold sm:px-5 sm:py-5">{{ __('offer_dpf_pricing.table_feature') }}</th>
                            <th class="px-3 py-4 font-semibold sm:px-5 sm:py-5">{{ __('offer_dpf_pricing.table_power') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white text-zinc-700">
                        @foreach ($products as $p)
                            <tr class="border-t border-[#e2e8f0] {{ $loop->iteration % 2 === 0 ? 'bg-[#f8fafc]' : 'bg-white' }}">
                                <td class="px-3 py-4 align-middle font-medium text-primary sm:px-5 sm:py-5">{{ $p['name'] }}</td>
                                <td class="whitespace-nowrap px-3 py-4 align-middle sm:px-5 sm:py-5">
                                    <span class="text-lg font-bold text-primary">{{ number_format($p['price'], 0, ',', ' ') }} zł</span>
                                    <span class="ml-1 text-xs text-zinc-500">{{ __('offer_dpf_pricing.netto') }}</span>
                                </td>
                                <td class="px-3 py-4 align-middle sm:px-5 sm:py-5">{{ $p['audience'] }}</td>
                                <td class="px-3 py-4 align-middle sm:px-5 sm:py-5">{{ $p['feature'] }}</td>
                                <td class="px-3 py-4 align-middle whitespace-nowrap sm:px-5 sm:py-5">{{ $p['power'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p class="mt-6 text-center text-sm leading-7 text-zinc-700 sm:text-base">{{ __('offer_dpf_pricing.made_to_order') }}</p>
        </div>
    </section>

    <section class="bg-white px-5 py-16 sm:px-10 sm:py-20">
        <div class="mx-auto w-full max-w-[1200px]">
            <h2 class="text-center text-2xl font-semibold leading-tight text-primary sm:text-3xl">{{ __('offer_dpf_pricing.includes_heading') }}</h2>
            <div class="mt-10 grid gap-8 lg:grid-cols-2">
                <div class="rounded-[20px] border border-[#e2e8f0] bg-[#f8fafc] p-6 sm:p-7">
                    <h3 class="text-lg font-semibold text-primary">SLR Basic</h3>
                    <p class="mt-3 text-sm leading-7 text-zinc-700 sm:text-[0.9375rem]">{{ __('offer_dpf_pricing.includes_basic') }}</p>
                </div>
                <div class="rounded-[20px] border border-accent bg-[#fff9eb] p-6 sm:p-7">
                    <h3 class="text-lg font-semibold text-primary">{{ __('offer_dpf_pricing.includes_premium_models') }}</h3>
                    <p class="mt-3 text-sm leading-7 text-zinc-700 sm:text-[0.9375rem]">{{ __('offer_dpf_pricing.includes_premium') }}</p>
                </div>
            </div>
            <div class="mt-8 rounded-[16px] border border-primary/25 bg-white px-5 py-4 text-sm leading-7 text-zinc-700 shadow-sm sm:px-6 sm:text-[0.9375rem]">
                <p class="font-semibold text-primary">{{ __('offer_dpf_pricing.warranty_label') }}</p>
                <p class="mt-2">{{ __('offer_dpf_pricing.warranty') }}</p>
            </div>
        </div>
    </section>

    <section id="kalkulator" class="bg-[#edf2f7] px-5 py-16 sm:px-10 sm:py-20">
        <div class="mx-auto w-full max-w-[1200px]">
            <h2 class="text-center text-2xl font-semibold leading-tight text-primary sm:text-3xl">{{ __('offer_dpf_pricing.calculator_heading') }}</h2>
            <p class="mx-auto mt-4 max-w-[52rem] text-center text-base leading-7 text-zinc-700 sm:text-lg sm:leading-8">{{ __('offer_dpf_pricing.calculator_intro') }}</p>
            <div class="mt-10 rounded-[20px] border border-[#e2e8f0] bg-white p-6 shadow-[0_12px_48px_-28px_rgba(36,67,150,.15)] sm:p-8">
                <form id="roi-form" class="space-y-6">
                    <div>
                        <label for="model" class="block text-sm font-semibold text-primary">{{ __('offer_dpf_pricing.form_model') }}</label>
                        <select id="model" name="model" class="mt-2 w-full rounded-lg border border-[#e2e8f0] px-4 py-2.5 text-sm text-zinc-700 focus:border-primary focus:outline-none">
                            @foreach ($products as $p)
                                <option value="{{ $p['price'] }}">{{ $p['name'] }} – {{ number_format($p['price'], 0, ',', ' ') }} zł</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="filters-per-month" class="block text-sm font-semibold text-primary">{{ __('offer_dpf_pricing.form_filters') }}</label>
                        <input type="number" id="filters-per-month" name="filters-per-month" min="1" class="mt-2 w-full rounded-lg border border-[#e2e8f0] px-4 py-2.5 text-sm text-zinc-700 focus:border-primary focus:outline-none" placeholder="">
                    </div>
                    <div>
                        <label for="service-price" class="block text-sm font-semibold text-primary">{{ __('offer_dpf_pricing.form_service_price') }}</label>
                        <input type="number" id="service-price" name="service-price" min="0" step="0.01" class="mt-2 w-full rounded-lg border border-[#e2e8f0] px-4 py-2.5 text-sm text-zinc-700 focus:border-primary focus:outline-none" placeholder="">
                    </div>
                    <div>
                        <label for="cost-per-filter" class="block text-sm font-semibold text-primary">{{ __('offer_dpf_pricing.form_cost') }}</label>
                        <p class="mt-1 text-xs text-zinc-500">{{ __('offer_dpf_pricing.form_cost_hint') }}</p>
                        <input type="number" id="cost-per-filter" name="cost-per-filter" min="0" step="0.01" class="mt-2 w-full rounded-lg border border-[#e2e8f0] px-4 py-2.5 text-sm text-zinc-700 focus:border-primary focus:outline-none" placeholder="">
                    </div>
                    <button type="submit" class="inline-flex w-full items-center justify-center rounded-full bg-accent px-6 py-3.5 text-center text-sm font-bold uppercase tracking-wide text-white shadow-md transition hover:bg-accent/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">{{ __('offer_dpf_pricing.form_submit') }}</button>
                </form>
                <div id="roi-result" class="mt-8 hidden rounded-[16px] border border-primary/25 bg-white px-5 py-4 shadow-sm sm:px-6">
                    <p class="text-base font-bold text-primary" id="result-text"></p>
                    <p class="mt-2 hidden text-sm leading-7 text-zinc-700" id="result-basic-note">{{ __('offer_dpf_pricing.result_basic_note') }}</p>
                    <p class="mt-2 text-sm leading-7 text-zinc-700">{{ __('offer_dpf_pricing.result_disclaimer') }}</p>
                    <a href="#kontakt" class="mt-4 inline-flex items-center justify-center rounded-full bg-accent px-5 py-2.5 text-center text-xs font-bold uppercase tracking-wide text-white shadow-md transition hover:bg-accent/90">{{ __('offer_dpf_pricing.result_cta') }}</a>
                </div>
            </div>
            <div class="mt-8 rounded-[16px] border border-zinc-300 bg-white px-5 py-4 text-sm leading-7 text-zinc-700 sm:px-6 sm:text-[0.9375rem]">
                <p class="font-semibold text-primary">{{ __('offer_dpf_pricing.formula_heading') }}</p>
                <p class="mt-2">{{ __('offer_dpf_pricing.formula_body') }}</p>
            </div>
        </div>
    </section>

    <section class="bg-white px-5 py-16 sm:px-10 sm:py-20">
        <div class="mx-auto w-full max-w-[1200px]">
            <h2 class="text-center text-2xl font-semibold leading-tight text-primary sm:text-3xl">{{ __('offer_dpf_pricing.story_heading') }}</h2>
            <p class="mx-auto mt-6 max-w-[52rem] text-center text-base leading-7 text-zinc-700 sm:text-lg sm:leading-8">{{ __('offer_dpf_pricing.story_body') }}</p>
            <div class="mx-auto mt-8 max-w-[52rem] rounded-[16px] border border-primary/25 bg-[#f8fafc] px-5 py-4 text-sm leading-7 text-zinc-700 shadow-sm sm:px-6 sm:text-[0.9375rem]">
                <p class="font-semibold text-primary">{{ __('offer_dpf_pricing.financing_heading') }}</p>
                <p class="mt-2">{{ __('offer_dpf_pricing.financing') }}</p>
            </div>
        </div>
    </section>

    <section class="bg-[#edf2f7] px-5 py-16 sm:px-10 sm:py-20">
        <div class="mx-auto w-full max-w-[1200px]">
            <h2 class="text-center text-2xl font-semibold leading-tight text-primary sm:text-3xl">{{ __('offer_dpf_pricing.faq_heading') }}</h2>
            <div class="mt-10 space-y-4">
                @foreach ([1, 2, 3, 4, 5, 6] as $i)
                    <details class="rounded-[16px] border border-[#e2e8f0] bg-white p-5 sm:p-6">
                        <summary class="cursor-pointer text-base font-semibold text-primary sm:text-lg">{{ __('offer_dpf_pricing.faq_q'.$i) }}</summary>
                        <div class="mt-3 text-sm leading-7 text-zinc-700 sm:text-[0.9375rem]">{{ __('offer_dpf_pricing.faq_a'.$i) }}</div>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    <section id="kontakt" class="bg-white px-5 py-16 sm:px-10 sm:py-20">
        <div class="mx-auto w-full max-w-[1200px]">
            <h2 class="text-center text-2xl font-semibold leading-tight text-primary sm:text-3xl">{{ __('offer_dpf_pricing.form_heading') }}</h2>
            <p class="mx-auto mt-4 max-w-[52rem] text-center text-base leading-7 text-zinc-700 sm:text-lg sm:leading-8">{{ __('offer_dpf_pricing.form_lead') }}</p>
            <div class="mt-10 mx-auto max-w-[600px]">
                @if (session('contact_sent'))
                    <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-center text-sm text-emerald-900">{{ __('form.sent') }}</div>
                @endif
                @if (session('contact_error'))
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-center text-sm text-red-900">{{ __('contact.mail_failed') }}</div>
                @endif
                <form class="space-y-4 text-left" method="post" action="{{ locale_route('contact.store', ['locale' => $l]) }}">
                    @csrf
                    <input type="hidden" name="form_context" value="dpf_cennik">
                    <label class="sr-only" for="pricing-name">{{ __('form.name') }}</label>
                    <input class="w-full rounded-xl border border-[#cbd2d9] bg-[#fafbfc] px-4 py-3.5 text-sm text-primary outline-none transition placeholder:text-zinc-400 focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/15" id="pricing-name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name" maxlength="200" placeholder="{{ __('form.name') }}">
                    @error('name')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <label class="sr-only" for="pricing-email">{{ __('form.email') }}</label>
                    <input class="w-full rounded-xl border border-[#cbd2d9] bg-[#fafbfc] px-4 py-3.5 text-sm text-primary outline-none transition placeholder:text-zinc-400 focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/15" id="pricing-email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" placeholder="{{ __('form.email') }}">
                    @error('email')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <label class="sr-only" for="pricing-phone">{{ __('offer_dpf.s12_phone_placeholder') }}</label>
                    <input class="w-full rounded-xl border border-[#cbd2d9] bg-[#fafbfc] px-4 py-3.5 text-sm text-primary outline-none transition placeholder:text-zinc-400 focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/15" id="pricing-phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" placeholder="{{ __('offer_dpf.s12_phone_placeholder') }}">
                    @error('phone')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <label class="sr-only" for="pricing-source">{{ __('form.source_label') }}</label>
                    <select class="w-full rounded-xl border border-[#cbd2d9] bg-[#fafbfc] px-4 py-3.5 text-sm text-primary outline-none transition focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/15" id="pricing-source" name="source">
                        <option value="">{{ __('form.source_label') }}</option>
                        <option value="google" {{ old('source') === 'google' ? 'selected' : '' }}>{{ __('form.source_google') }}</option>
                        <option value="social" {{ old('source') === 'social' ? 'selected' : '' }}>{{ __('form.source_social') }}</option>
                        <option value="youtube" {{ old('source') === 'youtube' ? 'selected' : '' }}>{{ __('form.source_youtube') }}</option>
                        <option value="ai" {{ old('source') === 'ai' ? 'selected' : '' }}>{{ __('form.source_ai') }}</option>
                        <option value="referral" {{ old('source') === 'referral' ? 'selected' : '' }}>{{ __('form.source_referral') }}</option>
                        <option value="trade_fairs" {{ old('source') === 'trade_fairs' ? 'selected' : '' }}>{{ __('form.source_trade_fairs') }}</option>
                        <option value="other" {{ old('source') === 'other' ? 'selected' : '' }}>{{ __('form.source_other') }}</option>
                    </select>
                    <label class="sr-only" for="pricing-message">{{ __('offer_dpf.cta_message_placeholder') }}</label>
                    <textarea class="min-h-[9.5rem] w-full rounded-xl border border-[#cbd2d9] bg-[#fafbfc] px-4 py-3.5 text-sm text-primary outline-none transition placeholder:text-zinc-400 focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/15" id="pricing-message" name="message" required maxlength="5000" placeholder="{{ __('offer_dpf.cta_message_placeholder') }}">{{ old('message') }}</textarea>
                    @error('message')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <div class="rounded-xl border border-[#e8edf2] bg-[#f4f7fa] px-4 py-3.5">
                        <p class="text-xs leading-relaxed text-zinc-600">{{ __('contact_page.callback_info') }}<a href="{{ locale_route('privacy', ['locale' => $l]) }}" class="font-medium text-primary underline">{{ __('footer.privacy') }}</a>.</p>
                        <div class="mt-3 flex items-start gap-3">
                            <input class="mt-1 h-4 w-4 shrink-0 rounded border-[#cbd2d9] text-primary focus:ring-primary" id="pricing-marketing-email" name="marketing_email_consent" type="checkbox" value="1" {{ old('marketing_email_consent') ? 'checked' : '' }}>
                            <label class="text-xs leading-snug text-zinc-700" for="pricing-marketing-email">{{ __('contact_page.callback_consent_email') }}</label>
                        </div>
                        <div class="mt-3 flex items-start gap-3">
                            <input class="mt-1 h-4 w-4 shrink-0 rounded border-[#cbd2d9] text-primary focus:ring-primary" id="pricing-phone-contact" name="phone_contact_consent" type="checkbox" value="1" {{ old('phone_contact_consent') ? 'checked' : '' }}>
                            <label class="text-xs leading-snug text-zinc-700" for="pricing-phone-contact">{{ __('contact_page.callback_consent_phone') }}</label>
                        </div>
                    </div>
                    <button class="inline-flex w-full items-center justify-center rounded-full bg-accent px-6 py-3.5 text-center text-sm font-bold uppercase tracking-wide text-white shadow-md transition hover:bg-accent/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary" type="submit">{{ __('offer_dpf.s12_submit') }}</button>
                </form>
            </div>
        </div>
    </section>
</div>

<script>
const roiMessages = {
    err_missing: @json(__('offer_dpf_pricing.err_missing')),
    err_price: @json(__('offer_dpf_pricing.err_price')),
    result_text: @json(__('offer_dpf_pricing.result_text')),
};
document.getElementById('roi-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const resultDiv = document.getElementById('roi-result');
    const resultText = document.getElementById('result-text');
    const basicNote = document.getElementById('result-basic-note');
    // clean previous result before every calculation
    resultDiv.classList.add('hidden');
    resultText.textContent = '';
    basicNote.classList.add('hidden');

    const modelSelect = document.getElementById('model');
    const machinePrice = parseFloat(modelSelect.value);
    const isBasic = modelSelect.value === '79000';
    const filtersPerMonth = parseFloat(document.getElementById('filters-per-month').value);
    const servicePrice = parseFloat(document.getElementById('service-price').value);
    const costPerFilter = parseFloat(document.getElementById('cost-per-filter').value) || 0;

    if (!filtersPerMonth || filtersPerMonth <= 0 || !servicePrice || servicePrice <= 0) {
        alert(roiMessages.err_missing);
        return;
    }

    const profitPerFilter = servicePrice - costPerFilter;
    if (profitPerFilter <= 0) {
        alert(roiMessages.err_price);
        return;
    }

    const filtersToBreakEven = Math.ceil(machinePrice / profitPerFilter);
    const monthsToBreakEven = Math.ceil(filtersToBreakEven / filtersPerMonth);

    resultText.textContent = roiMessages.result_text
        .replace('{filters}', filtersToBreakEven)
        .replace('{months}', monthsToBreakEven)
        .replace('{perMonth}', filtersPerMonth);
    basicNote.classList.toggle('hidden', !isBasic);
    resultDiv.classList.remove('hidden');
});
</script>

@push('head')
@php
    $faqItems = [];
    for ($i = 1; $i <= 6; $i++) {
        $faqItems[] = [
            '@type' => 'Question',
            'name' => __('offer_dpf_pricing.faq_q'.$i),
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => __('offer_dpf_pricing.faq_a'.$i),
            ],
        ];
    }
    $graph = array_map(function($p) {
        return [
            '@type' => 'Product',
            'name' => 'MOTSLER '.$p['name'].' – maszyna do czyszczenia filtrów DPF',
            'brand' => ['@type' => 'Brand', 'name' => 'MOTSLER'],
            'manufacturer' => ['@id' => rtrim(config('app.url'), '/').'#organization'],
            'category' => 'Maszyny do czyszczenia filtrów DPF',
            'description' => 'Hydrodynamiczna maszyna do czyszczenia filtrów DPF, FAP, GPF, SCR i katalizatorów.',
            'image' => rtrim(config('app.url'), '/').'/images/offer/1t5a9183ab.png',
            'url' => rtrim(config('app.url'), '/').'/maszyny-do-dpf/cennik',
            'offers' => [
                '@type' => 'Offer',
                'priceCurrency' => 'PLN',
                'price' => $p['price'],
                'priceSpecification' => [
                    '@type' => 'UnitPriceSpecification',
                    'price' => $p['price'],
                    'priceCurrency' => 'PLN',
                    'valueAddedTaxIncluded' => false,
                ],
                'availability' => 'https://schema.org/MadeToOrder',
                'seller' => ['@id' => rtrim(config('app.url'), '/').'#organization'],
            ],
        ];
    }, $products);
    $graph[] = [
        '@type' => 'FAQPage',
        'mainEntity' => $faqItems,
    ];
@endphp
@php
    $ldJson = json_encode([
        '@context' => 'https://schema.org',
        '@graph' => $graph,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
@endphp
<script type="application/ld+json">{!! $ldJson !!}</script>
@endpush
@endsection