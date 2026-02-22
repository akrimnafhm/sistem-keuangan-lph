<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $nama
 * @property string $email
 * @property string $nomor_aktif
 * @property string $status
 */
class Auditor extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nama',
        'email',
        'nomor_aktif',
        'status',
    ];

    // Relasi ke Pelaku Usaha (Pivot)
    public function pelakuUsahas()
    {
        return $this->belongsToMany(PelakuUsaha::class, 'auditor_pelaku_usaha');
    }
}