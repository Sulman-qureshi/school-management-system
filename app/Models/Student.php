<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['name', 'school_class_id', 'roll_no', 'guardian_name', 'guardian_phone', 'date_of_birth', 'monthly_fee', 'admission_date'];

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function feePayments()
    {
        return $this->hasMany(FeePayment::class)->latest('paid_on');
    }

    public function attendance()
    {
        return $this->hasMany(Attendance::class)->latest('date');
    }
}
