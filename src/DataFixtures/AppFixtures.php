<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Livre;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $donnees = [
            [
                'Dune',
                'Frank Herbert',
                1965,
                'Une famille noble lutte pour la planète Arrakis.',
                true
            ],
            ['Persepolis', 'Marjane Satrapi', 2000, null, true],
            ['Les Misérables', 'Victor Hugo', 1862, null, true],
            ['Germinal', 'Émile Zola', 1885, null, true],
            ['Les Années', 'Annie Ernaux', 2008, null, true],
        ];
        foreach ($donnees as [$titre, $auteur, $annee, $resume, $disponible]) {
            $livre = new Livre();
            $livre->setTitre($titre);
            $livre->setAuteur($auteur);
            $livre->setAnnee($annee);
            $livre->setResume($resume);
            $livre->setDisponible($disponible);
            $manager->persist($livre);
        }
        $manager->flush();
    }
}
