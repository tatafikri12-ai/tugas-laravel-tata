<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    protected $table = 'kategoris';
    protected $primaryKey = 'id_kategori';
    protected $fillable = ['nama_kategori', 'keterangan'];

    public function obats(): HasMany
    {
        return $this->hasMany(Obat::class, 'id_kategori', 'id_kategori');
    }
}