<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Livre;
use App\Entity\Auteur;
use App\Entity\Genre;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $auteurs = [];
        $noms = [
            'Frank Herbert',
            'Marjane Satrapi',
            'Victor Hugo',
            'Émile Zola',
            'Annie Ernaux'
        ];
        foreach ($noms as $nom) {
            $auteur = new Auteur();
            $auteur->setNom($nom);
            $manager->persist($auteur);
            $auteurs[$nom] = $auteur;
        }
        $genres = [];
        $noms = [
            'Roman',
            'Science-fiction',
            'Bande dessinée',
            'Autobiographie',
            'Historique'
        ];
        foreach ($noms as $nom) {
            $genre = new Genre();
            $genre->setNom($nom);
            $manager->persist($genre);
            $genres[$nom] = $genre;
        }
        $donnees = [
            ['Dune', 1965, 'Frank Herbert', ['Roman', 'Science-fiction']],
            [
                'Persepolis',
                2000,
                'Marjane Satrapi',
                ['Bande dessinée', 'Autobiographie']
            ],
            ['Les Misérables', 1862, 'Victor Hugo', ['Roman', 'Historique']],
            ['Notre-Dame de Paris', 1831, 'Victor Hugo', ['Roman', 'Historique']],
            ['Germinal', 1885, 'Émile Zola', ['Roman']],
            ['Les Années', 2008, 'Annie Ernaux', ['Autobiographie']],
        ];
        foreach ($donnees as [$titre, $annee, $nomAuteur, $nomsGenres]) {
            $livre = new Livre();
            $livre->setTitre($titre);
            $livre->setAnnee($annee);
            $livre->setAuteur($auteurs[$nomAuteur]);
            foreach ($nomsGenres as $nomGenre) {
                $livre->addGenre($genres[$nomGenre]);
            }
            $manager->persist($livre);
        }
        $manager->flush();
    }
}
