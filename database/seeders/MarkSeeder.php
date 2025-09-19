<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\Mark;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MarkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    // public function run(): void
    // {
    //     $students = User::where('role_id' , 3)->get();
    //     $exams= Exam::all();
    //     foreach($students as $student){
    //         foreach($exams as $exam){
    //             Mark::create([
    //                 'student_id'=>$student->id,
    //                 'exam_id'=>$exam->id,
    //                 'marks_obtained'=>rand(40,100),
    //             ]);
    //         }
    //     }
    // }
    public function run(): void
{
    $students = User::where('role_id', 3)->get();
    $exams = Exam::all();
    
    $this->command->info("Students found: " . $students->count());
    $this->command->info("Exams found: " . $exams->count());
    
    $count = 0;
    foreach ($students as $student) {
        foreach ($exams as $exam) {
            try {
                Mark::create([
                    'student_id' => $student->id,
                    'exam_id' => $exam->id,
                    'marks_obtained' => rand(40, 100),
                ]);
                $count++;
            } catch (\Exception $e) {
                $this->command->error("Error creating mark: " . $e->getMessage());
            }
        }
    }
    
    $this->command->info("Successfully created {$count} marks");
}
}
