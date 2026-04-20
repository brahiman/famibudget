<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Investment extends Model
{
    use HasFactory;

    protected $fillable = [
        'family_id',
        'account_id',
        'name',
        'type',
        'amount',
        'current_value',
        'investment_date',
        'expected_return_date',
        'description',
        'status',
        'notes'
    ];

    protected $casts = [
        'investment_date'      => 'date',
        'expected_return_date' => 'date',
        'amount'               => 'decimal:2',
        'current_value'        => 'decimal:2',
    ];

    public function family()
    {
        return $this->belongsTo(Family::class);
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function getTypeLabelAttribute()
    {
        return match($this->type) {
            'savings'  => 'Épargne',
            'asset'    => 'Bien matériel',
            'business' => 'Commerce',
            'loan'     => 'Prêt accordé',
            'bank'     => 'Placement bancaire',
            default    => ucfirst($this->type),
        };
    }
}
