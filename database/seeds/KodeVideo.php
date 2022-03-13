<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class KodeVideo extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        for($i=1; $i <= 20; $i++)
        {
            DB::table('kode_video')->insert([
                'nomor_soal' => 3,
                'kode' => Str::random(10),
				'link' => 'https://drive.google.com/file/d/1NWzziVja7lgnCOVeSLLVP2Ps8uvT28vU/view?usp=sharing',
				'status' => 'valid',
            ]);
            DB::table('kode_video')->insert([
                'nomor_soal' => 4,
                'kode' => Str::random(10),
				'link' => 'https://drive.google.com/file/d/1Iyy053T6OVLiNhwoeGuoIx-u5SMhpKaY/view?usp=sharing',
				'status' => 'valid',
            ]);
            DB::table('kode_video')->insert([
                'nomor_soal' => 5,
                'kode' => Str::random(10),
				'link' => 'https://drive.google.com/file/d/1VYlQ8xp8OERvFtRHl_9im0pHKomR02JT/view?usp=sharing',
				'status' => 'valid',
            ]);
            DB::table('kode_video')->insert([
                'nomor_soal' => 6,
                'kode' => Str::random(10),
				'link' => 'https://drive.google.com/file/d/1yjFE2sRNNuluQUhGyQNmUjhqMN7Eg2fd/view?usp=sharing',
				'status' => 'valid',
            ]);
            DB::table('kode_video')->insert([
                'nomor_soal' => 7,
                'kode' => Str::random(10),
				'link' => 'https://drive.google.com/file/d/1cN4J2Y5h608xXWS7F73HGG5U7kew-2OE/view?usp=sharing',
				'status' => 'valid',
            ]);
            DB::table('kode_video')->insert([
                'nomor_soal' => 10,
                'kode' => Str::random(10),
				'link' => 'https://drive.google.com/file/d/1-h8S8b1aioPTJN3a3BjzD4lR-Cpoa5P1/view?usp=sharing',
				'status' => 'valid',
            ]);
            DB::table('kode_video')->insert([
                'nomor_soal' => 12,
                'kode' => Str::random(10),
				'link' => 'https://drive.google.com/file/d/1ikqqfgDTyGrpxMvHabfH52D-UXn7kRzu/view?usp=sharing',
				'status' => 'valid',
            ]);
            DB::table('kode_video')->insert([
                'nomor_soal' => 13,
                'kode' => Str::random(10),
				'link' => 'https://drive.google.com/file/d/1EdnpJBNzQXY-kFmfu13nKn8QWi45LhXe/view?usp=sharing',
				'status' => 'valid',
            ]);
            DB::table('kode_video')->insert([
                'nomor_soal' => 15,
                'kode' => Str::random(10),
				'link' => 'https://drive.google.com/file/d/1-YkVPYmQxVuAJNRTNh47ACN8GyJcAi3G/view?usp=sharing',
				'status' => 'valid',
            ]);
            DB::table('kode_video')->insert([
                'nomor_soal' => 18,
                'kode' => Str::random(10),
				'link' => 'https://drive.google.com/file/d/1XWvEmBcPC2yBjF-JVfKyltrGYRCEV9A5/view?usp=sharing',
				'status' => 'valid',
            ]);

        }
    }
}
