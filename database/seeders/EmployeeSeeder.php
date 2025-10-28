<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        DB::table('employees')->insert([
            'nama' => 'mamat',
            'email'=>'mat@gmail.com',
            'jeniskelamin' => 'cowo',
            'notlp' => '999911112222',
            'lembaga'=>'wkr',
            'keperluan'=>'jalan',
        ]);
    }
}
