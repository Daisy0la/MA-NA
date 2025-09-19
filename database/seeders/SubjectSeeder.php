<?php

namespace Database\Seeders;

use App\Models\Subject;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();
        
        Subject::insert([
            ['id'=>1 , 'name'=>'Quran' ,  'created_at' => $now ,  'updated_at' => $now],
            ['id'=>2 , 'name'=>'Islamic' ,  'created_at' => $now ,  'updated_at' => $now],
            ['id'=>3 , 'name'=>'Arabic language' ,  'created_at' => $now ,  'updated_at' => $now],
            ['id'=>4 , 'name'=>'English' ,  'created_at' => $now ,  'updated_at' => $now],
            ['id'=>5 , 'name'=>'Mathematics' ,  'created_at' => $now ,  'updated_at' => $now],
            ['id'=>6 , 'name'=>'Chemistry' ,  'created_at' => $now ,  'updated_at' => $now],
            ['id'=>7 , 'name'=>'Physics' ,  'created_at' => $now ,  'updated_at' => $now],
            ['id'=>8 , 'name'=>'Science' ,  'created_at' => $now ,  'updated_at' => $now],


        ]);
          
    }
}
