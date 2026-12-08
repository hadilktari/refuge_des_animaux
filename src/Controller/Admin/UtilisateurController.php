<?php

namespace App\Controller\Admin;

use App\Entity\Utilisateur;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/utilisateurs')]
class UtilisateurController extends AbstractController
{
    #[Route('', name: 'admin_utilisateur_index', methods: ['GET'])]
    public function index(UtilisateurRepository $utilisateurRepository): Response
    {
        return $this->render('admin/utilisateur/index.html.twig', [
            'utilisateurs' => $utilisateurRepository->findBy([], ['id' => 'DESC']),
        ]);
    }

    #[Route('/{id}/supprimer', name: 'admin_utilisateur_delete', methods: ['POST'])]
    public function delete(Utilisateur $utilisateur, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('supprimer' . $utilisateur->getId(), $request->request->get('_token'))) {

            if (in_array('ROLE_ADMIN', $utilisateur->getRoles())) {
                $this->addFlash('danger', 'Impossible de supprimer un administrateur.');
            } else {
                $em->remove($utilisateur);   
                $em->flush();
                $this->addFlash('success', 'Utilisateur supprimé.');
            }
        }

        return $this->redirectToRoute('admin_utilisateur_index');
    }
}