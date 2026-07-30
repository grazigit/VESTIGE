<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pathologie;

class PathologieSeeder extends Seeder
{
    public function run(): void
    {
        $pathologies = [
            [
                'nom' => 'Hypertension artérielle',
                'description' => 'Pression artérielle élevée de façon chronique',
                'categorie' => 'Cardiovasculaire',
                'symptomes' => ['maux de tête', 'vertiges', 'fatigue', 'vision floue']
            ],
            [
                'nom' => 'Diabète type 2',
                'description' => 'Trouble de la régulation du glucose sanguin',
                'categorie' => 'Endocrinien',
                'symptomes' => ['soif excessive', 'urination fréquente', 'fatigue', 'vision floue']
            ],
            [
                'nom' => 'Paludisme',
                'description' => 'Infection parasitaire transmise par les moustiques',
                'categorie' => 'Infectieuse',
                'symptomes' => ['fièvre', 'frissons', 'maux de tête', 'nausées', 'vomissements']
            ],
            [
                'nom' => 'Gastrite',
                'description' => 'Inflammation de la muqueuse gastrique',
                'categorie' => 'Digestive',
                'symptomes' => ['douleurs abdominales', 'nausées', 'brûlures d\'estomac', 'ballonnements']
            ],
            [
                'nom' => 'Infection respiratoire',
                'description' => 'Infection des voies respiratoires supérieures ou inférieures',
                'categorie' => 'Respiratoire',
                'symptomes' => ['toux', 'fièvre', 'mal de gorge', 'congestion nasale', 'fatigue']
            ],
            [
                'nom' => 'Anémie',
                'description' => 'Diminution du nombre de globules rouges ou d\'hémoglobine',
                'categorie' => 'Hématologique',
                'symptomes' => ['fatigue', 'pâleur', 'essoufflement', 'vertiges', 'faiblesse']
            ]
        ];

        foreach ($pathologies as $pathologie) {
            Pathologie::create($pathologie);
        }
    }
}
