<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollItem extends Model
{
    protected $fillable = [
        'payroll_id', 'type', 'name', 'amount', 'is_taxable'
    ];

    public function payroll(){
        return $this->belongsTo(Payroll::class, 'payroll_id');
    }
}
