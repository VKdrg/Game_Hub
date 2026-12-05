<?php

namespace App\Tests;

use App\Entity\Game;
use App\Entity\Party;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use phpDocumentor\Reflection\Types\This;
use PHPUnit\Logging\OpenTestReporting\Status;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Validator\Constraints\EnableAutoMapping;

class GameCrudControllerTest extends WebTestCase
{
    public function testSomething(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Welcome to GameHub !');
    }

    // create an admin
    private function createAdmin(EntityManagerInterface $em): User
    {
        $admin = new User();
        $admin->setLastName('Doe')
            ->setFirstName('Jane')
            ->setEmail('admin' . uniqid() . '@mail.com')
            ->setPassword('12ch@racterPassw0rd')
            ->setRole(['ROLE_ADMIN'])
            ->setIsConfirmed(true);

        $em->persist($admin);
        $em->flush();

        return $admin;
    }

    // create a user
    private function createUser(EntityManagerInterface $em) : User
    {
        $user = new User;
        $user->setLastName('Doe')
            ->setFirstName('John')
            ->setEmail('user' . uniqid() . '@mail.com')
            ->setPassword('Rand0mUs3rP4ssw0rd')
            ->setRole(['ROLE_USER'])
            ->setIsConfirmed(true);

        $em->persist($user);
        $em->flush();

        return $user;
    }
    
    // create the data
    private function createTestData(EntityManagerInterface $em) : array
    {
        $game = new Game;
        $game->setNameGame('Test Game')
            ->setDescription('Lorem ipsum, dolor sit amet, consectetur adipiscing elit.')
            ->setDuration('20 minutes')
            ->setAgeMin(3)
            ->setAgeMax(99);

        $party = new Party;
        $party->setNameParty('YuGiOh Memories revival')
            ->setGame(game: $game)
            ->setPlaces(13)
            ->setDate(new \DateTimeImmutable('2026-12-25 00:00:00'))
            ->setAvailability(true);

        $em->persist($party);
        $em->persist($game);
        $em->flush();

        return [$game, $party];
    }

    // test acces aux routes admin
    // pour admin
    public function testAdminRouteForAdmin() : void
    {
        $client = static::createClient();
        $em = static::getContainer()
            ->get(EntityManagerInterface::class);

        $admin = $this->createAdmin($em);
        $client->loginUser($admin);

        $client->request('GET', '/admin');
        self::assertResponseRedirects('/admin/game');
    }

    //pour user
    public function testAdminRouteForUser() : void
    {
        $client = static::createClient();
        $em = static::getContainer()
            ->get(EntityManagerInterface::class);

        $user = $this->createUser($em);
        $client->loginUser($user);

        $client->request('GET', '/admin');
        self::assertResponseStatusCodeSame(403);
    }

    // function create game
    public function testCreateGame() : void
    {
        // browser
        $client = static::createClient();
        $em = static::getContainer()
            ->get(EntityManagerInterface::class);

        // admin
        $admin = $this->createAdmin($em);
        $client->loginUser($admin);

        // game
        $game = new Game;
        $game->setNameGame('Test Game')
            ->setDescription('Lorem ipsum, dolor sit amet, consectetur adipiscing elit.')
            ->setDuration('20 minutes')
            ->setAgeMin(3)
            ->setAgeMax(99);

        $em->persist($game);
        $em->flush();

        $id = $game->getId();

        $gameInDB = $em->getRepository(Game::class)
            ->find($id);

        self::assertSame(
            'Test Game',
            $gameInDB->getNameGame()
        );
    }

    // function modify game
    public function testModifyGame() : void
    {
        $client = static::createClient();
        $em = static::getContainer()
            ->get(EntityManagerInterface::class);

        $admin = $this->createAdmin($em);
        $client->loginUser($admin);

        $game = new Game;
        $game->setNameGame('Test Game')
            ->setDescription('Lorem ipsum, dolor sit amet, consectetur adipiscing elit.')
            ->setDuration('20 minutes')
            ->setAgeMin(3)
            ->setAgeMax(99);

        $em->persist($game);
        $em->flush();

        $id = $game->getId();

        $game->setNameGame('Modified Game')
            ->setAgeMin(6);
        
        $em->persist($game);
        $em->flush();

        $modifiedGame = $em->getRepository(Game::class)
            ->find($id);

        self::assertSame(
            'Modified Game',
            $modifiedGame->getNameGame()
        );
    }
    
    // function delete game
    public function deleteGameTest(): void 
    {
        $client = static::createClient();
        $em = static::getContainer()
            ->get(EntityManagerInterface::class);

        $admin = $this->createAdmin();
        $em->loginUser($admin);

        $game = new Game;
        $game->setNameGame('Test Game')
            ->setDescription('Lorem ipsum, dolor sit amet, consectetur adipiscing elit.')
            ->setDuration('20 minutes')
            ->setAgeMin(3)
            ->setAgeMax(99);

        $em->persist($game);
        $em->flush();

        $id = $game->getId();

        $em->remove($game);
        $em->flush();
        $em->clear();

        $deletedGame = $em->getRepository(Game::class)
            ->find($id);

        self::assertNull($deletedGame->getNameGame());
    }

}
