<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AccountType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'normal_balance',
    ];

    public function chartAccounts(): HasMany
    {
        return $this->hasMany(ChartOfAccount::class);
    }
}
