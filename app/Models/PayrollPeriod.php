<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollPeriod extends Model
{
    protected $fillable = [
        'month', 'year', 'start_date', 'end_date', 'status'
    ];

    public function payroll(){
        return $this->hasMany(Payroll::class, 'period_id');
    }
}
