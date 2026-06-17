<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveType extends Model
{
    protected $fillable = [
        'name', 'days_allowed', 'carry_forward', 'status'
    ];

    public function leaveRequest(){
        return $this->hasMany(LeaveRequest::class, 'leave_type_id');
    }
    public function leaveBalance(){
        return $this->hasMany(LeaveBalance::class, 'leave_type_id');
    }
}
