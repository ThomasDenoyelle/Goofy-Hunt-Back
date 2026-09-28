<?php

namespace App\Controller;

use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class UserController extends AbstractController
{
    #[Route('/user', name: 'app_user_list')]
    public function index(UserRepository $userRepository): Response
    {
        $userList = $userRepository->findAll();

        return $this->render('user/list.html.twig', [
            'userList' => $userList,
        ]);
    }
}
