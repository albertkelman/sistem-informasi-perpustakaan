<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $members = [ 
        ['name' => 'Budi Santoso', 'email' => 'budi@mail.com', 'phone' => '081234567890', 'address' => 'Jl. Merdeka No. 1, Karawang'], 
        ['name' => 'Siti Nurhaliza', 'email' => 'siti@mail.com', 'phone' => '081234567891', 'address' => 'Jl. Sudirman No. 2, Karawang'],
        ['name' => 'Ahmad Dahlan', 'email' => 'ahmad@mail.com', 'phone' => '081234567892', 'address' => 'Jl. Thamrin No. 3, Karawang'],
        ['name' => 'Rina Wijaya', 'email' => 'rina@mail.com', 'phone' => '081234567893', 'address' => 'Jl. Gatot Subroto No. 4, Karawang'], 
        ['name' => 'Dedi Kurniawan', 'email' => 'dedi@mail.com', 'phone' => '081234567894', 'address' => 'Jl. Diponegoro No. 5, Karawang'], 
        ];  
        foreach ($members as $member) { Member::create($member); 
        }
    }
}
