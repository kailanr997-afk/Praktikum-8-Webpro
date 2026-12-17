<?php

namespace Modules\Buku\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Buku\Database\Factories\BukuFactory;

class Buku extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['judul', 'penulis', 'penerbit', 'tahun_terbit', 'stok'];

    // protected static function newFactory(): BukuFactory
    // {
    //     // return BukuFactory::new();
    // }
}