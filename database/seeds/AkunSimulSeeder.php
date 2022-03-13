<?php

use Illuminate\Database\Seeder;

class AkunSimulSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        for ($i=1; $i <= 20; $i++) { 
            DB::table('users')->insert([
                'name' => 'TIM SIMUL'.$i,
                'email' => 'timsimul'.$i.'@cegubaya.com',
                'role' => 'peserta',
                'password' => Hash::make('t1ms1mul'.$i),

            ]);
        }
    }
}
