<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PlanController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', 'all');
        $search = trim((string) $request->query('q', ''));

        $query = Plan::query()->orderBy('sort_order')->orderBy('id');

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $plans = $query->get();

        return view('admin.plans', [
            'plans' => $plans,
            'status' => $status,
            'search' => $search,
            'counts' => [
                'all' => Plan::count(),
                'active' => Plan::where('is_active', true)->count(),
                'inactive' => Plan::where('is_active', false)->count(),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePlan($request);
        $validated['highlights'] = $this->parseHighlights($validated['highlights_text'] ?? '');
        unset($validated['highlights_text']);

        Plan::create($validated);

        return redirect()
            ->route('admin.plans.index')
            ->with('success', "Paket {$validated['name']} berhasil ditambahkan.");
    }

    public function update(Request $request, Plan $plan): RedirectResponse
    {
        $validated = $this->validatePlan($request, $plan->id);
        $validated['highlights'] = $this->parseHighlights($validated['highlights_text'] ?? '');
        unset($validated['highlights_text']);

        $plan->update($validated);

        return redirect()
            ->route('admin.plans.index')
            ->with('success', "Paket {$plan->name} berhasil diperbarui.");
    }

    public function toggleStatus(Plan $plan): RedirectResponse
    {
        $plan->update(['is_active' => ! $plan->is_active]);

        $label = $plan->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('admin.plans.index')
            ->with('success', "Paket {$plan->name} berhasil {$label}.");
    }

    private function validatePlan(Request $request, ?int $ignoreId = null): array
    {
        $slugInput = $request->input('slug') ?: $request->input('name');
        $request->merge([
            'slug' => Str::slug((string) $slugInput),
            'is_recommended' => $request->boolean('is_recommended'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'slug' => ['required', 'string', 'max:40', 'alpha_dash', Rule::unique('plans', 'slug')->ignore($ignoreId)],
            'summary' => ['required', 'string', 'max:255'],
            'monthly_price' => ['required', 'integer', 'min:0', 'max:100000000'],
            'yearly_price' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'websites_limit' => ['required', 'string', 'max:40'],
            'nvme_label' => ['required', 'string', 'max:40'],
            'email_limit' => ['required', 'string', 'max:40'],
            'ssl_label' => ['required', 'string', 'max:60'],
            'backup_label' => ['required', 'string', 'max:60'],
            'highlights_text' => ['nullable', 'string', 'max:1500'],
            'is_recommended' => ['boolean'],
            'badge_label' => ['nullable', 'string', 'max:40'],
            'is_active' => ['boolean'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ], [
            'name.required' => 'Nama paket wajib diisi.',
            'slug.unique' => 'Slug paket sudah digunakan paket lain.',
            'monthly_price.integer' => 'Harga bulanan harus berupa angka bulat.',
            'yearly_price.integer' => 'Harga tahunan harus berupa angka bulat.',
        ]);
    }

    private function parseHighlights(string $raw): array
    {
        $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];

        return array_values(array_filter(array_map('trim', $lines), fn ($line) => $line !== ''));
    }
}
