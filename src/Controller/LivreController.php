<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/livres', name: 'app_livre')]
final class LivreController extends AbstractController
{
    private const LIVRES = [
        1 => [
            'titre' => 'Dune',
            'annee' => 1965,
            'auteur' => 'Frank Herbert'
        ],
        2 => [
            'titre' => 'Persepolis',
            'annee' => 2000,
            'auteur' => 'Marjane Satrapi'
        ],
        3 => [
            'titre' => 'Les Misérables',
            'annee' => 1862,
            'auteur' => 'Victor Hugo'
        ],
    ];

    #[Route('', name: '_index', methods: ['GET'])]
    public function index(): Response
    {
        $html = '';
        foreach (self::LIVRES as $id => $livre) {
            $html = $html . "<li><a href='" . $this->generateUrl('app_livre_show', ['id' => $id]) . "'>" . htmlspecialchars($livre['titre']) . "</a></li>";
        }
        return new Response(
            "<html><body><h1>Livres</h1><ul>$html</ul></body></html>"
        );
    }

    #[Route('/{id}', name: '_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(int $id): Response
    {
        if (!isset(self::LIVRES[$id])) {
            throw $this->createNotFoundException('Livre introuvable');
        }

        $titre = htmlspecialchars(self::LIVRES[$id]['titre']);
        $auteur = htmlspecialchars(self::LIVRES[$id]['auteur']);
        $annee = htmlspecialchars(self::LIVRES[$id]['annee']);
        return new Response("<html><body><h1>" . htmlspecialchars($titre) . "</h1><p>De " . htmlspecialchars($auteur) . "</p><p>En $annee</p></body></html>");
    }

    #[Route('/api', name: '_api', methods: ['GET'])]
    public function api(): Response
    {
        return $this->json(array_values(self::LIVRES));
    }

    #[Route('/{annee}', name: '_annee', requirements: ['annee' => '\d{4}'], methods: ['GET'])]
    public function annee(int $annee): Response
    {
        $livres = array_filter(self::LIVRES, fn($livre) => $livre['annee'] === $annee);
        if (empty($livres)) {
            throw $this->createNotFoundException('Aucun livre trouvé pour ' . $annee);
        }
        $html = '';
        foreach ($livres as $id => $livre) {
            $html = $html . "<li><a href='" . $this->generateUrl('app_livre_show', ['id' => $id]) . "'>" . htmlspecialchars($livre['titre']) . "</a></li>";
        }
        return new Response(
            "<html><body><h1>Livres de l'année " . htmlspecialchars($annee) . "</h1><ul>$html</ul></body></html>"
        );
    }
}
