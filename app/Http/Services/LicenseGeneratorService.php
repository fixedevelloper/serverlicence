<?php


namespace App\Http\Services;

use Illuminate\Support\Str;

class LicenseGeneratorService
{
    /**
     * Génère un pack de licence complet (Clé + Signature HMAC)
     */
    public function generateLicensePack($type, $expiryDate)
    {
        // 1. Génération de la clé structurée
        $prefix = "RESTO-" . strtoupper($type);
        $random1 = strtoupper(Str::random(4));
        $random2 = strtoupper(Str::random(4));
        $year = date('Y');
        $key = "{$prefix}-{$random1}-{$random2}-{$year}";

        // 2. Récupération du Secret Salt (doit être le même que sur le projet Resto)
        $salt = config('app.license_secret') ?? "VOTRE_PHRASE_SECRETE_PAR_DEFAUT";

        // 3. Calcul de la signature HMAC
        // IMPORTANT : On concatène la Clé et la Date (format Y-m-d)
        $signature = hash_hmac('sha256', $key . $expiryDate, $salt);

        return [
            'key' => $key,
            'expiry_date' => $expiryDate,
            'signature' => $signature
        ];
    }
}
