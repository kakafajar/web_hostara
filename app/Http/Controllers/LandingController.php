<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $plans = config('hosting.plans', []);
        $defaultPlanSlug = array_key_exists('business', $plans)
            ? 'business'
            : (string) array_key_first($plans);

        return view('landing.index', [
            'brand' => config('hosting.brand'),
            'features' => config('hosting.features'),
            'billingCycles' => config('hosting.billing_cycles'),
            'plans' => $plans,
            'defaultPlanSlug' => $defaultPlanSlug,
            'tlds' => config('hosting.tlds', []),
            'technologyStrip' => config('hosting.technology_strip', []),
            'benefits' => config('hosting.benefits', []),
            'useCases' => config('hosting.use_cases', []),
            'steps' => config('hosting.steps', []),
            'faqs' => config('hosting.faqs', []),
        ]);
    }
}
