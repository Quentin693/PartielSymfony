<?php

namespace App\Command;

use App\Entity\Event;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:load-test-data',
    description: 'Charge des données de test',
)]
class LoadTestDataCommand extends Command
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

        // Créer un utilisateur normal
        $user = new User();
        $user->setName('Utilisateur Test');
        $user->setEmail('user@example.com');
        $user->setPassword($this->passwordHasher->hashPassword($user, 'user123'));
        $this->entityManager->persist($user);

        // Créer des événements de test
        $events = [
            [
                'title' => 'Conférence Tech 2026',
                'description' => 'Une conférence sur les dernières technologies web et mobile. Venez découvrir les tendances et rencontrer des experts du domaine.',
                'date' => new \DateTime('+7 days 14:00'),
                'location' => 'Paris Convention Center',
                'capacity' => 100
            ],
            [
                'title' => 'Atelier Symfony',
                'description' => 'Atelier pratique pour apprendre à développer des applications web avec Symfony 8. Tous niveaux bienvenus.',
                'date' => new \DateTime('+14 days 10:00'),
                'location' => 'Campus Numérique, Lyon',
                'capacity' => 30
            ],
            [
                'title' => 'Soirée Networking',
                'description' => 'Une soirée pour échanger avec des professionnels du web, partager des expériences et créer des opportunités.',
                'date' => new \DateTime('+21 days 19:00'),
                'location' => 'Le Rooftop, Marseille',
                'capacity' => 50
            ],
            [
                'title' => 'Hackathon IA',
                'description' => 'Un hackathon de 48h pour développer des solutions innovantes avec l\'intelligence artificielle. Prix à gagner !',
                'date' => new \DateTime('+30 days 09:00'),
                'location' => 'Station F, Paris',
                'capacity' => 80
            ],
            [
                'title' => 'Webinar Cybersécurité',
                'description' => 'Webinar en ligne sur les meilleures pratiques en matière de cybersécurité pour les développeurs.',
                'date' => new \DateTime('+5 days 15:00'),
                'location' => 'En ligne (Zoom)',
                'capacity' => 200
            ]
        ];

        foreach ($events as $eventData) {
            $event = new Event();
            $event->setTitle($eventData['title']);
            $event->setDescription($eventData['description']);
            $event->setDate($eventData['date']);
            $event->setLocation($eventData['location']);
            $event->setCapacity($eventData['capacity']);
            $this->entityManager->persist($event);
        }

        $this->entityManager->flush();

        $io->success('Données de test chargées avec succès !');
        $io->note('Utilisateur test créé : user@example.com / user123');
        $io->note(count($events) . ' événements créés');

        return Command::SUCCESS;
    }
}

