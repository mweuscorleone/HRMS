<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Applicant extends Model
{
    protected $fillable = [
        'job_position_id', 'first_name', 'last_name',
        'email', 'phone', 'resume', 'status'
];

    public function jobPosition(){
        return $this->belongsTo(JobPosition::class);
    }
    public function interview(){
        return $this->hasMany(Interview::class);
    }
}
