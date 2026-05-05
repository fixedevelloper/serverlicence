<?php


use Carbon\Carbon;
use Illuminate\Support\Facades\Route;

use App\Models\License;
use Illuminate\Http\Request;

Route::post('/verify-license', function (Request $request) {
    $license = License::where('license_key', $request->key)
        ->where('is_active', true)
        ->first();

    // 1. Si la clé n'existe pas du tout ou est désactivée manuellement
    if (!$license) {
        return response()->json([
            'valid' => false,
            'message' => 'Clé invalide ou inexistante'
        ], 404);
    }

    // 2. Vérification de l'expiration
    $now = Carbon::now();
    $isExpired = $now->greaterThan($license->expiry_date);
    $daysLeft = $now->diffInDays($license->expiry_date, false); // false permet d'avoir un nombre négatif si expiré

    return response()->json([
        'valid' => true,
        'license_key' => $license->license_key,
        'expiry_date' => $license->expiry_date->format('d/m/Y'),
        'expired' => $isExpired,
        'days_left' => (int) $daysLeft,
        'product_type' => $license->product_type
    ]);
});
