<?php

namespace App\Command;

use App\Repository\EventRepository;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:test-event-repository',
    description: 'Teste la méthode findUpcomingEvents() du EventRepository',
)]
class TestEventRepositoryCommand extends Command
{
    public function __construct(
        private EventRepository $eventRepository
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $io->title('Test de findUpcomingEvents()');

        $upcomingEvents = $this->eventRepository->findUpcomingEvents();

        if (empty($upcomingEvents)) {
            $io->warning('Aucun événement à venir trouvé.');
            return Command::SUCCESS;
        }

        $io->success(sprintf('%d événement(s) à venir trouvé(s)', count($upcomingEvents)));

        $rows = [];
        foreach ($upcomingEvents as $event) {
            $rows[] = [
                $event->getId(),
                $event->getTitle(),
                $event->getDate()->format('d/m/Y H:i'),
                $event->getLocation(),
                $event->getCapacity(),
            ];
        }

        $io->table(
            ['ID', 'Titre', 'Date', 'Lieu', 'Capacité'],
            $rows
        );

        $io->note('Les événements sont triés par date croissante');
        $io->note('Seuls les événements dont la date est future sont affichés');

        return Command::SUCCESS;
    }
}

