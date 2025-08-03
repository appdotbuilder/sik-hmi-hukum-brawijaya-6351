<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\Bidang
 *
 * @property int $id
 * @property string $name
 * @property string $code
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Absensi> $absensis
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|Bidang newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Bidang newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Bidang query()
 * @method static \Illuminate\Database\Eloquent\Builder|Bidang whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Bidang whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Bidang whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Bidang whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Bidang whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Bidang whereUpdatedAt($value)
 * @method static \Database\Factories\BidangFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class Bidang extends Model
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
     * Get all absensis for this bidang.
     */
    public function absensis(): HasMany
    {
        return $this->hasMany(Absensi::class);
    }
}