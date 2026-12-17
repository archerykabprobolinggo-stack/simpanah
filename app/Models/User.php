<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'nik',
        'email',
        'username',
        'password',
        'role',
        'gender',
        'pob',
        'birth_date',
        'age',
        'category_age',
        'phone',
        'address',
        'photo',
        'doc_kk',
        'doc_ktp_kia',
        'doc_akte',
        'join_year',
        'status',
        'division',
        'category',
        'distance',
        'license_level',
        'license_number',
        'coaching_specialization',
        'is_athlete',
        'doc_certificate',
        
        // Field peralatan:
        'riser_handle',
        'limbs',
        'sight',
        'stabilizer',
        'arrow_spine',
        'arrow_count',
        'gear_readiness',
    ];

    /**
     * Atribut yang disembunyikan saat serialisasi.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Mengembalikan tipe data asli dari atribut.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'birth_date'        => 'date',
            'is_athlete'        => 'boolean',
        ];
    }

    /**
     * Periksa apakah user memiliki role tertentu.
     *
     * @param string|array $roles
     * @return bool
     */
    public function hasRole(string|array $roles): bool
    {
        if (is_array($roles)) {
            return in_array($this->role, $roles, true);
        }

        return $this->role === $roles;
    }

    /**
     * Relasi ke grup yang diikuti (sebagai atlet/pelatih pendamping).
     */
    public function groups()
    {
        return $this->belongsToMany(Group::class, 'group_users', 'user_id', 'group_id')
                    ->withPivot('role_in_group')
                    ->withTimestamps();
    }

    /**
     * Relasi ke grup yang diampu sebagai Head Coach.
     */
    public function coachedGroups()
    {
        return $this->hasMany(Group::class, 'head_coach_id');
    }

    /**
     * Relasi ke Divisi User.
     */
    public function division()
    {
        return $this->belongsTo(Division::class, 'division_id');
    }

    /**
     * Relasi ke Data Skoring Atlet.
     */
    public function scorings()
    {
        return $this->hasMany(Scoring::class, 'user_id');
    }

    /**
     * Relasi ke Program Latihan Atlet.
     */
    public function trainingPrograms()
    {
        return $this->hasMany(TrainingProgram::class, 'athlete_id');
    }
}