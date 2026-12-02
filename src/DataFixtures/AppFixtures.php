<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Livre;
use App\Entity\Auteur;
use App\Entity\Genre;
use App\Entity\User;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $hasher,
    ) {}

    public function load(ObjectManager $manager): void
    {
        $comptes = [
            ['admin@biblio.fr', ['ROLE_ADMIN']],
            ['biblio@biblio.fr', ['ROLE_BIBLIOTHECAIRE']],
            ['lecteur@biblio.fr', []],
        ];
        
        foreach ($comptes as [$email, $roles]) {
            $user = new User();
            $user->setEmail($email);
            $user->setRoles($roles);
            $user->setPassword($this->hasher->hashPassword($user, 'motdepasse'));
            $manager->persist($user);
        }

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
            ['Persepolis', 2000, 'Marjane Satrapi', ['Bande dessinée', 'Autobiographie']],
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
