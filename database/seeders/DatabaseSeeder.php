<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\Admin::updateOrCreate(['email' => 'admin@invenkampus.ac.id'], ['name' => 'Admin Utama', 'password' => \Illuminate\Support\Facades\Hash::make('admin123'), 'access_level' => 'super_admin', 'is_active' => true]);
        foreach ([
            ['BRG-001','Proyektor Multimedia','Elektronik',3,'/foto/barang/brg-001.jpg'],
            ['BRG-002','Laptop Asus','Elektronik',5,'/foto/barang/brg-002.jpg'],
            ['BRG-003','Kamera DSLR Canon','Elektronik',2,'/foto/barang/brg-003.jpg'],
            ['BRG-004','Speaker Portabel','Elektronik',4,'/foto/barang/brg-004.jpg'],
            ['BRG-005','Meja Kantor','Furnitur',10,'/foto/barang/brg-005.jpg'],
        ] as $row) \App\Models\Item::updateOrCreate(['code'=>$row[0]],['name'=>$row[1],'category'=>$row[2],'quantity'=>$row[3],'image'=>$row[4],'status'=>'tersedia','condition'=>'Baik']);
    }
}
