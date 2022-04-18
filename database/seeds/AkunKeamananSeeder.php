<?php

use Illuminate\Database\Seeder;

class AkunKeamananSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('users')->insert([
            'name' => 'Tian',
            'email' => 'tian@cegubaya.com',
            'role' => 'keamanan',
            'password' => Hash::make('tian-keamanan22'),
            'saldo' => 0
        ]);

        DB::table('users')->insert([
            'name' => 'Robbel',
            'email' => 'robbel@cegubaya.com',
            'role' => 'keamanan',
            'password' => Hash::make('robbel-keamanan22'),
            'saldo' => 0
        ]);

        DB::table('users')->insert([
            'name' => 'Wisnu',
            'email' => 'wisnu@cegubaya.com',
            'role' => 'keamanan',
            'password' => Hash::make('wisnu-keamanan22'),
            'saldo' => 0
        ]);

        DB::table('users')->insert([
            'name' => 'Nadia',
            'email' => 'nadia@cegubaya.com',
            'role' => 'keamanan',
            'password' => Hash::make('nadia-keamanan22'),
            'saldo' => 0
        ]);

        DB::table('users')->insert([
            'name' => 'Theo',
            'email' => 'theo@cegubaya.com',
            'role' => 'keamanan',
            'password' => Hash::make('theo-keamanan22'),
            'saldo' => 0
        ]);

        DB::table('users')->insert([
            'name' => 'Michael',
            'email' => 'michael@cegubaya.com',
            'role' => 'keamanan',
            'password' => Hash::make('michael-keamanan22'),
            'saldo' => 0
        ]);

        DB::table('users')->insert([
            'name' => 'Sofia',
            'email' => 'sofia@cegubaya.com',
            'role' => 'keamanan',
            'password' => Hash::make('sofia-keamanan22'),
            'saldo' =>0
        ]);

        DB::table('users')->insert([
            'name' => 'Vito',
            'email' => 'vito@cegubaya.com',
            'role' => 'keamanan',
            'password' => Hash::make('vito-keamanan22'),
            'saldo' => 0
        ]);
    }
}
