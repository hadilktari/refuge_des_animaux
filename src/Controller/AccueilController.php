<?php

namespace App\Controller;

use App\Repository\AnimalRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AccueilController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(AnimalRepository $animalRepository): Response
    {
        $animaux = $animalRepository->findBy([], ['id' => 'DESC'], 10);

        return $this->render('accueil/index.html.twig', [
            'animaux' => $animaux,
        ]);
    }
}