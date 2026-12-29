<?php

namespace Database\Seeders;

use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $classes = collect();

        foreach ([6, 7, 8, 9, 10] as $grade) {
            foreach (['A', 'B'] as $section) {
                $classes->push(SchoolClass::create([
                    'grade' => $grade,
                    'section' => $section,
                    'room' => 'Room ' . ($grade * 2 + ($section === 'B' ? 1 : 0)),
                ]));
            }
        }

        Teacher::create(['name' => 'Fatima Noor', 'subject' => 'Mathematics', 'phone' => '0300-1234567', 'joined_on' => '2021-08-02', 'school_class_id' => $classes[4]->id]);
        Teacher::create(['name' => 'Ahmed Raza', 'subject' => 'English', 'phone' => '0321-7654321', 'joined_on' => '2020-01-13', 'school_class_id' => $classes[6]->id]);
        Teacher::create(['name' => 'Shazia Bibi', 'subject' => 'Urdu', 'phone' => '0333-4567890', 'joined_on' => '2019-08-19', 'school_class_id' => $classes[0]->id]);

        $admissions = [
            ['Ayesha Khan', 1, 'Bilal Khan', '0301-2345678', 2900],
            ['Muhammad Ahmed Raza', 6, 'Shahid Raza', '0322-3456789', 3600],
            ['Fatima Zahra', 3, 'Nasir Mehmood', '0334-4567890', 3200],
            ['Ali Hamza', 4, 'Rana Tariq', '0300-5678901', 3400],
            ['Hira Shahid', 9, 'Shahid Iqbal', '0312-6789012', 3800],
            ['Usman Ghani', 0, 'Abdul Ghani', '0345-7890123', 2900],
        ];

        foreach ($admissions as $i => [$name, $classIndex, $guardian, $phone, $fee]) {
            Student::create([
                'name' => $name,
                'school_class_id' => $classes[$classIndex]->id,
                'roll_no' => $i + 1,
                'guardian_name' => $guardian,
                'guardian_phone' => $phone,
                'monthly_fee' => $fee,
                'admission_date' => now()->subDays($i)->toDateString(),
            ]);
        }
    }
}
