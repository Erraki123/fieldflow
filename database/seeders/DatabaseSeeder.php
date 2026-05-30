<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Client;
use App\Models\Notification;
use App\Models\Technicien;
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
        // Admin
        User::create([
            'name' => 'Admin Principal',
            'email' => 'admin@fieldservice.ma',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Categories
        $cats = ['Climatisation', 'Électricité', 'Plomberie', 'Informatique', 'Électroménager'];
        foreach ($cats as $cat) {
            Category::create(['nom' => $cat, 'actif' => true]);
        }

        // Technicien test
        $user = User::create([
            'name' => 'Ali Hassani',
            'email' => 'ali@fieldservice.ma',
            'password' => bcrypt('password'),
            'role' => 'technicien',
            'phone' => '0612345678',
        ]);
        $user->categories()->attach([1, 2]);

        Technicien::create([
            'user_id' => $user->id,
            'cin' => 'AB123456',
            'nom' => 'Hassani',
            'prenom' => 'Ali',
            'telephone' => '0612345678',
            'email' => 'ali@fieldservice.ma',
            'ville' => 'Casablanca',
            'pays' => 'Maroc',
        ]);

        // Client test
        Client::create([
            'nom' => 'Alami',
            'prenom' => 'Mohamed',
            'cin' => 'CD789012',
            'telephone' => '0698765432',
            'ville' => 'Casablanca',
            'pays' => 'Maroc',
        ]);
    }
}
