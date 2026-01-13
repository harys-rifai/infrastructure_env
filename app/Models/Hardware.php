<?php

namespace App\Models;

use App\Traits\HasComapanyId; // pastikan penamaan trait benar (Company vs Comapany)

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Hardware extends Model
{
    use HasFactory;
    use SoftDeletes; // <- aktifkan soft deletes

    protected $fillable = [
        'serial', 'make', 'model', 'status', 'type',
        'os_name', 'os_version', 'ram', 'cpu',
        'user_id', 'provaider_id', 'purchased_at',
        'current',
        'note',
    ];

    protected $casts = [
        'purchased_at' => 'datetime',
        'current' => 'boolean', // <- cast boolean untuk toggle
        'ram' => 'integer',     // opsional, biar formatStateUsing lebih konsisten
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function provaider(): BelongsTo
    {
        return $this->belongsTo(Provaider::class);
    }
}
