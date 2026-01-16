<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    protected $table = 'job_applications';

    // you use createtime instead of created_at, so disable timestamps
    public $timestamps = false;

    protected $fillable = [
        'job_id',
        'name',
        'email',
        'resume',
        'createtime',
        'createip',
        'status',
    ];

    // relationships (optional convenience)
    public function job()
    {
        return $this->belongsTo(\App\Models\Job::class, 'job_id');
    }
}
