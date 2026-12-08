<?php

namespace App\Controller;

use App\Entity\Animal;
use App\Repository\AnimalRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AnimauxController extends AbstractController
{
    #[Route('/animaux', name: 'app_animaux', methods: ['GET'])]
    public function index(Request $request, AnimalRepository $animalRepository): Response
    {
        $motCle = $request->query->get('q');

        return $this->render('animaux/index.html.twig', [
            'animaux' => $animalRepository->rechercher($motCle),
            'motCle' => $motCle,
        ]);
    }

    #[Route('/animaux/{id}', name: 'app_animal_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Animal $animal): Response
    {
        return $this->render('animaux/show.html.twig', [
            'animal' => $animal,
        ]);
    }
}