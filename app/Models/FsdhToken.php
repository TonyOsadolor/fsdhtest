<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FsdhToken extends Model
{
    /**
     * Attribute that are not mass assignable.
     * @var array
     */
    protected $guarded = ['id'];

    /**
     * Attributes that should be cast to native types.
     * @var array
     */
    protected $casts = [
        'expires_in' => 'integer',
        'expires_at' => 'datetime',
    ];
}
