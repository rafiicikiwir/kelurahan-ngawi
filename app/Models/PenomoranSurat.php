<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['level', 'tahun', 'terakhir'])]
class PenomoranSurat extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'terakhir' => 'integer',
        ];
    }
}
