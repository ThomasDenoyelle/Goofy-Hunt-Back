<?php

namespace App\Controller;

use App\Entity\TreasureHunt;
use App\Form\TreasureHuntType;
use App\Repository\TreasureHuntRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TreasureHuntController extends AbstractController
{
    #[Route('/treasure_hunt', name: 'app_treasure_hunt')]
    public function index(TreasureHuntRepository $treasureHuntRepository): Response
    {
        $treasureHunts = $treasureHuntRepository->findAllUserHunts($this->getUser()->getId());
        if ($this->isGranted('ROLE_ADMIN')) {
            $treasureHunts = $treasureHuntRepository->findAll();
        }

        return $this->render('treasure_hunt/index.html.twig', [
            'treasureHunts' => $treasureHunts,
        ]);
    }

    #[Route('/treasure_hunt/create', name: 'app_treasure_hunt_create')]
    public function create(EntityManagerInterface $entityManager, Request $request): Response
    {
        $hunt = new TreasureHunt();
        $form = $this->createForm(TreasureHuntType::class, $hunt, [
            'user' => $this->getUser(),
        ]);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($hunt);
            $entityManager->flush();

            return $this->redirectToRoute('app_treasure_hunt');
        }

        return $this->render('treasure_hunt/create.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/treasure_hunt/create', name: 'app_treasure_hunt_create')]
    public function create(EntityManagerInterface $entityManager, Request $request): Response
    {
        $hunt = new TreasureHunt();
        $form = $this->createForm(TreasureHuntType::class, $hunt, [
            'user' => $this->getUser(),
        ]);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($hunt);
            $entityManager->flush();

            return $this->redirectToRoute('app_treasure_hunt');
        }

        return $this->render('treasure_hunt/create.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/treasure_hunt/create', name: 'app_treasure_hunt_create')]
    public function create(EntityManagerInterface $entityManager, Request $request): Response
    {
        $hunt = new TreasureHunt();
        $form = $this->createForm(TreasureHuntType::class, $hunt, [
            $this->getUser(),
        ]);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($hunt);
            $entityManager->flush();

            return $this->redirectToRoute('app_treasure_hunt');
        }

        return $this->render('treasure_hunt/create.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/treasure_hunt/create', name: 'app_treasure_hunt_create')]
    public function create(EntityManagerInterface $entityManager, Request $request): Response
    {
        $hunt = new TreasureHunt();
        $form = $this->createForm(TreasureHuntType::class, $hunt);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($hunt);
            $entityManager->flush();
        }

        return $this->render('treasure_hunt/create.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/treasure_hunt/create', name: 'app_treasure_hunt_create')]
    public function create(EntityManagerInterface $entityManager, Request $request): Response
    {
        $hunt = new TreasureHunt();
        $form = $this->createForm(TreasureHuntType::class, $hunt);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($hunt);
            $entityManager->flush();
        }

        return $this->render('treasure_hunt/create.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/treasure_hunt/create', name: 'app_treasure_hunt_create')]
    public function create(EntityManagerInterface $entityManager, Request $request): Response
    {
        $hunt = new TreasureHunt();
        $form = $this->createForm(TreasureHuntType::class, $hunt, [
            'user' => $this->getUser(),
        ]);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($hunt);
            $entityManager->flush();

            return $this->redirectToRoute('app_treasure_hunt');
        }

        return $this->render('treasure_hunt/create.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
