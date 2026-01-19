<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobApplication extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'status' ,
        'aiGeneratedScore',
        'aiGeneratedFeedback',
        'jobVacancyId',
        'resumeId',
        'userId'
    ];

    protected $dates = [
        'deleted_at',
    ];
    public function casts()
    {
        return [
            'deleted_at' => 'datetime'
        ];
    }

    public function jobVacancy()
    {
        return $this->belongsTo(JobVacancy::class, 'jobVacancyId', 'id');
    }
    public function resume()
    {
        return $this->belongsTo(Resume::class, 'resumeId', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'userId', 'id');
    }
}
