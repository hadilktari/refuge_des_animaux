<?php

namespace App\Controller;

use App\Entity\Animal;
use App\Entity\DemandeAdoption;
use App\Form\DemandeAdoptionType;
use App\Repository\DemandeAdoptionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')] 
class AdoptionController extends AbstractController
{
    #[Route('/adoption/{id}', name: 'app_adoption', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function demander(
        Animal $animal,
        Request $request,
        EntityManagerInterface $em,
        DemandeAdoptionRepository $demandeRepository
    ): Response {

    if ($animal->getStatut() !== 'disponible') {
            $this->addFlash('warning', $animal->getNom() . ' a déjà été adopté.');
            return $this->redirectToRoute('app_animal_show', ['id' => $animal->getId()]);
        }

        $dejaDemande = $demandeRepository->findOneBy([
            'utilisateur' => $this->getUser(),
            'animal' => $animal,
            'statut' => 'en_attente',
        ]);
        if ($dejaDemande) {
            $this->addFlash('info', 'Vous avez déjà une demande en attente pour ' . $animal->getNom() . '.');
            return $this->redirectToRoute('user_dashboard');
        }

        $demande = new DemandeAdoption();   
        $form = $this->createForm(DemandeAdoptionType::class, $demande);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $demande->setUtilisateur($this->getUser());   
            $demande->setAnimal($animal);                 

            $em->persist($demande);
            $em->flush();

            $this->addFlash('success', 'Votre demande d\'adoption pour ' . $animal->getNom() . ' a été envoyée ! 🐾');
            return $this->redirectToRoute('user_dashboard');
        }

        return $this->render('adoption/demande.html.twig', [
            'form' => $form,
            'animal' => $animal,
        ]);
    }
}