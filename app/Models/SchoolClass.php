<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    protected $fillable = ['grade', 'section', 'room'];

    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function classTeacher()
    {
        return $this->hasOne(Teacher::class);
    }

    public function label(): string
    {
        return $this->grade . '-' . $this->section;
    }
}
