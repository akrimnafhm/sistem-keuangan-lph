<?php

    namespace Database\Seeders;

    use App\Models\User;
    use Illuminate\Database\Console\Seeds\WithoutModelEvents;
    use Illuminate\Database\Seeder;
    use Illuminate\Support\Facades\Hash;

    class UserSeeder extends Seeder
    {
        /**
         * Run the database seeds.
         */
        public function run(): void
        {
            // Buat user Admin
            User::create([
                'name' => 'Admin LPH',
                'username' => 'admin',
                'password' => Hash::make('password'),
                'level' => 'admin',
            ]);

            User::create([
                 'name' => 'Akrimna Fahma',
                 'username' => '22106050085',
                 'password' => Hash::make('password'),
                 'level' => 'user',
            ]);
        }
    }
    
