<?php

namespace App\Controller;

use App\Repository\TreasureHuntRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TreasureHuntController extends AbstractController
{
    #[Route('/treasure_hunt', name: 'app_treasure_hunt')]
    public function index(TreasureHuntRepository $treasureHuntRepository): Response
    {
        return $this->render('treasure_hunt/index.html.twig', [
            'treasureHunts' => $treasureHuntRepository->findAll(),
        ]);
    }
}
