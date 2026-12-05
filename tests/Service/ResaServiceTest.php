<?php

namespace App\Tests\Service;

use App\Entity\Game;
use App\Entity\Party;
use App\Entity\Reservation;
use App\Entity\User;
use App\Service\ResaService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class ResaServiceTest extends KernelTestCase
{
    private EntityManagerInterface $em;
    private ResaService $resaService;

    protected function setUp(): void
    {
        parent::setUp();

        self::bootKernel();

        $container = static::getContainer();

        $this->em = $container->get(EntityManagerInterface::class);
        $this->resaService = $container->get(ResaService::class);

        $this->em->getConnection()->beginTransaction();
    }

    protected function tearDown(): void
    {
        if ($this->em->getConnection()->isTransactionActive()) {
            $this->em->getConnection()->rollBack();
        }

        parent::tearDown();
    }

    public function createResaData(): array
    {
        $user = new User();
        $user->setLastName('LastName')
            ->setFirstName('FirstName')
            ->setEmail('user' . uniqid() . '@mail.com')
            ->setPassword('Rand0mP@ssw0d')
            ->setRole(['ROLE_USER'])
            ->setIsConfirmed(true);

        $game = new Game();
        $game->setNameGame('Test Game')
            ->setDescription('Only don\'t tell me you\'re innocent. Because it insults my intelligence and makes me very angry. – Michael Corleone')
            ->setDuration('9 hours')
            ->setAgeMin(13)
            ->setAgeMax(null);

        $party = new Party();
        $party->setNameParty('Test Party')
            ->setDescription('Godfather ipsum dolor sit amet. Very well. You want to do business with me. I will do business with you. I\'m gonna make him an offer he can\'t refuse. ')
            ->setGame($game)
            ->setDate(new \DateTimeImmutable('2026-12-05 15:25:00'))
            ->setPlaces(15)
            ->setAvailability(true);

        $this->em->persist($user);
        $this->em->persist($game);
        $this->em->persist($party);
        $this->em->flush();
        
        return [$user, $game, $party];
    }

    public function testLoanCopy() : void
    {
        [$user, $game, $party] = $this->createResaData();

        $resa = $this->resaService->reserveParty(
            $user,
            $party
        );

        self::assertInstanceOf(Reservation::class, $resa);
        self::assertSame(
            $user,
            $resa->getUser()
        );
        self::assertSame(
            $party,
            $resa->getParty()
        );
        
        $idUser = $user->getId();
        $idResa = $resa->getId();
        $idParty = $party->getId();

        $this->em->clear();

        $resaInDB = $this->em
            ->getRepository(Reservation::class)
            ->find($idResa);

        self::assertNotNull($resaInDB);
        self::assertSame(
            $idUser,
            $resaInDB->getUser()->getId()
        );

        $partyInDB = $this->em
            ->getRepository(Party::class)
            ->find($idParty);

        self::assertNotNull($partyInDB);
    }

    public function failResaTest(): void
    {
        [$user, $game, $party] = $this->createResaData();

        $party->setAvailability(false);
        $this->em->flush();

        $nbResaBefore = $this->em
            ->getRepository(Reservation::class)
            ->count([]);

        try {
            $this->resaService->reserveParty(
                $user,
                $party
            );
            self::fail('Exception : RunTime Exception expected.');
        } catch (\Exception $e) {
            self::assertSame(
                'This party is not accepting reservations.',
                $e->getMessage()
            );
        }

        $nbResaAfter = $this->em
            ->getRepository(Reservation::class)
            ->count([]);

        self::assertSame(
            $nbResaBefore,
            $nbResaAfter
        );
    }
    
}
