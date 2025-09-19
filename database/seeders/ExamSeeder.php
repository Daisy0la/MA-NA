<?php

namespace Database\Seeders;

use App\Models\Exam;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $examTypes=['Mid-Term' , 'Final'];
        $subjectIds=[1 , 2 , 3 , 4 , 5 , 6 , 7 , 8];
        $starDate=Carbon::now();
        foreach($subjectIds as $index=>$subjectId){
            foreach($examTypes as $typeindex=>$type){
                Exam::create([
                    'name' => $type,
                    'date' => $starDate ->copy()->addDay($index * 5 + $typeindex),
                    'subject_id' => $subjectId

                ]);
            }
        }
    }
}
