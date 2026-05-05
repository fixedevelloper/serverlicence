<?php


namespace App\Http\Controllers;

use App\Http\Services\LicenseGeneratorService;
use App\Models\License;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

use Illuminate\Support\Facades\Log;

class LicenseManagerController extends Controller
{
    /**
     * Affiche la liste des licences générées
     */
    public function index()
    {
        $licenses = License::latest()->get();
        return view('licenses.index', compact('licenses'));
    }

    /**
     * Génère et enregistre une nouvelle licence sur mesure
     * @param Request $request
     * @param LicenseGeneratorService $service
     * @return RedirectResponse
     */
    public function store(Request $request, LicenseGeneratorService $service)
    {
        // 1. Validation stricte des données entrantes
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'product_type'  => 'required|in:LITE,PRO,ULTRA',
            'expiry_date'   => 'required|date|after:today',
            'customer_email'=> 'nullable|email'
        ]);

        try {
            // 2. Appel au service pour générer le pack (Clé + Signature HMAC)
            // Le service utilise la date choisie manuellement pour sceller la signature
            $licensePack = $service->generateLicensePack(
                $validated['product_type'],
                $validated['expiry_date']
            );

            // 3. Persistance dans la base de données du Master Keygen
            License::create([
                'customer_name'  => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'license_key'    => $licensePack['key'],
                'expiry_date'    => $licensePack['expiry_date'],
                'hmac_signature' => $licensePack['signature'],
                'product_type'   => $validated['product_type'],
                'is_active'      => true,
            ]);

            // 4. Retour avec message de succès
            return redirect()->route('licenses.index')->with('success', "Licence pour {$validated['customer_name']} générée avec succès !");

        } catch (\Exception $e) {
            // En cas d'erreur (ex: problème de config du Secret Salt)
            Log::error("Erreur génération licence: " . $e->getMessage());
            return back()->withInput()->with('error', "Erreur lors de la génération de la signature de sécurité.");
        }
    }

    /**
     * Supprimer une licence de l'historique
     */
    public function destroy(License $license)
    {
        $license->delete();
        return back()->with('success', 'Licence supprimée de l\'historique.');
    }
}
