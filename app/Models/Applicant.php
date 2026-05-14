<?php

namespace App\Models;

use App\Models\JobPosition;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Applicant extends Model
{
    use HasFactory;

    protected $fillable = [
        'applicant_names',
        'national_id',
        'email',
        'contact_number',
        'application_date',
        'user_id',
        'job_position_id',
    ];

    protected $casts = [
        'application_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function marks()
    {
        return $this->hasMany(Mark::class);
    }

    public function jobPosition()
    {
        return $this->belongsTo(JobPosition::class);
    }

    public function jobPositions()
    {
        return $this->belongsToMany(JobPosition::class, 'marks')
            ->withPivot('score')
            ->withTimestamps();
    }
}
