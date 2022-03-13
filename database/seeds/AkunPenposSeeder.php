<?php

use Illuminate\Database\Seeder;

class AkunPenposSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        for ($i=1; $i <= 30; $i++) { 
            DB::table('users')->insert([
                'name' => 'PENPOS'.$i,
                'email' => 'penpos'.$i.'@cegubaya.com',
                'role' => 'penpos',
                'idposes' => $i,
                'password' => Hash::make('penp0s'.$i),

            ]);
        }
        
    }
}
