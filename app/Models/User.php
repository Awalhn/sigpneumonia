<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'puskesmas_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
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
        ];
    }

    // Relasi ke model Puskesmas
    public function puskesmas()
    {
        return $this->belongsTo(Puskesmas::class, 'puskesmas_id');
    }

    // Helper method untuk mengecek apakah user ber-role superadmin
    public function isSuperadmin(): bool
    {
        return $this->role === 'superadmin';
    }

    // Helper method untuk mengecek apakah user ber-role dinkes
    public function isDinkes(): bool
    {
        return $this->role === 'dinkes';
    }

    // Helper method untuk mengecek apakah user ber-role puskesmas
    public function isPuskesmas(): bool
    {
        return $this->role === 'puskesmas';
    }

    // Query scope untuk mengurutkan user berdasarkan hierarki role (Superadmin -> Dinkes -> Puskesmas) dan alfabet Kecamatan Puskesmas
    public function scopeOrderedByRoleAndLocation($query)
    {
        return $query->leftJoin('puskesmases', 'users.puskesmas_id', '=', 'puskesmases.id')
            ->select('users.*')
            ->orderByRaw("FIELD(users.role, 'superadmin', 'dinkes', 'puskesmas')")
            ->orderByRaw("CASE WHEN users.role = 'puskesmas' THEN puskesmases.kecamatan ELSE users.name END ASC")
            ->orderByRaw("CASE WHEN users.role = 'puskesmas' THEN puskesmases.nama_puskesmas ELSE users.name END ASC")
            ->orderBy('users.name', 'asc');
    }
}
