<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class userseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();
        
        User::insert([
            [
                'id' => 1,
                'name' => 'Admin',
                'email' => 'Admin@gmail.com',
                'password' => Hash::make('2082004'),
                'role_id' => 1, 
                'created_at' => $now,
                'updated_at' => $now
        ],

        [
                'id' => 2,
                'name' => 'Nada',
                'email' => 'Nada@gmail.com',
                'password' => Hash::make('3082004'),
                'role_id' => 2, 
                'created_at' => $now,
                'updated_at' => $now
        ],
           [
                'id' => 3,
                'name' => 'Joleana',
                'email' => 'Joleana@gmail.com',
                'password' => Hash::make('5082004'),
                'role_id' => 3, 
                'created_at' => $now,
                'updated_at' => $now
        ],
           [
                'id' => 4,
                'name' => 'samearah',
                'email' => 'samerah@gmail.com',
                'password' => Hash::make('6082004'),
                'role_id' => 1, // ← يجب أن يكون 1 لـ Admin
                'created_at' => $now,
                'updated_at' => $now
        ],

        
            
        ]);
    }
}
