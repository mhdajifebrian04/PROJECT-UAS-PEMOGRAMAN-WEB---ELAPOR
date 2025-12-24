<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Report extends Model
{
    use HasFactory;

    // Tentukan kolom mana saja yang boleh diisi (Mass Assignment)
    protected $fillable = ['user_id', 'judul', 'deskripsi', 'kategori', 'lokasi', 'foto', 'status'];

    // Relasi: Satu laporan dimiliki oleh satu User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
