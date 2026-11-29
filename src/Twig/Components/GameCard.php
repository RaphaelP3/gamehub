<?php

namespace App\Twig\Components;

use App\Entity\BoardGame;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class GameCard
{
    public BoardGame $game; 
}
