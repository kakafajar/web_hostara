<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class DomainController extends Controller
{
    public function check(Request $request): JsonResponse
    {
        $tlds = config('hosting.tlds', ['.id', '.com']);

        $validator = Validator::make($request->query(), [
            'name' => [
                'required',
                'string',
                'min:1',
                'max:63',
                'regex:/^[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?$/i',
            ],
            'extension' => ['required', 'string', Rule::in($tlds)],
        ], [
            'name.required' => 'Masukkan nama domain yang ingin diperiksa.',
            'name.regex' => 'Nama domain hanya boleh huruf, angka, dan tanda hubung (-).',
            'extension.in' => 'Ekstensi domain yang dipilih belum didukung.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $domain = strtolower(trim((string) $request->query('name'))).$request->query('extension');

        if (! config('hosting.features.domain_api_enabled')) {
            return response()->json([
                'status' => 'not_configured',
                'domain' => $domain,
                'message' => "Pengecekan ketersediaan untuk {$domain} belum terhubung ke API registrar pada tahap MVP. Anda tetap dapat mencantumkan domain ini pada formulir minat pemesanan.",
            ]);
        }

        // Fase 2: hubungkan ke provider WHOIS/RDAP atau API registrar di server-side.
        return response()->json([
            'status' => 'not_configured',
            'domain' => $domain,
            'message' => 'Provider registrar belum dikonfigurasi.',
        ]);
    }
}
