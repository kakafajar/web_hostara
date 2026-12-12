<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LandingController extends Controller
{
    public function index(Request $request): View
    {
        $plans = Plan::getActiveCatalog();
        $requestedPlan = (string) $request->query('plan', '');
        $defaultPlanSlug = array_key_exists($requestedPlan, $plans)
            ? $requestedPlan
            : (array_key_exists('business', $plans)
                ? 'business'
                : (string) array_key_first($plans));
        $user = Auth::user();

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
            'authUser' => $user ? [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'is_admin' => $user->isAdmin(),
            ] : null,
        ]);
    }
}
