<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        # ORM -> Eloquent (Recomended)
        $user = new User;
        $user->document = 75123120;
        $user->fullname = 'Herrera la h mundial';
        $user->gender = 'male';
        $user->birthdate = '2004-03-06';
        $user->photo = 'male-1.jpg';
        $user->phone = '310123120';
        $user->email = 'herrera@gmail.com';
        $user->password = bcrypt ('herrera@gmail.com');
        $user->role = 'Administrador';
        $user->save();

        # Array
        DB::table('users')->insert([
        'document' => 888888888,
        'fullname' => 'rey farru',
        'gender' => 'male',
        'birthdate' => '2004-03-06',
        'photo' => 'male-2.jpg',
        'phone' => '31012314432',
        'email' =>'reyfarru@gmail.com',
        'password' => bcrypt('admin'),
        "created_at" => now (),
        "updated_at" => now ()
        ]);
    }
}
