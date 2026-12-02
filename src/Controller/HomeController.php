<?php

namespace App\Controller;

use App\Repository\GameRepository;
use App\Repository\PartyRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_index')]
    public function index(GameRepository $gameRepository, PartyRepository $partyRepository): Response
    {
        return $this->render('/home/index.html.twig', [
            'games' => $gameRepository->findAll(),
            'parties' => $partyRepository->findAll(),
        ]); 
    }
}
