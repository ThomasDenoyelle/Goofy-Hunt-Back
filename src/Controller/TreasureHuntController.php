<?php

namespace App\Controller;

use App\Entity\Choice;
use App\Entity\MultipleChoiceRiddle;
use App\Entity\QrCodeRiddle;
use App\Entity\TextFieldRiddle;
use App\Entity\TreasureHunt;
use App\Entity\User;
use App\Form\TreasureHuntType;
use App\Repository\TreasureHuntAttemptRepository;
use App\Repository\TreasureHuntRepository;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Ulid;

final class TreasureHuntController extends AbstractController
{
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    #[Route('/treasure_hunt', name: 'app_treasure_hunt')]
    public function index(
        TreasureHuntRepository $treasureHuntRepository,
        TreasureHuntAttemptRepository $treasureHuntAttemptRepository,
        #[CurrentUser] User $user,
        PaginatorInterface $paginator,
        #[MapQueryParameter] int $page = 1,
    ): Response {
        $treasureHunts = $treasureHuntRepository->queryFindAllUserHunts($user->getId());
        if ($this->isGranted('ROLE_ADMIN')) {
            $treasureHunts = $treasureHuntRepository->queryFindAll();
        }

        $pagination = $paginator->paginate(
            $treasureHunts,
            $page,
            10
        );

        $completedAttempts = $treasureHuntAttemptRepository->findCompletedAttemptsForHunts($pagination->getItems());

        // Regroupe les tentatives par Goofy Hunt
        $attemptsByHunt = [];

        foreach ($completedAttempts as $attempt) {
            $huntId = $attempt->getTreasureHunt()->getId();
            $attemptsByHunt[$huntId][] = $attempt;
        }

        return $this->render('treasure_hunt/index.html.twig', [
            'treasureHunts' => $pagination,
            'attemptsByHunt' => $attemptsByHunt,
        ]);
    }

    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    #[Route('/treasure_hunt/new', name: 'app_treasure_hunt_new')]
    public function create(EntityManagerInterface $entityManager, Request $request): Response
    {
        $hunt = new TreasureHunt();
        $form = $this->createForm(TreasureHuntType::class, $hunt, [
            'user' => $this->getUser(),
        ]);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $jsonData = $request->request->get('riddles_json');
            $uploadedPhotos = $request->files->all('riddle_photos');
            if ($jsonData) {
                $riddles = json_decode($jsonData, true);
                foreach ($riddles as $index => $riddleData) {
                    $riddle = null;
                    if ('textfield' === $riddleData['type']) {
                        $riddle = new TextFieldRiddle();
                        $riddle->setAnswer($riddleData['answer']);
                    }
                    if ('multiple' === $riddleData['type']) {
                        $riddle = new MultipleChoiceRiddle();
                        foreach ($riddleData['choices'] as $choiceData) {
                            $choice = new Choice();
                            $choice->setLabel($choiceData['label']);
                            $choice->setIsTrue($choiceData['isTrue']);
                            $riddle->addChoice($choice);
                        }
                    }
                    if ('qr' === $riddleData['type']) {
                        $riddle = new QrCodeRiddle();
                        $riddle->setQrCodeValue(!empty($riddleData['qrCodeValue']) ? $riddleData['qrCodeValue'] : Ulid::generate());
                    }
                    $riddle->setQuestion($riddleData['question']);
                    $riddle->setAddress($riddleData['address']);
                    $riddle->setPostalCode($riddleData['postal']);
                    $riddle->setCity($riddleData['city']);
                    $riddle->setPenalityValue((float) $riddleData['penality']);
                    $riddle->setPlaceDescription($riddleData['description'] ?? null);
                    $riddle->setOrderNum($index + 1);

                    $photoKey = $riddleData['photoKey'] ?? null;
                    if ($photoKey && isset($uploadedPhotos[$photoKey])) {
                        $riddle->setPlacePhotoFile($uploadedPhotos[$photoKey]);
                    }
                    $hunt->addRiddle($riddle);
                }
            }
            $entityManager->persist($hunt);
            $entityManager->flush();

            return $this->redirectToRoute('app_treasure_hunt');
        }

        return $this->render('treasure_hunt/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    #[Route('/treasure_hunt/{id<\d+>}/edit', name: 'app_treasure_hunt_edit')]
    public function edit(#[MapEntity(expr: 'repository.find(id)')] TreasureHunt $hunt, EntityManagerInterface $entityManager, Request $request, #[CurrentUser] User $user): Response
    {
        $team = $hunt->getCreatedBy();

        $isOwner = $team->getOwner() === $user;
        $isTeammate = $team->getTeamates()->contains($user);

        if (!$isOwner && !$isTeammate && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException("Vous n'êtes pas autorisé à modifier cette chasse au trésor.");
        }
        $riddlesArray = [];
        foreach ($hunt->getRiddles() as $riddle) {
            $type = 'textfield';
            if ($riddle instanceof MultipleChoiceRiddle) {
                $type = 'multiple';
            }
            if ($riddle instanceof QrCodeRiddle) {
                $type = 'qr';
            }

            $data = [
                'id' => $riddle->getId(),
                'type' => $type,
                'question' => $riddle->getQuestion(),
                'penality' => $riddle->getPenalityValue(),
                'address' => $riddle->getAddress(),
                'city' => $riddle->getCity(),
                'postal' => $riddle->getPostalCode(),
                'description' => $riddle->getPlaceDescription(),
            ];

            if ($riddle instanceof TextFieldRiddle) {
                $data['answer'] = $riddle->getAnswer();
            } elseif ($riddle instanceof MultipleChoiceRiddle) {
                $data['choices'] = [];
                foreach ($riddle->getChoices() as $choice) {
                    $data['choices'][] = ['label' => $choice->getLabel(), 'isTrue' => $choice->isTrue()];
                }
            } elseif ($riddle instanceof QrCodeRiddle) {
                $data['qrCodeValue'] = $riddle->getQrCodeValue();
            }
            $riddlesArray[] = $data;
        }

        $form = $this->createForm(TreasureHuntType::class, $hunt, ['user' => $user]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $jsonData = $request->request->get('riddles_json');
            $uploadedPhotos = $request->files->all('riddle_photos');

            if ($jsonData) {
                $riddlesData = json_decode($jsonData, true);

                $existingRiddles = [];
                foreach ($hunt->getRiddles() as $r) {
                    $existingRiddles[$r->getId()] = $r;
                }
                $processedIds = [];

                foreach ($riddlesData as $index => $riddleData) {
                    $riddleId = $riddleData['id'] ?? null;
                    $riddle = null;

                    if ($riddleId && isset($existingRiddles[$riddleId])) {
                        $riddle = $existingRiddles[$riddleId];
                        $processedIds[] = $riddleId;

                        if ($riddle instanceof MultipleChoiceRiddle) {
                            $riddle->getChoices()->clear();
                        }
                    } else {
                        if ('textfield' === $riddleData['type']) {
                            $riddle = new TextFieldRiddle();
                        } elseif ('multiple' === $riddleData['type']) {
                            $riddle = new MultipleChoiceRiddle();
                        } elseif ('qr' === $riddleData['type']) {
                            $riddle = new QrCodeRiddle();
                        }

                        if ($riddle) {
                            $hunt->addRiddle($riddle);
                        }
                    }

                    if ($riddle) {
                        $riddle->setQuestion($riddleData['question']);
                        $riddle->setAddress($riddleData['address']);
                        $riddle->setPostalCode($riddleData['postal']);
                        $riddle->setCity($riddleData['city']);
                        $riddle->setPlaceDescription($riddleData['description'] ?? null);
                        $riddle->setPenalityValue((float) $riddleData['penality']);
                        $riddle->setOrderNum($index + 1);

                        if ($riddle instanceof TextFieldRiddle) {
                            $riddle->setAnswer($riddleData['answer']);
                        } elseif ($riddle instanceof MultipleChoiceRiddle && isset($riddleData['choices'])) {
                            foreach ($riddleData['choices'] as $choiceData) {
                                $choice = new Choice();
                                $choice->setLabel($choiceData['label']);
                                $choice->setIsTrue($choiceData['isTrue']);
                                $riddle->addChoice($choice);
                            }
                        } elseif ($riddle instanceof QrCodeRiddle) {
                            $riddle->setQrCodeValue(!empty($riddleData['qrCodeValue']) ? $riddleData['qrCodeValue'] : Ulid::generate());
                        }

                        $photoKey = $riddleData['photoKey'] ?? null;

                        if ($photoKey && isset($uploadedPhotos[$photoKey])) {
                            $riddle->setPlacePhotoFile($uploadedPhotos[$photoKey]);
                        }
                    }
                }

                foreach ($existingRiddles as $id => $r) {
                    if (!in_array($id, $processedIds)) {
                        $hunt->removeRiddle($r);
                        $entityManager->remove($r);
                    }
                }
            }

            $entityManager->flush();

            return $this->redirectToRoute('app_treasure_hunt');
        }

        return $this->render('treasure_hunt/edit.html.twig', [
            'form' => $form->createView(),
            'hunt' => $hunt,
            'initial_riddles' => json_encode($riddlesArray),
        ]);
    }

    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    #[Route('/treasure_hunt/{id<\d+>}/delete', name: 'app_treasure_hunt_delete', methods: ['POST'])]
    public function delete(#[MapEntity(expr: 'repository.find(id)')] TreasureHunt $hunt, EntityManagerInterface $entityManager, #[CurrentUser] User $user, Request $request): Response
    {
        $team = $hunt->getCreatedBy();

        $isOwner = $team->getOwner() === $user;
        $isTeammate = $team->getTeamates()->contains($user);

        if (!$isOwner && !$isTeammate && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException("Vous n'êtes pas autorisé à supprimer cette chasse au trésor.");
        }
        if ($this->isCsrfTokenValid('delete'.$hunt->getId(), $request->request->get('_token'))) {
            $entityManager->remove($hunt);
            $entityManager->flush();

            return $this->redirectToRoute('app_treasure_hunt');
        }

        return $this->redirectToRoute('app_treasure_hunt_edit', ['id' => $hunt->getId()]);
    }
}
