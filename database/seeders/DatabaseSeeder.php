<?php

namespace Database\Seeders;

use App\Models\Jumbotron;
use Illuminate\Database\Seeder;
use App\Models\About;
use App\Models\User;
use App\Models\Setting;
use App\Models\Kabinet;
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@gmail.com',
            'password' => bcrypt('akunadmin'),
            'role' => 'super admin'
        ]);
        Setting::insert([
            [
                'key' => 'instagram',
                'value' => 'https://www.instagram.com/hmif.itera/'
            ],
            [
                'key' => 'email',
                'value' => 'hmif.dinamis@gmail.com'
            ],
            [
                'key' => 'youtube',
                'value' => 'https://www.youtube.com/channel/UC4R7nYvx11DM1uqInxzXTWw'
            ],
            [
                'key' => 'permikomnas',
                'value' => 'https://permikomnas.or.id/'
            ],
            [
                'key' => 'prodi',
                'value' => 'http://if.itera.ac.id/'
            ],
            [
                'key' => 'itera',
                'value' => 'https://www.itera.ac.id/'
            ]
        ]);
        Jumbotron::create([
            'title' => 'Dummy Jumbotron',
            'image' => 'dummy_jumbotron.jpg'
        ]);
        About::insert([
            [
                'key' => 'sejarah',
                'value' => 'HMIF merupakan himpunan mahasiswa yang berdiri pada tahun 2019. berdirinya HMIF didahuluin dengan HMEI (himpunan Mahasiswa Elektro dan Informatika) yang berdiri sebagai organisasi mahasiswa yang beranggotakan mahasiswa informatika dan elektro'
            ],
            [
                'key' => 'deskripsi',
                'value' => 'HMIF ITERA (Himpunan Mahasiswa Informatika Institut Teknologi Sumatera) merupakan organisasi mahasiswa yang beranggotakan mahasiswa informatika institut teknologi sumatera yang bergerak berdasarkan tridharma pendidikan '
            ],
            [
                'key' => 'gambar_1',
                'value' => 'dummy.png'
            ],
            [
                'key' => 'gambar_2',
                'value' => 'dummy.png'
            ],
        ]);
        Kabinet::insert([
            [
                'key' => 'kabinet',
                'value' => 'Kabinet Dinamis'
            ],
            [
                'key' => 'deskripsi_kabinet',
                'value' => 'Lorem ipsum dolor, sit amet consectetur adipisicing elit. Laudantium consectetur omnis reprehenderit asperiores labore numquam sit officia non excepturi? Odio, atque animi reiciendis ab similique quibusdam eum veritatis molestiae aliquam.'
            ],
            [
                'key' => 'visi',
                'value' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc quis ipsum non quam vestibulum convallis a in dolor. Integer congue quis ex vel dignissim. Quisque sed mattis metus, nec suscipit orci. Quisque sollicitudin erat nec tincidunt vestibulum proin.'
            ],
            [
                'key' => 'struktur',
                'value' => 'struktur_dummy.png'
            ],
            [
                'key' => 'logo',
                'value' => 'logo_dummy.png'
            ],
            [
                'key' => 'misi_0',
                'value' => 'Lorem ipsum dolor sit amet, consectetur adipiscing.'
            ],
        ]);
    }
}
