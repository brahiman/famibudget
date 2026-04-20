<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlannedExpense extends Model
{
    use HasFactory;

    protected $fillable = [
        'family_id',
        'category_id',
        'name',
        'amount',
        'planned_date',
        'description',
        'is_recurring',
        'status'
    ];

    protected $casts = [
        'planned_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function family()
    {
        return $this->belongsTo(Family::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
