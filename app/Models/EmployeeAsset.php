<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeAsset extends Model
{
    protected $fillable = [
        'employee_id', 'asset_id', 'assigned_date',
        'returned_date', 'status'
    ];

    public function employee(){
        return $this->belongsTo(Employee::class, 'employee_id');
    }
    public function asset(){
        return $this->belongsTo(Asset::class, 'asset_id');
    }
}
