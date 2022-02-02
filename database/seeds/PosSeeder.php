<?php

use Illuminate\Database\Seeder;

class PosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        for ($i=3; $i <= 30; $i++) { 
            DB::table('poses')->insert([
                'nama' => 'POS'.$i,
                'landmark' => 0,
                'idzoom' => '123',
                'passzoom' => '321',
                'linkzoom' => 'wwww',
                'status' => "Available"
            ]);
        }
    }
}
