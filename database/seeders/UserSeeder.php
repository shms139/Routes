<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::query()->create([
            "username"=> "shms",
            "mobile"=>"0949609318",
            'password'=>'555',
            'lastname'=>'mohi',
            "position"=>"DamascusMohagireen",
       ]);

        User::query()->create([
            "username"=> "shms2",
            "mobile"=>"0949609317",
            'password'=>'5552',
            "lastname"=> "mohi"
        ]);
        User::query()->create([
            "username"=> "shms3",
            "mobile"=>"0949609316",
            "lastname"=> "mohi",
            'password'=>'5553'
        ]);


    }
}
