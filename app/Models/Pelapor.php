<?php

namespace App\Models;

use App\Models\Pengaduan;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama', 'no_hp', 'alamat'])]
class Pelapor extends Model
{
    use HasFactory;

    public function pengaduans(): HasMany
    {
        return $this->hasMany(Pengaduan::class);
    }
}
