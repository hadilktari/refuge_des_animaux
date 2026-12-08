<?php

namespace App\Controller\Admin;

use App\Entity\DemandeAdoption;
use App\Repository\DemandeAdoptionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/demandes')]
class DemandeController extends AbstractController
{

    #[Route('', name: 'admin_demande_index', methods: ['GET'])]
    public function index(Request $request, DemandeAdoptionRepository $demandeRepository): Response
    {
        $filtre = $request->query->get('statut');
        $criteres = $filtre ? ['statut' => $filtre] : [];

        return $this->render('admin/demande/index.html.twig', [
            'demandes' => $demandeRepository->findBy($criteres, ['dateDemande' => 'DESC']),
            'filtre' => $filtre,
        ]);
    }


    #[Route('/{id}/accepter', name: 'admin_demande_accepter', methods: ['POST'])]
    public function accepter(DemandeAdoption $demande, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('accepter' . $demande->getId(), $request->request->get('_token'))) {

            $demande->setStatut('acceptee');
            $demande->setVue(false);

            $animal = $demande->getAnimal();
            $animal->setStatut('adopte');

            foreach ($animal->getDemandes() as $autre) {
                if ($autre !== $demande && $autre->getStatut() === 'en_attente') {
                    $autre->setStatut('refusee');
                    $autre->setVue(false);
                }
            }

            $em->flush();

            $this->addFlash('success', 'Demande acceptée : ' . $animal->getNom() . ' est maintenant adopté par ' . $demande->getUtilisateur()->getNomComplet() . ' 🎉');
        }

        return $this->redirectToRoute('admin_demande_index');
    }

    #[Route('/{id}/refuser', name: 'admin_demande_refuser', methods: ['POST'])]
    public function refuser(DemandeAdoption $demande, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('refuser' . $demande->getId(), $request->request->get('_token'))) {
            $demande->setStatut('refusee');
            $demande->setVue(false);   // 🔔 notification
            $em->flush();

            $this->addFlash('warning', 'Demande refusée.');
        }

        return $this->redirectToRoute('admin_demande_index');
    }
}