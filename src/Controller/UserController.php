<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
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
}
