<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeePayment extends Model
{
    protected $fillable = ['student_id', 'amount', 'month', 'paid_on'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
