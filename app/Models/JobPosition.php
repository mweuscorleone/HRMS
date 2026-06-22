<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobPosition extends Model
{
    protected $fillable = [
        'department_id', 'title', 'vacancies',
        'closing_date', 'status'
    ];

    public function department(){
        return $this->belongsTo(Department::class, 'department_id', 'department_id');
    }
    public function applicant(){
        return $this->hasMany(Applicant::class);
    }
}
