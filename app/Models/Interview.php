<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Interview extends Model
{
    protected $fillable = [
        'applicant_id', 'inteviewer_id', 'interview_date', 'score', 'remarks', 'status'
    ];

    public function applicant(){
        return $this->belongsTo(Applicant::class);
    }
    public function interviewer(){
        return $this->belongsTo(Employee::class, 'interviewer_id');
    }
}
