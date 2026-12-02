<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use App\Entity\Livre;
use App\Entity\Genre;
use App\Repository\LivreRepository;
use App\Form\LivreType;
use Doctrine\ORM\EntityManagerInterface;

#[Route('/livres', name: 'app_livre')]
final class LivreController extends AbstractController
{
    #[Route('', name: '_index', methods: ['GET'])]
    public function index(LivreRepository $repo, Request $request): Response
    {
        $q = trim((string) $request->query->get('q', ''));
        return $this->render('livre/index.html.twig', [
            'livres' => $repo->rechercher($q),
            'q' => $q,
        ]);
    }

    #[Route('/recents', name: '_recents', methods: ['GET'])]
    public function recents(LivreRepository $repo): Response
    {
        $recents = $repo->findRecents(2000);

        return $this->render('livre/recents.html.twig', [
            'livres' => $recents,
        ]);
    }

    #[Route('/{id}', name: '_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Livre $livre): Response
    {
        return $this->render('livre/show.html.twig', [
            'livre' => $livre,
        ]);
    }

    #[Route('/api', name: '_api', methods: ['GET'])]
    public function api(LivreRepository $repo): JsonResponse
    {
        $donnees = array_map(fn(Livre $livre) => [
            'id' => $livre->getId(),
            'titre' => $livre->getTitre(),
            'auteur' => $livre->getAuteur()->getNom(),
            'annee' => $livre->getAnnee(),
            'genres' => $livre->getGenres()->map(fn(Genre $g) => $g->getNom())->getValues()
        ], $repo->findAll());

        return $this->json($donnees);
    }

    #[Route('/{annee}', name: '_annee', requirements: ['annee' => '\d{4}'], methods: ['GET'])]
    public function annee(LivreRepository $repo, int $annee): Response
    {
        $livres = array_filter($repo->findAll(), fn(Livre $livre) => $livre->getAnnee() === $annee);
        if (empty($livres)) {
            throw $this->createNotFoundException('Aucun livre trouvé pour ' . $annee);
        }
        $html = '';
        foreach ($livres as $id => $livre) {
            $html = $html . "<li><a href='" . $this->generateUrl('app_livre_show', ['id' => $id]) . "'>" . htmlspecialchars($livre->getTitre()) . "</a></li>";
        }
        return new Response(
            "<html><body><h1>Livres de l'année " . htmlspecialchars($annee) . "</h1><ul>$html</ul></body></html>"
        );
    }

    #[Route('/genre/{id}', name: '_genre', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function genre(Genre $genre): Response
    {
        return $this->render('livre/genre.html.twig', [
            'genre' => $genre,
        ]);
    }

    #[Route('/{id}/supprimer', name: '_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_BIBLIOTHECAIRE')]
    public function delete(EntityManagerInterface $em, Livre $livre, Request $request): Response
    {
        $jeton = $request->getPayload()->getString('_token');
        if ($this->isCsrfTokenValid('delete' . $livre->getId(), $jeton)) {
            $em->remove($livre);
            $em->flush();
            $this->addFlash('success', 'Le livre a été supprimé.');
        } else {
            $this->addFlash('danger', 'Jeton invalide : le livre n\'a pas été supprimé.');
        }

        return $this->redirectToRoute('app_livre_index');
    }

    #[Route('/nouveau', name: '_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_BIBLIOTHECAIRE')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $livre = new Livre();
        $form = $this->createForm(LivreType::class, $livre);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($livre);
            $em->flush();
            $this->addFlash('success', 'Le livre a été ajouté.');
            return $this->redirectToRoute('app_livre_show', ['id' => $livre->getId()]);
        }
        return $this->render('livre/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}/modifier', name: '_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_BIBLIOTHECAIRE')]
    public function edit(Request $request, EntityManagerInterface $em, Livre $livre): Response
    {
        $form = $this->createForm(LivreType::class, $livre);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Le livre a été modifié.');
            return $this->redirectToRoute('app_livre_show', ['id' => $livre->getId()]);
        }
        return $this->render('livre/edit.html.twig', [
            'form' => $form,
            'livre' => $livre,
        ]);
    }
}
