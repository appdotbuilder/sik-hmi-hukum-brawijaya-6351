<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\User
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string $role
 * @property bool $is_active
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\KaderProfile|null $kaderProfile
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\BookLoan> $bookLoans
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AbsensiRecord> $absensiRecords
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Book> $createdBooks
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Absensi> $createdAbsensis
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User query()
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereUpdatedAt($value)
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the kader profile associated with the user.
     */
    public function kaderProfile(): HasOne
    {
        return $this->hasOne(KaderProfile::class);
    }

    /**
     * Get all book loans for this user.
     */
    public function bookLoans(): HasMany
    {
        return $this->hasMany(BookLoan::class);
    }

    /**
     * Get all absensi records for this user.
     */
    public function absensiRecords(): HasMany
    {
        return $this->hasMany(AbsensiRecord::class);
    }

    /**
     * Get all books created by this user.
     */
    public function createdBooks(): HasMany
    {
        return $this->hasMany(Book::class, 'created_by');
    }

    /**
     * Get all absensis created by this user.
     */
    public function createdAbsensis(): HasMany
    {
        return $this->hasMany(Absensi::class, 'created_by');
    }

    /**
     * Check if user is administrator.
     */
    public function isAdministrator(): bool
    {
        return $this->role === 'administrator';
    }

    /**
     * Check if user is pengurus.
     */
    public function isPengurus(): bool
    {
        return $this->role === 'pengurus';
    }

    /**
     * Check if user is kader.
     */
    public function isKader(): bool
    {
        return $this->role === 'kader';
    }

    /**
     * Check if user has admin or pengurus privileges.
     */
    public function hasAdminPrivileges(): bool
    {
        return in_array($this->role, ['administrator', 'pengurus']);
    }
}