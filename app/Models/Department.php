<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Department extends Model
{
    use HasFactory, SoftDeletes;
    protected $primayKey = 'department_id';
    protected $fillable = [
        'department_name',
        'department_code',
        'description',
        'head_of_department',
        'status',
        'created_by',
        'updated_by'
    ];

    public function creator(){
        return $this->belongsTo(User::class, 'created_by');
    }
    public function updator(){
        return $this->belongsTo(User::class, 'updated_by');
    }
    public function hod(){
        return $this->belongsTo(Employee::class, 'head_of_department', 'employee_id');
    }
    public function position(){
        return $this->hasMany(Position::class, 'department_id');
    }
    public function jobPosition(){
        return $this->hasMany(JobPosition::class, 'department_id', 'department_id');
    }
}
