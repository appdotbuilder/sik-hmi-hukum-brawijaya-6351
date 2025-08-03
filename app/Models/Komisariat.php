<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\Komisariat
 *
 * @property int $id
 * @property string $name
 * @property string $code
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\KaderProfile> $kaderProfiles
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|Komisariat newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Komisariat newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Komisariat query()
 * @method static \Illuminate\Database\Eloquent\Builder|Komisariat whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Komisariat whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Komisariat whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Komisariat whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Komisariat whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Komisariat whereUpdatedAt($value)
 * @method static \Database\Factories\KomisariatFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class Komisariat extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'code',
        'description',
    ];

    /**
     * Get all kader profiles in this komisariat.
     */
    public function kaderProfiles(): HasMany
    {
        return $this->hasMany(KaderProfile::class);
    }
}