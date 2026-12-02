<?php

namespace App\Twig\Components;

use App\Repository\GameRepository;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
final class SearchGame
{
    use DefaultActionTrait;

    #[LiveProp(writable: true)]
    public string $search = '';

    public function __construct(
        private GameRepository $gameRepository
    ) {}

    public function getGame() : array
    {
        if ($this->search === '') {
            return $this->gameRepository->findAll();
        }
        return $this->gameRepository->searchGames($this->search);
    }
}
