<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggans';
    protected $fillable = [
        'id_tema',
        'nama_suami',
        'ayah_suami',
        'ibu_suami',
        'nama_istri',
        'ayah_istri',
        'ibu_istri',
        'tempat_akad',
        'tanggal_akad',
        'waktu_akad',
        'tempat_resepsi',
        'tanggal_resepsi',
        'waktu_resepsi',
        'maps_link',
        'foto_istri',
        'foto_suami',
        'foto_utama',
        'id_musik',
    ];
    public function tema()
    {
        return $this->belongsTo(Tema::class, 'id_tema');
    }
    public function musik()
    {
        return $this->belongsTo(Musik::class, 'id_musik');
    }
    public function galleries()
    {
        return $this->hasMany(Galery::class);
    }

    public function stories()
    {
        return $this->hasMany(Story::class);
    }
}