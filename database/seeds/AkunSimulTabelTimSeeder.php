<?php

use Illuminate\Database\Seeder;

class AkunSimulTabelTimSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        for ($i=1; $i <= 20; $i++) { 
            DB::table('tim')->insert([
                'nama' => 'TIM SIMUL'.$i,
                'sekolah' => 'Sekolah Tim Simul '.$i,
                'alamat_sekolah' => 'Alamat Tim Simul'.$i,
                'status' => 'confirmed',
                'status_file' => 'confirmed',
                'kab_kota_id' => '12',
                'users_id' => $i+31,
                'file_zip_id' => $i+31,
                'status_lomba' => 'peserta',
                'status_peserta' => 'active',
            ]);
        }
    }
}
