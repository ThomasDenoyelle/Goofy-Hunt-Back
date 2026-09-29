<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\UserType;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class UserController extends AbstractController
{
    #[IsGranted('ROLE_USER')]
    #[Route('/user', name: 'app_user_list')]
    public function index(UserRepository $userRepository): Response
    {
        $userList = $userRepository->findAll();

        return $this->render('user/list.html.twig', [
            'userList' => $userList,
        ]);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/user/me', name: 'app_user_me')]
    public function show(#[CurrentUser] ?User $user): Response
    {
        if (!$user) {
            throw $this->createNotFoundException('User not found');
        }

        return $this->render('user/me.html.twig', [
            'user' => $user,
        ]);
    }

    #[Route('/user/{user}/edit', name: 'app_user_edit', requirements: [])]
    public function edit(?User $user, EntityManagerInterface $entityManager, Request $request): Response
    {
        if (!$user) {
            throw $this->createNotFoundException('User not found');
        }

        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_user_me');
        }

        return $this->render('user/edit.html.twig', [
            'form' => $form,
            'user' => $user,
        ]);
    }
}
