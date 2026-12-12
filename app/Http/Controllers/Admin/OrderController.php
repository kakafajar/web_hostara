<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', 'all');
        $search = trim((string) $request->query('q', ''));

        $query = Lead::query()->with('user')->latest('id');

        if ($status !== 'all' && array_key_exists($status, Lead::STATUSES)) {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('domain', 'like', "%{$search}%")
                    ->orWhere('plan_slug', 'like', "%{$search}%");
            });
        }

        $orders = $query->paginate(12)->withQueryString();

        $counts = ['all' => Lead::count()];
        foreach (array_keys(Lead::STATUSES) as $key) {
            $counts[$key] = Lead::where('status', $key)->count();
        }

        return view('admin.orders', [
            'orders' => $orders,
            'status' => $status,
            'search' => $search,
            'statuses' => Lead::STATUSES,
            'counts' => $counts,
        ]);
    }

    public function update(Request $request, Lead $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(array_keys(Lead::STATUSES))],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $order->update($validated);

        return redirect()
            ->back()
            ->with('success', "Status pesanan #{$order->id} berhasil diperbarui.");
    }
}
