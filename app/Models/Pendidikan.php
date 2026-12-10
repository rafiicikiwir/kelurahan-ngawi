<?php

namespace App\Models;

use Database\Factories\PendidikanFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nama'])]
class Pendidikan extends Model
{
    /** @use HasFactory<PendidikanFactory> */
    use HasFactory;
}
