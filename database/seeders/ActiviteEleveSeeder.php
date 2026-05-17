<?php

namespace Database\Seeders;

use App\Models\Eleve;
use App\Models\Activite;
use Illuminate\Database\Seeder;

class ActiviteEleveSeeder extends Seeder
{
    public function run(): void
    {
        $eleves = Eleve::all();
        $activites = Activite::all();

        foreach ($eleves as $eleve) {

            // chaque élève reçoit 2 activités aléatoires
            $eleve->activites()->attach(
                $activites->random(2)->pluck('id')->toArray()
            );
        }
    }
}