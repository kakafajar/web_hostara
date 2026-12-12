<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Plan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $orders = Lead::query()
            ->where('user_id', $user->id)
            ->latest('id')
            ->get();

        return view('customer.dashboard', [
            'user' => $user,
            'orders' => $orders,
            'statuses' => Lead::STATUSES,
            'activeCount' => $orders->where('status', 'active')->count(),
            'pendingCount' => $orders->whereIn('status', ['new', 'contacted', 'pending_payment'])->count(),
        ]);
    }

    public function renew(Request $request): View
    {
        $user = $request->user();
        $orders = Lead::query()
            ->where('user_id', $user->id)
            ->latest('id')
            ->get();

        return view('customer.renew', [
            'user' => $user,
            'orders' => $orders,
            'catalog' => Plan::getActiveCatalog(),
        ]);
    }

    public function submitRenew(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'order_id' => ['required', 'integer'],
            'billing_cycle' => ['required', 'string', Rule::in(['monthly', 'yearly'])],
        ], [
            'order_id.required' => 'Pilih layanan yang ingin diperpanjang.',
            'billing_cycle.in' => 'Periode perpanjangan harus bulanan atau tahunan.',
        ]);

        $sourceOrder = Lead::query()
            ->where('id', $validated['order_id'])
            ->where('user_id', $user->id)
            ->firstOrFail();

        $catalog = Plan::getActiveCatalog();
        $plan = $catalog[$sourceOrder->plan_slug] ?? null;

        if (! $plan) {
            return redirect()
                ->route('customer.renew')
                ->withErrors(['order_id' => 'Paket dari layanan tersebut sudah tidak tersedia di katalog aktif.']);
        }

        $quotedAmount = $validated['billing_cycle'] === 'yearly'
            ? (int) $plan['yearly_price']
            : (int) $plan['monthly_price'];

        Lead::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'plan_slug' => $sourceOrder->plan_slug,
            'billing_cycle' => $validated['billing_cycle'],
            'quoted_amount_idr' => $quotedAmount,
            'domain' => $sourceOrder->domain,
            'consent_at' => now(),
            'status' => 'new',
            'admin_note' => "Permintaan perpanjangan dari pesanan #{$sourceOrder->id}",
        ]);

        return redirect()
            ->route('customer.dashboard')
            ->with('success', "Permintaan perpanjangan paket {$plan['name']} berhasil dicatat.");
    }

    public function panel(): View
    {
        return view('customer.panel');
    }

    public function profile(Request $request): View
    {
        return view('customer.profile', [
            'user' => $request->user(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama lengkap minimal 2 karakter.',
        ]);

        $request->user()->update([
            'name' => trim($validated['name']),
        ]);

        return redirect()
            ->route('customer.profile')
            ->with('success', 'Nama profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $user = $request->user();

        if (! Hash::check($validated['current_password'], $user->password)) {
            return redirect()
                ->route('customer.profile')
                ->withErrors(['current_password' => 'Kata sandi saat ini tidak sesuai.']);
        }

        $user->update([
            'password' => $validated['password'],
        ]);

        return redirect()
            ->route('customer.profile')
            ->with('success', 'Kata sandi berhasil diperbarui.');
    }
}
