<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLeadRequest;
use App\Models\Lead;
use App\Models\Plan;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Schema;
use Throwable;

class LeadController extends Controller
{
    public function store(StoreLeadRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $catalog = Plan::getActiveCatalog();
        $plan = $catalog[$validated['plan_slug']] ?? null;

        if (! $plan) {
            return response()->json([
                'saved' => false,
                'message' => 'Paket hosting yang dipilih tidak tersedia.',
            ], 422);
        }

        // Hitung total tagihan di server berdasarkan katalog agar tidak bisa dimanipulasi dari client.
        $quotedAmount = $validated['billing_cycle'] === 'yearly'
            ? (int) $plan['yearly_price']
            : (int) $plan['monthly_price'];

        if (! config('hosting.features.lead_storage_enabled') || ! Schema::hasTable('leads')) {
            $contactEmail = config('hosting.brand.email');

            return response()->json([
                'saved' => false,
                'message' => "Penyimpanan formulir belum aktif pada lingkungan ini. Silakan kirim minat paket {$plan['name']} langsung ke {$contactEmail}.",
            ], 503);
        }

        try {
            $lead = Lead::create([
                'user_id' => $request->user()?->id,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'plan_slug' => $validated['plan_slug'],
                'billing_cycle' => $validated['billing_cycle'],
                'quoted_amount_idr' => $quotedAmount,
                'domain' => $validated['domain'] ?? null,
                'consent_at' => now(),
                'status' => 'new',
            ]);
        } catch (Throwable) {
            return response()->json([
                'saved' => false,
                'message' => 'Terjadi kendala saat menyimpan minat pemesanan. Silakan coba beberapa saat lagi.',
            ], 500);
        }

        $cycleLabel = config("hosting.billing_cycles.{$validated['billing_cycle']}.label", $validated['billing_cycle']);
        $formattedAmount = 'Rp'.number_format($quotedAmount, 0, ',', '.');

        return response()->json([
            'saved' => true,
            'lead_id' => $lead->id,
            'plan_name' => $plan['name'],
            'billing_cycle' => $validated['billing_cycle'],
            'quoted_amount_idr' => $quotedAmount,
            'message' => "Permintaan paket {$plan['name']} ({$cycleLabel}, {$formattedAmount}) telah tercatat. Tim kami akan menghubungi Anda melalui email untuk langkah aktivasi berikutnya.",
        ], 201);
    }
}
