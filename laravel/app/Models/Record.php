<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * The only model: one saved result, either a receipt or a hotel booking.
 * Details live in the JSON "payload" column, so no extra tables are needed.
 */
class Record extends Model
{
    protected $fillable = ['type', 'label', 'total', 'payload'];

    protected $casts = [
        'total'   => 'integer',
        'payload' => 'array',
    ];
}
