<?php

namespace App\Controller;

use App\Entity\Category;
use App\Entity\Game;
use App\Repository\GameRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class GameController extends AbstractController
{
//_________     DISPLAY GAMES       ___
    #[Route('/game', name: 'app_game')]
    #[IsGranted('ROLE_USER')]
    public function index(GameRepository $gameRepository): Response
    {
        $games = $gameRepository->findAll();

        return $this->render('game/index.html.twig', [
            'Game' => $games,
        ]);
    }


//_________     SEARCH GAME     ___
    #[Route('/game/search', name: 'search_games')]
    public function searchGames(Request $request, GameRepository $gameRepository)
    {
        $nameGame = $request->query->get('name_game');

        if ($nameGame) {
            $foundGames = $gameRepository->searchGames($nameGame);
        }

        return $this->render('game/search.html.twig', [
            'games' => $foundGames,
            'name_game' => $nameGame
        ]);
    }


//_________     DISPLAY GAME        ___
    #[Route('/game/{id}', name: 'display_game', requirements: ['id' => '\d+'])]
    public function displayGame(int $id, GameRepository $gameRepository): Response
    {
        // aller chercher dans la DB
        $game = $gameRepository->find($id);

        // verifier que jeu existe
        if (!$game) {
            throw $this->createNotFoundException('Game not found.');
        }

        return $this->render('game/displayGame.html.twig', [
            'game' => $game,
            'duration' => $game->getDuration(),
        ]);
    }


//_________     EDIT GAME       ___
    #[Route('/game/{id}/edit', name: 'edit_game', requirements: ['id' => '\d+'], methods:'POST')]
    public function editGame(int $id, GameRepository $gameRepository, Request $request, EntityManagerInterface $em) : Response
    {
        // aller chercher dans la DB
        $game = $gameRepository->find($id);

        // vérifier que ça existe
        if (!$game) {
            throw $this->createNotFoundException('Game not found.');
        }

        // vérifier depuis le form
        $form = $this->createForm(Game::class, $game);
        $form->handleRequest($request);

        // verif form submit et CSRF token valid
        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            return $this->redirectToRoute('display_game');
        }

        // render
        return $this->render('game/editGame.html.twig', [
            'form' => $form->createView(),
            'Game' => $game
        ]);
    }


//_________     CREATE GAME     ___
    #[Route('/game/create', name:'create_game', methods:['GET', 'POST'])]
    public function createGame(Request $request, EntityManagerInterface $em): Response
    {
        // instancier l'entité
        $game = new Game();

        // créer form submission
        $form = $this->createForm(Category::class, $game);
        $form->handleRequest($request);

        // verifier que form et token valides
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($game);
            $em->flush();

            $this->addFlash('success', 'Game successully created !');
            return $this->redirectToRoute('app_game');
        }
        elseif ($form->isSubmitted()) {
            $this->addFlash('error', 'Invalid token.');
        }

        // retourner le render
        return $this->render('game/addGame.html.twig');
    }



//_________     DELETE GAME     ___
    #[Route('/game/{id}/delete', name:'delete_game', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function deleteGame(int $id, Request $request, EntityManagerInterface $em, GameRepository $gameRepository ): Response 
    {
        // chercher dans la DB par id
        $game = $gameRepository->find($id);

        //créer form -> handle action
        $form = $this->createForm(Category::class, $game);
        $form->handleRequest($request);

        // verifier que form est valid
        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Game deleted successfully.');
        }
        elseif ($form->isSubmitted()) {
            $this->addFlash('error', 'Invalid token.');
            $this->redirectToRoute('app_game');
        }

        // retourner le render
        return $this->render('game/deleteGame.html.twig', [
            'form' => $form->createView(),
            'Game' => $game
        ]);
    }

}