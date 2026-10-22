<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\AvatarType;
use App\Form\UserType;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class UserController extends AbstractController
{
    #[IsGranted('ROLE_USER')]
    #[Route('/user', name: 'app_user_list')]
    public function index(UserRepository $userRepository, PaginatorInterface $paginator, #[MapQueryParameter] int $page = 1): Response
    {
        $userList = $userRepository->queryAllOrderedByDate();

        $pagination = $paginator->paginate(
            $userList,
            $page,
            10
        );

        return $this->render('user/list.html.twig', [
            'userList' => $pagination,
        ]);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/user/me', name: 'app_user_me')]
    public function me(#[CurrentUser] ?User $user, Request $request, EntityManagerInterface $entityManager): Response
    {
        if (!$user) {
            $this->addFlash('error', 'Utilisateur introuvable.');

            return $this->redirectToRoute('app_user_list');
        }

        $avatarForm = $this->createForm(AvatarType::class, $user);
        $avatarForm->handleRequest($request);
        if ($avatarForm->isSubmitted() && $avatarForm->isValid()) {
            if ($this->getUser() !== $user) {
                return $this->redirectToRoute('app_user_me');
            }

            $entityManager->flush();

            return $this->redirectToRoute('app_user_me');
        }

        return $this->render('user/me.html.twig', [
            'user' => $user,
            'avatarForm' => $avatarForm,
        ]);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/user/{user}/edit', name: 'app_user_edit', requirements: ['user' => '\d+'])]
    public function edit(?User $user, EntityManagerInterface $entityManager, Request $request): Response
    {
        if (!$user) {
            $this->addFlash('error', 'Utilisateur introuvable.');

            return $this->redirectToRoute('app_user_list');
        }

        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Vos informations ont bien été mises à jour.');

            return $this->redirectToRoute('app_user_me');
        }

        return $this->render('user/edit.html.twig', [
            'form' => $form,
            'user' => $user,
        ]);
    }

    #[Route('/user/new', name: 'app_user_new')]
    public function new(EntityManagerInterface $entityManager, Request $request, UserPasswordHasherInterface $userPasswordHasher): Response
    {
        if ($this->isGranted('ROLE_USER')) {
            $this->addFlash('error', 'Vous êtes déjà connecté. Vous ne pouvez pas créer un nouveau compte.');

            return $this->redirectToRoute('app_user_me');
        }
        $user = new User();
        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $form->get('plainPassword')->getData();

            $user->setPassword($userPasswordHasher->hashPassword($user, $plainPassword));

            $entityManager->persist($user);
            $entityManager->flush();

            $this->addFlash('success', 'Votre compte a été créé avec succès. Vous pouvez maintenant vous connecter.');

            return $this->redirectToRoute('app_login');
        }

        return $this->render('user/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/user/{user}/delete', name: 'app_user_delete', requirements: ['user' => '\d+'], methods: ['POST'])]
    public function delete(
        ?User $user,
        EntityManagerInterface $entityManager,
        Request $request,
        Security $security,
    ): Response {
        if (!$user) {
            $this->addFlash('error', 'Utilisateur introuvable.');

            return $this->redirectToRoute('app_user_list');
        }

        if (!$this->isGranted('ROLE_ADMIN') && $user !== $this->getUser()) {
            $this->addFlash('error', 'Vous n\'êtes pas autorisé à supprimer cet utilisateur.');

            return $this->redirectToRoute('app_user_list');
        }

        if ($this->isCsrfTokenValid('user_delete_'.$user->getId(), (string) $request->request->get('_token'))) {
            $currentUser = $this->getUser();
            $isCurrentUser = ($currentUser instanceof User && $currentUser->getId() === $user->getId());

            $entityManager->remove($user);
            $entityManager->flush();

            if ($isCurrentUser) {
                $security->logout(false);

                $this->addFlash('success', 'Votre compte a été supprimé avec succès.');

                return $this->redirectToRoute('app_login');
            }

            $this->addFlash('success', 'Utilisateur supprimé avec succès.');
        }

        return $this->redirectToRoute('app_user_list');
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/user/{user}/show', name: 'app_user_show')]
    public function show(?User $user): Response
    {
        if (!$user) {
            $this->addFlash('error', 'Utilisateur introuvable.');

            return $this->redirectToRoute('app_user_list');
        }

        return $this->render('user/show.html.twig', [
            'user' => $user,
        ]);
    }

    #[Route('/api/me/avatar', name: 'api_me_avatar_upload', methods: ['POST'])]
    public function uploadAvatar(Request $request, ValidatorInterface $validator, EntityManagerInterface $em): JsonResponse
    {
        /** @var User $user */
        $user = $this->getUser();
        $file = $request->files->get('avatarFile');

        if (!$file) {
            return $this->json(['error' => 'Fichier manquant'], 400);
        }

        $user->setAvatarFile($file);

        $errors = $validator->validateProperty($user, 'avatarFile');
        if (count($errors) > 0) {
            return $this->json(['error' => $errors[0]->getMessage()], 422);
        }

        $em->flush();

        return $this->json(['avatarName' => $user->getAvatarName()]);
    }

    #[Route('/api/me/avatar', name: 'api_me_avatar_delete', methods: ['DELETE'])]
    public function deleteAvatar(EntityManagerInterface $em): JsonResponse
    {
        /** @var User $user */
        $user = $this->getUser();

        $user->setAvatarFile(null);
        $user->setAvatarName(null);

        $em->flush();

        return $this->json(['message' => 'Avatar supprimé avec succès']);
    }
}
