<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class License extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être assignés massivement.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'customer_name',
        'customer_email',
        'license_key',
        'expiry_date',
        'hmac_signature',
        'product_type',
        'is_active',
    ];

    /**
     * Les attributs qui doivent être convertis.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'expiry_date' => 'date',
        'is_active'   => 'boolean',
    ];

    /**
     * Scope pour filtrer les licences actives uniquement.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where('expiry_date', '>=', now());
    }

    /**
     * Helper pour savoir si la licence est expirée.
     *
     * @return bool
     */
    public function isExpired()
    {
        return $this->expiry_date->isPast();
    }

    /**
     * Calculer le nombre de jours restants.
     *
     * @return int
     */
    public function daysRemaining()
    {
        return now()->diffInDays($this->expiry_date, false);
    }
}
