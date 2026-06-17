<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveRequest extends Model
{
    protected $fillable = [
        'employee_id', 'leave_type_id', 'start_date',
        'end_date', 'days', 'reason', 'approved_by', 'status'
    ];

    public function employee(){
        return $this->belongsTo(Employee::class, 'employee_id');
    }
    public function leaveType(){
        return $this->belongsTo(LeaveType::class, 'leave_type_id');
    }
    public function approval(){
        return $this->belongsTo(User::class, 'approved_by');
    }

}
