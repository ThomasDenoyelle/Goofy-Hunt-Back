<?php

namespace App\Controller;

use App\Entity\Review;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

#[Route('/review')]
final class ReviewController extends AbstractController
{
    #[Route('/review/{review}/delete', name: 'app_review_delete', methods: ['POST'])]
    public function delete(#[CurrentUser] User $user, Review $review, EntityManagerInterface $entityManager, Request $request): Response
    {
        $hunt = $review->getTreasureHunts();

        $isReviewer = $review->getReviewer() === $user;
        $isTeammate = $hunt->getCreatedBy()->getTeamates()->contains($user);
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
}
