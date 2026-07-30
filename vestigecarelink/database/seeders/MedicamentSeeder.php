<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Medicament;

class MedicamentSeeder extends Seeder
{
    public function run(): void
    {
        $medicaments = [
            [
                'nom' => 'Paracétamol',
                'forme' => 'Comprimé',
                'dosage' => '500mg',
                'description' => 'Antalgique et antipyrétique',
                'prix_unitaire' => 150.00,
                'stock_actuel' => 100,
                'stock_minimum' => 20,
                'disponible' => true
            ],
            [
                'nom' => 'Amoxicilline',
                'forme' => 'Gélule',
                'dosage' => '250mg',
                'description' => 'Antibiotique à large spectre',
                'prix_unitaire' => 300.00,
                'stock_actuel' => 50,
                'stock_minimum' => 15,
                'disponible' => true
            ],
            [
                'nom' => 'Artéméther + Luméfantrine',
                'forme' => 'Comprimé',
                'dosage' => '20mg/120mg',
                'description' => 'Traitement antipaludique',
                'prix_unitaire' => 2500.00,
                'stock_actuel' => 30,
                'stock_minimum' => 10,
                'disponible' => true
            ],
            [
                'nom' => 'Oméprazole',
                'forme' => 'Gélule',
                'dosage' => '20mg',
                'description' => 'Inhibiteur de la pompe à protons',
                'prix_unitaire' => 450.00,
                'stock_actuel' => 40,
                'stock_minimum' => 10,
                'disponible' => true
            ],
            [
                'nom' => 'Amlodipine',
                'forme' => 'Comprimé',
                'dosage' => '5mg',
                'description' => 'Antihypertenseur',
                'prix_unitaire' => 200.00,
                'stock_actuel' => 60,
                'stock_minimum' => 15,
                'disponible' => true
            ],
            [
                'nom' => 'Metformine',
                'forme' => 'Comprimé',
                'dosage' => '500mg',
                'description' => 'Antidiabétique',
                'prix_unitaire' => 180.00,
                'stock_actuel' => 80,
                'stock_minimum' => 20,
                'disponible' => true
            ],
            [
                'nom' => 'Sirop contre la toux',
                'forme' => 'Sirop',
                'dosage' => '100ml',
                'description' => 'Antitussif et expectorant',
                'prix_unitaire' => 800.00,
                'stock_actuel' => 25,
                'stock_minimum' => 8,
                'disponible' => true
            ],
            [
                'nom' => 'Fer + Acide folique',
                'forme' => 'Comprimé',
                'dosage' => '60mg/400μg',
                'description' => 'Supplément pour traiter l\'anémie',
                'prix_unitaire' => 120.00,
                'stock_actuel' => 70,
                'stock_minimum' => 15,
                'disponible' => true
            ]
        ];

        foreach ($medicaments as $medicament) {
            Medicament::create($medicament);
        }
    }
}
