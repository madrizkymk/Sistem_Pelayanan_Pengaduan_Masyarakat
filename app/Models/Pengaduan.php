<?php

namespace App\Models;

use App\Models\Laporan;
use App\Models\Pelapor;
use App\Models\TindakLanjut;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'pelapor_id',
    'no_pengaduan',
    'kategori',
    'judul',
    'deskripsi',
    'foto',
    'status',
    'bidang_id',
    'verified_by',
    'verified_at',
    'catatan_admin',
])]
class Pengaduan extends Model
{
    use HasFactory;

    public const STATUS_DIKIRIM = 'dikirim';
    public const STATUS_DIVERIFIKASI = 'diverifikasi';
    public const STATUS_DIPROSES = 'diproses';
    public const STATUS_SELESAI = 'selesai';
    public const STATUS_DITOLAK = 'ditolak';

    public static array $statuses = [
        self::STATUS_DIKIRIM,
        self::STATUS_DIVERIFIKASI,
        self::STATUS_DIPROSES,
        self::STATUS_SELESAI,
        self::STATUS_DITOLAK,
    ];

    public const KATEGORI_SOSIAL = 'Sosial dan Lingkungan Hidup';
    public const KATEGORI_PENDIDIKAN = 'Pendidikan dan Kreativitas';
    public const KATEGORI_SIAGA = 'Siaga Bencana';
    public const KATEGORI_SENI = 'Seni dan Olahraga';
    public const KATEGORI_LAINNYA = 'Lainnya';

    public static array $kategoris = [
        self::KATEGORI_SOSIAL,
        self::KATEGORI_PENDIDIKAN,
        self::KATEGORI_SIAGA,
        self::KATEGORI_SENI,
        self::KATEGORI_LAINNYA,
    ];

    protected $casts = [
        'verified_at' => 'datetime',
    ];

    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(Pelapor::class);
    }

    public function bidang(): BelongsTo
    {
        return $this->belongsTo(User::class, 'bidang_id');
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function tindakLanjuts(): HasMany
    {
        return $this->hasMany(TindakLanjut::class);
    }

    public function laporans(): HasMany
    {
        return $this->hasMany(Laporan::class);
    }
}
