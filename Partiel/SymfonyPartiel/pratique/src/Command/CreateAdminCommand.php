<?php

namespace App\Command;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:create-admin',
    description: 'Crée un utilisateur administrateur',
)]
class CreateAdminCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private UserPasswordHasherInterface $passwordHasher
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        // Vérifier si un admin existe déjà
        $existingAdmin = $this->entityManager->getRepository(User::class)
            ->createQueryBuilder('u')
            ->where('u.roles LIKE :role')
            ->setParameter('role', '%ROLE_ADMIN%')
            ->getQuery()
            ->getOneOrNullResult();

        if ($existingAdmin) {
            $io->warning('Un administrateur existe déjà : ' . $existingAdmin->getEmail());
            
            if (!$io->confirm('Voulez-vous créer un autre administrateur ?', false)) {
                return Command::SUCCESS;
            }
        }

        // Demander les informations
        $name = $io->ask('Nom de l\'administrateur', 'Admin');
        $email = $io->ask('Email de l\'administrateur', 'admin@example.com');
        $password = $io->askHidden('Mot de passe');

        // Créer l'utilisateur admin
        $admin = new User();
        $admin->setName($name);
        $admin->setEmail($email);
        $admin->setRoles(['ROLE_ADMIN']);
        
        $hashedPassword = $this->passwordHasher->hashPassword($admin, $password);
        $admin->setPassword($hashedPassword);

        $this->entityManager->persist($admin);
        $this->entityManager->flush();

        $io->success('Administrateur créé avec succès !');
        $io->table(
            ['Nom', 'Email', 'Rôle'],
            [[$admin->getName(), $admin->getEmail(), 'ROLE_ADMIN']]
        );

        return Command::SUCCESS;
    }
}

