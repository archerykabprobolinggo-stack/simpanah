<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Scoring extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'program_id', // Tambahkan ini agar dapat disimpan via Scoring::create()
        'session_type',
        'distance',
        'target_face',
        'session_1_data',
        'session_1_score',
        'session_2_data',
        'session_2_score',
        'total_score',
        'total_x',
        'total_ten',
    ];

    protected $casts = [
        'session_1_data'  => 'array',
        'session_2_data'  => 'array',
        'session_1_score' => 'integer',
        'session_2_score' => 'integer',
        'total_score'     => 'integer',
        'total_x'         => 'integer',
        'total_ten'       => 'integer',
    ];

    // Relasi ke model User (Atlet)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke model TrainingProgram
    public function program()
    {
        return $this->belongsTo(TrainingProgram::class, 'program_id');
    }
}