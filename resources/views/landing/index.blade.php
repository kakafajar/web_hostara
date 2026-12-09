@extends('layouts.app')

@section('title', $brand['name'] . ' - ' . $brand['tagline'])

@section('content')
    @php
        $alpineConfig = [
            'defaultCycle' => 'monthly',
            'defaultPlanSlug' => $defaultPlanSlug,
            'plans' => $plans,
            'whmcsEnabled' => (bool) ($features['whmcs_enabled'] ?? false),
            'checkoutBaseUrl' => $features['checkout_url'] ?? '',
            'leadSubmissionEnabled' => (bool) ($features['lead_storage_enabled'] ?? true),
            'defaultExtension' => $tlds[0] ?? '.id',
            'authUser' => $authUser,
        ];
    @endphp

    <div x-data='hostaraApp(@json($alpineConfig))'>
        <x-landing.promo-bar :features="$features" />
        <x-landing.navbar :brand="$brand" :features="$features" />

        <main id="main-content">
            <x-landing.hero :features="$features" />
            <x-landing.domain-search :tlds="$tlds" />
            <x-landing.trust-strip :items="$technologyStrip" />
            <x-landing.pricing :plans="$plans" :features="$features" />
            <x-landing.comparison-table :plans="$plans" />
            <x-landing.features :benefits="$benefits" />
            <x-landing.why-us />
            <x-landing.use-cases :useCases="$useCases" />
            <x-landing.how-it-works :steps="$steps" />
            <x-landing.faq :faqs="$faqs" />
            <x-landing.order-interest :plans="$plans" :features="$features" :brand="$brand" />
            <x-landing.final-cta />
        </main>

        <x-landing.footer :brand="$brand" />
        <x-landing.auth-modal :brand="$brand" />
    </div>
@endsection
