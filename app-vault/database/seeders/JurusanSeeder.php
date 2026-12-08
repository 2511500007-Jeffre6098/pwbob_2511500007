<?php
//seeder adalah data dummy atau initial data
namespace Database\Seeders;

use App\Models\Jurusan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JurusanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Jurusan::create(['nama_jurusan'=>'Teknik Informatika']);
        Jurusan::create(['nama_jurusan'=>'Sistem Informasi']);
        Jurusan::create(['nama_jurusan'=>'Bisnis Digital']);

    }
}
