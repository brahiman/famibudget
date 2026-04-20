<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'family_id',
        'account_id',
        'category_id',
        'member_id',           // Payeur (qui a sorti l'argent)
        'beneficiary_id',      // Bénéficiaire interne (membre de la famille)
        'external_beneficiary', // ← NOUVEAU : Nom du bénéficiaire externe (association, ami, etc.)
        'type',
        'amount',
        'transaction_date',
        'description',
        'notes'
    ];

    protected $casts = [
        'transaction_date' => 'date',
        'amount' => 'decimal:2',
    ];

    /**
     * Relations
     */
    public function family()
    {
        return $this->belongsTo(Family::class);
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function member()           // Payeur
    {
        return $this->belongsTo(Member::class, 'member_id');
    }

    public function beneficiary()      // Bénéficiaire interne (membre de la famille)
    {
        return $this->belongsTo(Member::class, 'beneficiary_id');
    }

    /**
     * Accesseur : Retourne le nom du bénéficiaire (interne ou externe)
     */
    public function getBeneficiaryNameAttribute()
    {
        if ($this->external_beneficiary) {
            return $this->external_beneficiary . ' (extérieur)';
        }

        if ($this->beneficiary) {
            return $this->beneficiary->name;
        }

        return 'Famille entière';
    }

    /**
     * Accesseur : Retourne si la dépense est pour un bénéficiaire externe
     */
    public function getIsExternalBeneficiaryAttribute()
    {
        return !is_null($this->external_beneficiary);
    }
}
