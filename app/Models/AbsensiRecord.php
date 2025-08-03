<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\AbsensiRecord
 *
 * @property int $id
 * @property int $absensi_id
 * @property int $user_id
 * @property \Illuminate\Support\Carbon $attended_at
 * @property string $status
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Absensi $absensi
 * @property-read \App\Models\User $user
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord query()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord whereAbsensiId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord whereAttendedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord whereUpdatedAt($value)
 * @method static \Database\Factories\AbsensiRecordFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class AbsensiRecord extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'absensi_id',
        'user_id',
        'attended_at',
        'status',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'attended_at' => 'datetime',
    ];

    /**
     * Get the absensi that this record belongs to.
     */
    public function absensi(): BelongsTo
    {
        return $this->belongsTo(Absensi::class);
    }

    /**
     * Get the user who made this attendance record.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get formatted status.
     */
    public function getStatusNameAttribute(): string
    {
        return match($this->status) {
            'hadir' => 'Hadir',
            'izin' => 'Izin',
            'alpha' => 'Alpha',
            default => $this->status,
        };
    }
}