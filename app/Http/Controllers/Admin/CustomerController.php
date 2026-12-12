<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', 'all');
        $search = trim((string) $request->query('q', ''));

        $baseQuery = User::query()
            ->where('role', 'customer')
            ->has('leads');

        $query = (clone $baseQuery)
            ->withCount('leads')
            ->latest('id');

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        } elseif ($status === 'unverified') {
            $query->whereNull('email_verified_at');
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $customers = $query->paginate(12)->withQueryString();

        return view('admin.customers', [
            'customers' => $customers,
            'status' => $status,
            'search' => $search,
            'counts' => [
                'all' => (clone $baseQuery)->count(),
                'active' => (clone $baseQuery)->where('is_active', true)->count(),
                'inactive' => (clone $baseQuery)->where('is_active', false)->count(),
                'unverified' => (clone $baseQuery)->whereNull('email_verified_at')->count(),
            ],
        ]);
    }

    public function show(User $customer): View
    {
        abort_if($customer->isAdmin(), 404);

        $orders = $customer->leads()->latest('id')->get();

        return view('admin.customer-show', [
            'customer' => $customer,
            'orders' => $orders,
        ]);
    }

    public function toggleStatus(Request $request, User $customer): RedirectResponse
    {
        if ($customer->id === $request->user()->id) {
            return redirect()
                ->back()
                ->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        if ($customer->isAdmin()) {
            return redirect()
                ->back()
                ->with('error', 'Status akun admin tidak dapat diubah dari halaman pelanggan.');
        }

        $customer->forceFill(['is_active' => ! $customer->is_active])->save();

        $label = $customer->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->back()
            ->with('success', "Akun {$customer->name} berhasil {$label}.");
    }
}
