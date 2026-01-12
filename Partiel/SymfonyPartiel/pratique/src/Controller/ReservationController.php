<?php

namespace App\Controller;

use App\Entity\Event;
use App\Entity\Reservation;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/reservation')]
#[IsGranted('ROLE_USER')]
class ReservationController extends AbstractController
{
    #[Route('/', name: 'reservation_list')]
    public function list(EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        $reservations = $entityManager->getRepository(Reservation::class)->findBy(['user' => $user]);

        return $this->render('reservation/list.html.twig', [
            'reservations' => $reservations,
        ]);
    }

    #[Route('/new/{id}', name: 'reservation_new', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function new(Request $request, Event $event, EntityManagerInterface $entityManager): Response
    {
        if (!$this->isCsrfTokenValid('reserve'.$event->getId(), $request->request->get('_token'))) {
            $this->addFlash('error', 'Token CSRF invalide.');
            return $this->redirectToRoute('event_show', ['id' => $event->getId()]);
        }

        // Vérifier si l'événement est complet
        if ($event->isFull()) {
            $this->addFlash('error', 'Désolé, cet événement est complet.');
            return $this->redirectToRoute('event_show', ['id' => $event->getId()]);
        }

        $user = $this->getUser();

        // Vérifier si l'utilisateur a déjà réservé pour cet événement
        $existingReservation = $entityManager->getRepository(Reservation::class)->findOneBy([
            'user' => $user,
            'event' => $event
        ]);

        if ($existingReservation) {
            $this->addFlash('warning', 'Vous avez déjà réservé pour cet événement.');
            return $this->redirectToRoute('event_show', ['id' => $event->getId()]);
        }

        // Créer la réservation
        $reservation = new Reservation();
        $reservation->setUser($user);
        $reservation->setEvent($event);

        $entityManager->persist($reservation);
        $entityManager->flush();

        $this->addFlash('success', 'Votre réservation a été enregistrée avec succès !');

        return $this->redirectToRoute('reservation_list');
    }

    #[Route('/{id}/cancel', name: 'reservation_cancel', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function cancel(Request $request, Reservation $reservation, EntityManagerInterface $entityManager): Response
    {
        // Vérifier que la réservation appartient à l'utilisateur connecté
        if ($reservation->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas annuler cette réservation.');
        }

        if (!$this->isCsrfTokenValid('cancel'.$reservation->getId(), $request->request->get('_token'))) {
            $this->addFlash('error', 'Token CSRF invalide.');
            return $this->redirectToRoute('reservation_list');
        }

        $entityManager->remove($reservation);
        $entityManager->flush();

        $this->addFlash('success', 'Votre réservation a été annulée avec succès.');

        return $this->redirectToRoute('reservation_list');
    }
}

