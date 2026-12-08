<?php

namespace App\Controller;

use App\Repository\AnimalRepository;
use App\Repository\DemandeAdoptionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/mon-espace')]
class EspaceController extends AbstractController
{
    #[Route('', name: 'user_dashboard')]
    public function dashboard(AnimalRepository $animalRepository, DemandeAdoptionRepository $demandeRepository): Response
    {
        $utilisateur = $this->getUser();

        return $this->render('espace/dashboard.html.twig', [
            'nbDisponibles' => $animalRepository->count(['statut' => 'disponible']),
            'nbDemandes'    => $demandeRepository->count(['utilisateur' => $utilisateur]),
            'nbAcceptees'   => $demandeRepository->count(['utilisateur' => $utilisateur, 'statut' => 'acceptee']),
            'nbRefusees'    => $demandeRepository->count(['utilisateur' => $utilisateur, 'statut' => 'refusee']),
            'demandes'      => $demandeRepository->findBy(['utilisateur' => $utilisateur], ['dateDemande' => 'DESC'], 5),
        ]);
    }

    #[Route('/demandes', name: 'user_demandes')]
    public function demandes(DemandeAdoptionRepository $demandeRepository, EntityManagerInterface $em): Response
    {
        $demandes = $demandeRepository->findBy(['utilisateur' => $this->getUser()], ['dateDemande' => 'DESC']);

        $nouvelles = [];
        foreach ($demandes as $demande) {
            if ($demande->isVue() === false) {
                $nouvelles[] = $demande->getId();
                $demande->setVue(true);   
            }
        }
        $em->flush();

        return $this->render('espace/demandes.html.twig', [
            'demandes' => $demandes,
            'nouvelles' => $nouvelles,
        ]);
    }

    #[Route('/profil', name: 'user_profil')]
    public function profil(): Response
    {
        return $this->render('espace/profil.html.twig');
    }
}