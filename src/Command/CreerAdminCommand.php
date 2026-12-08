<?php

namespace App\Command;

use App\Entity\Utilisateur;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(name: 'app:creer-admin', description: 'Crée le compte administrateur')]
class CreerAdminCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserPasswordHasherInterface $hasher,
        private UtilisateurRepository $utilisateurRepository
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $io->title('Création du compte administrateur');

        $email = $io->ask('Email de l\'admin', 'admin@refuge.com');

        if ($this->utilisateurRepository->findOneBy(['email' => $email])) {
            $io->error('Un compte existe déjà avec cet email.');
            return Command::FAILURE;
        }

        $nom = $io->ask('Nom complet', 'Administrateur');
        $motDePasse = $io->askHidden('Mot de passe (il ne s\'affiche pas)');

        if (!$motDePasse || strlen($motDePasse) < 6) {
            $io->error('Le mot de passe doit contenir au moins 6 caractères.');
            return Command::FAILURE;
        }

        $admin = new Utilisateur();
        $admin->setEmail($email);
        $admin->setNomComplet($nom);
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->hasher->hashPassword($admin, $motDePasse));

        $this->em->persist($admin);
        $this->em->flush();

        $io->success("Admin créé : $email");
        return Command::SUCCESS;
    }
}