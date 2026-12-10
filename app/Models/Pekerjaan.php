<?php

namespace App\Models;

use Database\Factories\PekerjaanFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nama'])]
class Pekerjaan extends Model
{
    /** @use HasFactory<PekerjaanFactory> */
    use HasFactory;
}
