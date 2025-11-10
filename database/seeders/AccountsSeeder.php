<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Admin;
use App\Models\Manager;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AccountsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::updateOrCreate(['email'=>'adminsaja@gmail.com'], ['name'=>'Admin','password'=>Hash::make('123456')]);
        Manager::updateOrCreate(['email'=>'managersaja@gmail.com'], ['name'=>'Manager','password'=>Hash::make('123456')]);
    }
}
