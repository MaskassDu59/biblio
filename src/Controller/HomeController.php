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
        return $this->render('home/index.html.twig', [
            'horaires' => [
                'Lundi' => '14 h - 18 h',
                'Mardi' => '9 h - 18 h',
                'Mercredi' => '9 h - 18 h',
                'Jeudi' => '',
                'Vendredi' => '9 h - 17 h',
            ],
        ]);
    }

    #[Route('/accueil', name: 'app_accueil')]
    public function accueil(): Response
    {
        return $this->redirectToRoute('app_home');
    }
}
