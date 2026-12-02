<?php

namespace App\Twig\Components;

use App\Entity\Party;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class HomePartyCard
{
    public Party $party;
}
