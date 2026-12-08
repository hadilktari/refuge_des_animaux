<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Form\InscriptionType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class InscriptionController extends AbstractController
{
    #[Route('/inscription', name: 'app_register')]
    public function inscription(
        Request $request,
        UserPasswordHasherInterface $hasher,
        EntityManagerInterface $em
    ): Response {
        
        if ($this->getUser()) {
            return $this->redirectToRoute('app_after_login');
        }

        $utilisateur = new Utilisateur();
        $form = $this->createForm(InscriptionType::class, $utilisateur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $motDePasse = $form->get('plainPassword')->getData();
            $utilisateur->setPassword($hasher->hashPassword($utilisateur, $motDePasse));

            $utilisateur->setRoles(['ROLE_USER']);

            $em->persist($utilisateur);
            $em->flush();

            $this->addFlash('success', 'Inscription réussie ! Connectez-vous pour continuer.');
            return $this->redirectToRoute('app_login');
        }

        return $this->render('inscription/index.html.twig', [
            'form' => $form,
        ]);
    }
}