<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaxConfiguration extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'rate',
        'type',
        'description',
    ];

    protected $casts = [
        'rate' => 'decimal:4',
    ];
}
