<?php

namespace App\Controller;

use App\Entity\Activite;
use App\Repository\SeanceRepository;
use App\Entity\Reservation;
use App\Entity\Seance;
use App\Repository\ActiviteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class CatalogueController extends AbstractController
{
    #[Route('/activites', name: 'app_activites')]
    public function index(ActiviteRepository $activiteRepository): Response
    {
        return $this->render('catalogue/index.html.twig', [
            'activites' => $activiteRepository->findAll(),
        ]);
    }
    #[Route('/activites/{id}', name: 'app_activite_show', requirements: ['id' => '\d+'])]
    public function show(Activite $activite): Response
    {
        return $this->render('catalogue/show.html.twig', [
            'activite' => $activite,
        ]);
    }
    #[Route('/seances', name: 'app_seances')]
    public function seances(SeanceRepository $seanceRepository): Response
    {
        return $this->render('catalogue/seances.html.twig', [
            // toutes les séances, de la plus proche à la plus lointaine
            'seances' => $seanceRepository->findBy([], ['date_debut' => 'ASC']),
            'aujourdhui' => new \DateTime('today'),
        ]);
    }
    #[Route('/seances/{id}/reserver', name: 'app_reserver', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function reserver(Seance $seance, Request $request, EntityManagerInterface $em): Response
    {
    // 1. Le jeton CSRF prouve que la demande vient bien de notre page
        if (!$this->isCsrfTokenValid('reserver'.$seance->getId(), $request->request->get('_token'))) {
            $this->addFlash('error', 'Le formulaire a expiré, réessayez.');
            return $this->redirectToRoute('app_activite_show', ['id' => $seance->getComporter()->getId()]);
        }

        $utilisateur = $this->getUser();

    // 2. Compter les inscrits et vérifier que l'utilisateur n'est pas déjà inscrit
        $inscrits = 0;
        $dejaInscrit = false;
        foreach ($seance->getReservations() as $r) {
            if ($r->getStatut() === 'confirmee') {
                $inscrits++;
                if ($r->getPreparer() === $utilisateur) {
                    $dejaInscrit = true;
                }
            }
        }

    // 3. Les règles métier
        if ($dejaInscrit) {
            $this->addFlash('error', 'Vous êtes déjà inscrit à cette séance.');
        } elseif ($inscrits >= $seance->getCapacite()) {
            $this->addFlash('error', 'Désolé, cette séance est complète.');
        } else {
        // 4. Créer et enregistrer la réservation
            $reservation = new Reservation();
            $reservation->setPreparer($utilisateur);
            $reservation->setPrevoir($seance);
            $reservation->setStatut('confirmee');
            $reservation->setRappelEnvoye(false);
            $reservation->setDateReservation(new \DateTime());

            $em->persist($reservation);
            $em->flush();

            $this->addFlash('success', 'Réservation confirmée !');
        }

        return $this->redirectToRoute('app_activite_show', ['id' => $seance->getComporter()->getId()]);
    }
}
