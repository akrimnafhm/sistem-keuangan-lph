<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RekapitulasiBiaya extends Model
{
    use HasFactory;

    protected $fillable = [
        'pelaku_usaha_id',
        'signatory_id',
        'no_rekap',
        'status',
        'wilayah',
        'total_kontrak',
        'unit_cost_auditor',
        'potongan_bpjph',
        'potongan_uin',
        'biaya_admin_lph',
        'pajak',
        'total_biaya_ops',
        'sisa_margin',
        'signature_hash',
        'signature_date',
        'signed_by',
        'finalized_at',
        'verified_name',
        'verified_position',
    ];

    public function pelakuUsaha()
    {
        return $this->belongsTo(PelakuUsaha::class);
    }

    public function signatory()
    {
        return $this->belongsTo(Signatory::class);
    }

    public function auditors()
    {
        return $this->hasMany(RekapitulasiAuditor::class);
    }

    public function details()
    {
        return $this->hasMany(RekapitulasiAuditor::class);
    }
}
