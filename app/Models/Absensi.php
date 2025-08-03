<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\Absensi
 *
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property int $bidang_id
 * @property string $program_kegiatan
 * @property \Illuminate\Support\Carbon $start_time
 * @property \Illuminate\Support\Carbon $end_time
 * @property string $status
 * @property int $created_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Bidang $bidang
 * @property-read \App\Models\User $creator
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AbsensiRecord> $records
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|Absensi newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Absensi newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Absensi query()
 * @method static \Illuminate\Database\Eloquent\Builder|Absensi whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Absensi whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Absensi whereBidangId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Absensi whereProgramKegiatan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Absensi whereStartTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Absensi whereEndTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Absensi whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Absensi whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Absensi whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Absensi whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Absensi whereUpdatedAt($value)
 * @method static \Database\Factories\AbsensiFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class Absensi extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'description',
        'bidang_id',
        'program_kegiatan',
        'start_time',
        'end_time',
        'status',
        'created_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    /**
     * Get the bidang that owns this absensi.
     */
    public function bidang(): BelongsTo
    {
        return $this->belongsTo(Bidang::class);
    }

    /**
     * Get the user who created this absensi.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get all attendance records for this absensi.
     */
    public function records(): HasMany
    {
        return $this->hasMany(AbsensiRecord::class);
    }

    /**
     * Check if absensi is currently open.
     */
    public function isOpen(): bool
    {
        return $this->status === 'open' && 
               now()->between($this->start_time, $this->end_time);
    }

    /**
     * Get attendance statistics.
     */
    public function getAttendanceStats(): array
    {
        $total = $this->records()->count();
        $hadir = $this->records()->where('status', 'hadir')->count();
        $izin = $this->records()->where('status', 'izin')->count();
        $alpha = $this->records()->where('status', 'alpha')->count();

        return [
            'total' => $total,
            'hadir' => $hadir,
            'izin' => $izin,
            'alpha' => $alpha,
        ];
    }
}