<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Signatory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'position',
        'is_active',
    ];

    public function rekapitulasis()
    {
        return $this->hasMany(RekapitulasiBiaya::class);
    }
}
