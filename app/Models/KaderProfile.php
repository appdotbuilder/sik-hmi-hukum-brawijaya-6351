<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\KaderProfile
 *
 * @property int $id
 * @property int $user_id
 * @property string|null $nik
 * @property string|null $photo_path
 * @property string $nama
 * @property int $komisariat_id
 * @property string $jurusan
 * @property string $pt
 * @property string|null $golongan_darah
 * @property string|null $no_whatsapp
 * @property string|null $alamat_malang
 * @property bool $profile_completed
 * @property bool $verified_by_admin
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $user
 * @property-read \App\Models\Komisariat $komisariat
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|KaderProfile newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|KaderProfile newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|KaderProfile query()
 * @method static \Illuminate\Database\Eloquent\Builder|KaderProfile whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|KaderProfile whereNik($value)
 * @method static \Illuminate\Database\Eloquent\Builder|KaderProfile wherePhotoPath($value)
 * @method static \Illuminate\Database\Eloquent\Builder|KaderProfile whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder|KaderProfile whereKomisariatId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|KaderProfile whereJurusan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|KaderProfile wherePt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|KaderProfile whereGolonganDarah($value)
 * @method static \Illuminate\Database\Eloquent\Builder|KaderProfile whereNoWhatsapp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|KaderProfile whereAlamatMalang($value)
 * @method static \Illuminate\Database\Eloquent\Builder|KaderProfile whereProfileCompleted($value)
 * @method static \Illuminate\Database\Eloquent\Builder|KaderProfile whereVerifiedByAdmin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|KaderProfile whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|KaderProfile whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|KaderProfile whereUpdatedAt($value)
 * @method static \Database\Factories\KaderProfileFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class KaderProfile extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'nik',
        'photo_path',
        'nama',
        'komisariat_id',
        'jurusan',
        'pt',
        'golongan_darah',
        'no_whatsapp',
        'alamat_malang',
        'profile_completed',
        'verified_by_admin',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'profile_completed' => 'boolean',
        'verified_by_admin' => 'boolean',
    ];

    /**
     * Get the user that owns the profile.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the komisariat that the kader belongs to.
     */
    public function komisariat(): BelongsTo
    {
        return $this->belongsTo(Komisariat::class);
    }

    /**
     * Check if profile is complete.
     */
    public function isComplete(): bool
    {
        return !empty($this->nama) && 
               !empty($this->no_whatsapp) && 
               !empty($this->alamat_malang) &&
               !empty($this->golongan_darah);
    }

    /**
     * Mark profile as completed.
     */
    public function markAsCompleted(): void
    {
        if ($this->isComplete()) {
            $this->update(['profile_completed' => true]);
        }
    }
}