<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Opportunity extends Model
{
    protected $fillable = [
        'company_id',
        'title',
        'slug',
        'description',
        'job_type',
        'location_city',
        'salary_min',
        'salary_max',
        'status',
        'deadline_at',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}