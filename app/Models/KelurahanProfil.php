<?php

namespace App\Models;

use Database\Factories\KelurahanProfilFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nama', 'kode', 'alamat', 'nama_lurah', 'nip_lurah', 'logo_path'])]
class KelurahanProfil extends Model
{
    /** @use HasFactory<KelurahanProfilFactory> */
    use HasFactory;
}
