<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserIdentification extends Model
{
    protected $fillable = [
        'identity_type',
        'identity_number',
        'identity_image',
        'user_id',
    ];
}
