<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserDetails extends Model
{
    protected $fillable = [
        'employment_status',
        'annual_income',
        'account_type',
        'debit_card',
        'transaction_pin',
        'security_question',
        'security_answer',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
