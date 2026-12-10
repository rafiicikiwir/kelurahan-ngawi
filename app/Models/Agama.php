<?php

namespace App\Models;

use Database\Factories\AgamaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nama'])]
class Agama extends Model
{
    /** @use HasFactory<AgamaFactory> */
    use HasFactory;
}
