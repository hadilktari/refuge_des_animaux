<?php

namespace App\Controller\Admin;

use App\Entity\Categorie;
use App\Form\CategorieType;
use App\Repository\CategorieRepository;
use App\Service\FileUploader;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/categories')]
class CategorieController extends AbstractController
{
  
    #[Route('', name: 'admin_categorie_index', methods: ['GET'])]
    public function index(CategorieRepository $categorieRepository): Response
    {
        return $this->render('admin/categorie/index.html.twig', [
            'categories' => $categorieRepository->findBy([], ['nom' => 'ASC']),
        ]);
    }
    #[Route('/ajouter', name: 'admin_categorie_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em, FileUploader $uploader): Response
    {
        $categorie = new Categorie();
        $form = $this->createForm(CategorieType::class, $categorie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $photo = $form->get('imageFile')->getData();
            if ($photo) {
                $categorie->setImage($uploader->upload($photo, 'categories'));
            }

            $em->persist($categorie);
            $em->flush();

            $this->addFlash('success', 'Catégorie ajoutée avec succès.');
            return $this->redirectToRoute('admin_categorie_index');
        }

        return $this->render('admin/categorie/form.html.twig', [
            'form' => $form,
            'titre' => 'Ajouter une catégorie',
            'categorie' => $categorie,
        ]);
    }


    #[Route('/{id}/modifier', name: 'admin_categorie_edit', methods: ['GET', 'POST'])]
    public function edit(Categorie $categorie, Request $request, EntityManagerInterface $em, FileUploader $uploader): Response
    {
        $form = $this->createForm(CategorieType::class, $categorie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $photo = $form->get('imageFile')->getData();
            if ($photo) {
                $uploader->supprimer($categorie->getImage(), 'categories');
                $categorie->setImage($uploader->upload($photo, 'categories'));
            }

            $em->flush();

            $this->addFlash('success', 'Catégorie modifiée avec succès.');
            return $this->redirectToRoute('admin_categorie_index');
        }

        return $this->render('admin/categorie/form.html.twig', [
            'form' => $form,
            'titre' => 'Modifier la catégorie',
            'categorie' => $categorie,
        ]);
    }

    #[Route('/{id}/supprimer', name: 'admin_categorie_delete', methods: ['POST'])]
    public function delete(Categorie $categorie, Request $request, EntityManagerInterface $em, FileUploader $uploader): Response
    {
        if ($this->isCsrfTokenValid('supprimer' . $categorie->getId(), $request->request->get('_token'))) {

            if (count($categorie->getAnimaux()) > 0) {
                $this->addFlash('danger', 'Impossible : cette catégorie contient encore des animaux.');
            } else {
                $uploader->supprimer($categorie->getImage(), 'categories'); // supprimer aussi la photo
                $em->remove($categorie);
                $em->flush();
                $this->addFlash('success', 'Catégorie supprimée.');
            }
        }

        return $this->redirectToRoute('admin_categorie_index');
    }
}