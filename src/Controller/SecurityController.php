<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    #[Route('/connexion', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        if ($this->getUser()) {
            return $this->redirectToRoute('app_after_login');
        }

        return $this->render('security/login.html.twig', [
            'last_username' => $authenticationUtils->getLastUsername(),
            'error' => $authenticationUtils->getLastAuthenticationError(),
        ]);
    }

    #[Route('/apres-connexion', name: 'app_after_login')]
    public function afterLogin(): Response
    {
        $this->addFlash('connexion_onglet', '1');

        if ($this->isGranted('ROLE_ADMIN')) {
            return $this->redirectToRoute('admin_dashboard');
        }
        if ($this->isGranted('ROLE_USER')) {
            return $this->redirectToRoute('user_dashboard');
        }
        return $this->redirectToRoute('app_login');
    }

    #[Route('/deconnexion-securite', name: 'app_logout_securite')]
    public function deconnexionSecurite(Security $security): Response
    {
        if ($this->getUser()) {
            $security->logout(false);
        }

        $this->addFlash('info', 'Pour votre sécurité, veuillez vous reconnecter.');
        return $this->redirectToRoute('app_login');
    }

    #[Route('/deconnexion', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('Géré automatiquement par Symfony.');
    }
}