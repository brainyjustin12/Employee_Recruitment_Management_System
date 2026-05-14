<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobPosition extends Model
{
    use HasFactory;

    protected $fillable = [
        'position_name',
        'department',
        'required_qualification',
        'description',
    ];

    public function marks()
    {
        return $this->hasMany(Mark::class);
    }

    public function applicants()
    {
        return $this->belongsToMany(Applicant::class, 'marks')
            ->withPivot('score')
            ->withTimestamps();
    }
}
