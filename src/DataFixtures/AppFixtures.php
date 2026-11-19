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
                'Une famille noble lutte pour la planète Arrakis.'
            ],
            ['Persepolis', 'Marjane Satrapi', 2000, null],
            ['Les Misérables', 'Victor Hugo', 1862, null],
            ['Germinal', 'Émile Zola', 1885, null],
            ['Les Années', 'Annie Ernaux', 2008, null],
        ];
        foreach ($donnees as [$titre, $auteur, $annee, $resume]) {
            $livre = new Livre();
            $livre->setTitre($titre);
            $livre->setAuteur($auteur);
            $livre->setAnnee($annee);
            $livre->setResume($resume);
            $manager->persist($livre);
        }
        $manager->flush();
    }
}
