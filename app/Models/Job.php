<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Job extends Model
{
    protected $table = 'jobs';

    protected $fillable = [
        'company_id','email','job_title','job_type','location','salary',
        'description','job_link','status'
    ];

    public $timestamps = false; // using UNIX timestamps

    // ✅ ADD THIS RELATIONSHIP
    public function company()
    {
        return $this->belongsTo(User::class, 'company_id', 'id');
    }
}
