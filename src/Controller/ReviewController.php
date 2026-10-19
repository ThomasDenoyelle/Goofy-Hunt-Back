<?php

namespace App\Controller;

use App\Entity\Review;
use App\Entity\TreasureHunt;
use App\Entity\User;
use App\Form\ReviewType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

final class ReviewController extends AbstractController
{
    #[Route('/review/{review}/delete', name: 'app_review_delete', methods: ['POST'])]
    public function delete(#[CurrentUser] User $user, Review $review, EntityManagerInterface $entityManager, Request $request): Response
    {
        $hunt = $review->getTreasureHunts();
        $team = $hunt->getCreatedBy();

        $isReviewer = $review->getReviewer() === $user;
        $isTeammate = null !== $team && $team->getTeamates()->contains($user);
        $isAdmin = $this->isGranted('ROLE_ADMIN');

        if (!$isReviewer && !$isTeammate && !$isAdmin) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas supprimer cet avis.');
        }

        if ($this->isCsrfTokenValid('delete_review_'.$review->getId(), $request->request->get('_token'))) {
            $entityManager->remove($review);
            $entityManager->flush();

            $this->addFlash('success', 'Avis supprimé avec succès.');
        }

        return $this->redirectToRoute('app_treasure_hunt');
    }

    #[Route('/treasure/{hunt}/review/new', name: 'app_review_new', methods: ['POST'])]
    public function new(#[CurrentUser] User $user, TreasureHunt $hunt, EntityManagerInterface $entityManager, Request $request): Response
    {
        $isAdmin = $this->isGranted('ROLE_ADMIN');
        $team = $hunt->getCreatedBy();

        $isTeammate = null !== $team && $team->getTeamates()->contains($user);

        if ($isTeammate && !$isAdmin) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas évaluer la création de votre propre équipe.');
        }

        $hasPlayed = false;
        foreach ($hunt->getTreasureHuntAttempts() as $attempt) {
            if ($attempt->getPlayer() === $user) {
                $hasPlayed = true;
                break;
            }
        }

        if (!$hasPlayed && !$isAdmin) {
            throw $this->createAccessDeniedException('Vous devez avoir joué à cette chasse au trésor pour laisser un avis.');
        }

        foreach ($hunt->getReviews() as $existingReview) {
            if ($existingReview->getReviewer() === $user) {
                $this->addFlash('error', 'Vous avez déjà donné votre avis sur cette chasse.');

                return $this->redirectToRoute('app_treasure_hunt');
            }
        }

        $review = new Review();
        $review->setReviewer($user);
        $review->setTreasureHunts($hunt);

        $form = $this->createForm(ReviewType::class, $review);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($review);
            $entityManager->flush();

            $this->addFlash('success', 'Avis ajouté avec succès.');

            return $this->redirectToRoute('app_treasure_hunt');
        }

        return $this->redirectToRoute('app_treasure_hunt');
    }

    #[Route('/{review}/edit', name: 'app_review_edit', methods: ['POST'])]
    public function edit(#[CurrentUser] User $user, Review $review, EntityManagerInterface $entityManager, Request $request): Response
    {
        if ($review->getReviewer() !== $user && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException('Vous ne pouvez modifier que vos propres avis.');
        }

        $form = $this->createForm(ReviewType::class, $review);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Avis modifié avec succès.');
        } else {
            $this->addFlash('error', 'Erreur lors de la modification de l\'avis.');
        }

        return $this->redirectToRoute('app_treasure_hunt');
    }
}
