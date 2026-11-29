<?php

namespace App\Service;

use App\Entity\Party;
use App\Entity\Reservation;
use App\Entity\User;
use App\Repository\ReservationRepository;
use Doctrine\DBAL\LockMode;
use Doctrine\ORM\EntityManagerInterface;

class ResaService
{
    public function __construct(
        private ReservationRepository $resaRepo,
        private EntityManagerInterface $em
    ) {}

    public function reserveParty(User $user, Party $party): Reservation
    {
        return $this->em->wrapInTransaction(function (EntityManagerInterface $em) use ($user, $party): Reservation {
            $em->lock($party, LockMode::PESSIMISTIC_WRITE);

            if (!$party->getAvailability()) {
                throw new \RuntimeException('This party is not accepting reservations.');
            }

            if ($this->resaRepo->findForUserAndParty($user, $party)) {
                throw new \RuntimeException('You have already reserved this party.');
            }

            $places = $party->getPlaces();
            $reservationCount = $this->resaRepo->countForParty($party);

            if ($places === null || $reservationCount >= $places) {
                throw new \RuntimeException('Cannot reserve; this party is full.');
            }

            $reservation = new Reservation();
            $reservation->setUser($user);
            $reservation->setParty($party);
            $reservation->setTimeResa(new \DateTimeImmutable());

            if ($reservationCount + 1 >= $places) {
                $party->setAvailability(false);
            }

            $em->persist($reservation);

            return $reservation;
        });
    }
}
