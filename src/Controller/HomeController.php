<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        $url = $this->generateUrl('app_livre_index');

        return new Response (
            '<html><body><h1>Bibliothèque</h1><p><a href="' . $url . '">Livres</a></p></body></html>'
        );
    }

    #[Route('/accueil', name: 'app_accueil')]
    public function accueil(): Response
    {
        return $this->redirectToRoute('app_home');
    }
}
