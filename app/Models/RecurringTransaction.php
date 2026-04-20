<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecurringTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'family_id', 'member_id', 'account_id', 'category_id',
        'type', 'amount', 'description', 'frequency', 'start_date', 'end_date', 'is_active'
    ];

    public function family()
    {
        return $this->belongsTo(Family::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
