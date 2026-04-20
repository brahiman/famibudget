<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'family_id', 'name', 'lender', 'amount', 'interest_rate',
        'loan_date', 'due_date', 'status', 'description'
    ];

    protected $casts = [
        'loan_date' => 'date',
        'due_date' => 'date',
        'amount' => 'decimal:2',
        'interest_rate' => 'decimal:2',
    ];

    public function family()
    {
        return $this->belongsTo(Family::class);
    }

    public function payments()
    {
        return $this->hasMany(LoanPayment::class);
    }

    // Montant déjà payé
    public function getPaidAmountAttribute()
    {
        return $this->payments->sum('amount_paid');
    }

    // Montant restant à payer
    public function getRemainingAmountAttribute()
    {
        return max(0, $this->amount - $this->paid_amount);
    }

    // Statut en français
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'active' => 'En cours',
            'completed' => 'Terminé',
            'overdue' => 'En retard',
            default => ucfirst($this->status),
        };
    }
}
