<?php

namespace App\Twig\Components;

use App\Entity\Game;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class HomeGameCard
{
    public Game $game;
}
