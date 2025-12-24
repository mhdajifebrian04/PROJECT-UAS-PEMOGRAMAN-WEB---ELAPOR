<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $table = 'reports';

    protected $fillable = [
        'user_id',
        'judul',
        'deskripsi',
        'kategori',
        'lokasi',
        'foto',
        'status',
        'file_pendukung', // Izin simpan nama file lampiran
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
