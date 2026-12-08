<?php

namespace App\Twig\Components;

use App\Repository\PartyRepository;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
final class SearchParty
{
    use DefaultActionTrait;

    #[LiveProp(writable: true)]
    public string $search = '';

    public function __construct(
        private PartyRepository $partyRepository
    ) {}

    public function getParty() : array
    {
        if ($this->search === '') {
            return $this->partyRepository->findAll();
        }
        return $this->partyRepository->searchParty($this->search);
    }
}
