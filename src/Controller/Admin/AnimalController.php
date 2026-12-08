<?php

namespace App\Controller\Admin;

use App\Entity\Animal;
use App\Form\AnimalType;
use App\Repository\AnimalRepository;
use App\Service\FileUploader;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/animaux')]
class AnimalController extends AbstractController
{

    #[Route('', name: 'admin_animal_index', methods: ['GET'])]
    public function index(Request $request, AnimalRepository $animalRepository): Response
    {
        $motCle = $request->query->get('q');

        return $this->render('admin/animal/index.html.twig', [
            'animaux' => $animalRepository->rechercher($motCle),
            'motCle' => $motCle,
        ]);
    }

    #[Route('/ajouter', name: 'admin_animal_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em, FileUploader $uploader): Response
    {
        $animal = new Animal();
        $form = $this->createForm(AnimalType::class, $animal);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

        $photo = $form->get('imageFile')->getData();
            if ($photo) {
                $animal->setImage($uploader->upload($photo, 'animaux'));
            }

            $em->persist($animal);
            $em->flush();

            $this->addFlash('success', 'Animal ajouté avec succès.');
            return $this->redirectToRoute('admin_animal_index');
        }

        return $this->render('admin/animal/form.html.twig', [
            'form' => $form,
            'titre' => 'Ajouter un animal',
            'animal' => $animal,
        ]);
    }

    #[Route('/{id}/modifier', name: 'admin_animal_edit', methods: ['GET', 'POST'])]
    public function edit(Animal $animal, Request $request, EntityManagerInterface $em, FileUploader $uploader): Response
    {
        $form = $this->createForm(AnimalType::class, $animal);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $photo = $form->get('imageFile')->getData();
            if ($photo) {
                $uploader->supprimer($animal->getImage(), 'animaux');
                $animal->setImage($uploader->upload($photo, 'animaux'));
            }

            $em->flush();

            $this->addFlash('success', 'Animal modifié avec succès.');
            return $this->redirectToRoute('admin_animal_index');
        }

        return $this->render('admin/animal/form.html.twig', [
            'form' => $form,
            'titre' => "Modifier l'animal",
            'animal' => $animal,
        ]);
    }

    #[Route('/{id}/supprimer', name: 'admin_animal_delete', methods: ['POST'])]
    public function delete(Animal $animal, Request $request, EntityManagerInterface $em, FileUploader $uploader): Response
    {
        if ($this->isCsrfTokenValid('supprimer' . $animal->getId(), $request->request->get('_token'))) {
            $uploader->supprimer($animal->getImage(), 'animaux');   // supprimer la photo du disque
            $em->remove($animal);                                   // ses demandes sont supprimées automatiquement (CASCADE)
            $em->flush();

            $this->addFlash('success', 'Animal supprimé.');
        }

        return $this->redirectToRoute('admin_animal_index');
    }
}