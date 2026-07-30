<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Patient;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        $admin = User::create([
            'name' => 'Administrateur Vestige',
            'email' => 'admin@vestigecarelink.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '+237690000001',
            'date_naissance' => '1980-01-15',
            'sexe' => 'M',
            'adresse' => 'Douala, Cameroun'
        ]);

        // Médecins
        $medecin1 = User::create([
            'name' => 'Dr. Marie Ngono',
            'email' => 'marie.ngono@vestigecarelink.com',
            'password' => Hash::make('password'),
            'role' => 'medecin',
            'phone' => '+237690000002',
            'date_naissance' => '1975-03-20',
            'sexe' => 'F',
            'adresse' => 'Yaoundé, Cameroun'
        ]);

        $medecin2 = User::create([
            'name' => 'Dr. Paul Mbarga',
            'email' => 'paul.mbarga@vestigecarelink.com',
            'password' => Hash::make('password'),
            'role' => 'medecin',
            'phone' => '+237690000003',
            'date_naissance' => '1978-07-10',
            'sexe' => 'M',
            'adresse' => 'Douala, Cameroun'
        ]);

        // Patients
        $patient1 = User::create([
            'name' => 'Jean Dupont',
            'email' => 'jean.dupont@email.com',
            'password' => Hash::make('password'),
            'role' => 'patient',
            'phone' => '+237690000004',
            'date_naissance' => '1990-05-15',
            'sexe' => 'M',
            'adresse' => 'Douala, Akwa'
        ]);

        // Créer le profil patient
        Patient::create([
            'user_id' => $patient1->id,
            'numero_patient' => 'PAT-' . str_pad(1, 6, '0', STR_PAD_LEFT),
            'antecedents_medicaux' => 'Aucun antécédent particulier',
            'allergies' => 'Allergie aux arachides',
            'groupe_sanguin' => 'O+',
            'contact_urgence_nom' => 'Marie Dupont',
            'contact_urgence_phone' => '+237690000005',
            'poids' => 75.5,
            'taille' => 175.0
        ]);

        $patient2 = User::create([
            'name' => 'Sophie Martin',
            'email' => 'sophie.martin@email.com',
            'password' => Hash::make('password'),
            'role' => 'patient',
            'phone' => '+237690000006',
            'date_naissance' => '1985-12-08',
            'sexe' => 'F',
            'adresse' => 'Yaoundé, Melen'
        ]);

        Patient::create([
            'user_id' => $patient2->id,
            'numero_patient' => 'PAT-' . str_pad(2, 6, '0', STR_PAD_LEFT),
            'antecedents_medicaux' => 'Hypertension familiale',
            'allergies' => 'Aucune allergie connue',
            'groupe_sanguin' => 'A+',
            'contact_urgence_nom' => 'Pierre Martin',
            'contact_urgence_phone' => '+237690000007',
            'poids' => 62.0,
            'taille' => 165.0
        ]);

        $patient3 = User::create([
            'name' => 'Amadou Bello',
            'email' => 'amadou.bello@email.com',
            'password' => Hash::make('password'),
            'role' => 'patient',
            'phone' => '+237690000008',
            'date_naissance' => '1992-09-22',
            'sexe' => 'M',
            'adresse' => 'Garoua, Centre'
        ]);

        Patient::create([
            'user_id' => $patient3->id,
            'numero_patient' => 'PAT-' . str_pad(3, 6, '0', STR_PAD_LEFT),
            'antecedents_medicaux' => 'Diabète type 2 diagnostiqué en 2020',
            'allergies' => 'Allergie à la pénicilline',
            'groupe_sanguin' => 'B+',
            'contact_urgence_nom' => 'Fatima Bello',
            'contact_urgence_phone' => '+237690000009',
            'poids' => 82.3,
            'taille' => 180.0
        ]);
    }
}
