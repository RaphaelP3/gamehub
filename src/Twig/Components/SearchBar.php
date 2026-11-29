<?php

namespace App\Twig\Components;

use App\Repository\BoardGameRepository;
use App\Repository\PartyGameRepository;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
final class SearchBar
{
    use DefaultActionTrait;

    #[LiveProp(writable: true)]
    public string $gameName = ''; 
    #[LiveProp(writable: true)]
    public string $partyName = ''; 

    public function __construct(
        private BoardGameRepository $boardGameRepository,
        private PartyGameRepository $partyGameRepository,
    ) {
    }

    public function getGames(): array {
        if ($this->gameName === ''){
            return $this->boardGameRepository->findAll(); 
        }

        return $this->boardGameRepository->searchByName($this->gameName); 
    }

    public function getParties(): array {
        if ($this->partyName === ''){
            return $this->partyGameRepository->findAll(); 
        }

        return $this->partyGameRepository->searchByName($this->partyName); 
    }
}
