<?php

namespace App\Controller\Admin;

use App\Repository\AnimalRepository;
use App\Repository\CategorieRepository;
use App\Repository\DemandeAdoptionRepository;
use App\Repository\UtilisateurRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin')]
class DashboardController extends AbstractController
{
    #[Route('', name: 'admin_dashboard')]
    public function index(
        AnimalRepository $animalRepository,
        CategorieRepository $categorieRepository,
        UtilisateurRepository $utilisateurRepository,
        DemandeAdoptionRepository $demandeRepository
    ): Response {
        // Utilisateurs simples 
        $nbUtilisateurs = count(array_filter(
            $utilisateurRepository->findAll(),
            fn($u) => !in_array('ROLE_ADMIN', $u->getRoles())
        ));

        return $this->render('admin/dashboard.html.twig', [
            // Les 4 cartes
            'nbAnimaux'      => $animalRepository->count([]),
            'nbCategories'   => $categorieRepository->count([]),
            'nbUtilisateurs' => $nbUtilisateurs,
            'nbDemandes'     => $demandeRepository->count([]),

            // Le graphique rond
            'nbDisponibles'  => $animalRepository->count(['statut' => 'disponible']),
            'nbAdoptes'      => $animalRepository->count(['statut' => 'adopte']),

            // Les 5 demandes les plus récentes
            'demandesRecentes' => $demandeRepository->findBy([], ['dateDemande' => 'DESC'], 5),
        ]);
    }
}