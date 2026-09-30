<?php

namespace App\Controller;

use App\Entity\Choice;
use App\Entity\MultipleChoiceRiddle;
use App\Entity\QrCodeRiddle;
use App\Entity\TextFieldRiddle;
use App\Entity\TreasureHunt;
use App\Entity\User;
use App\Form\TreasureHuntType;
use App\Repository\TreasureHuntRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

final class TreasureHuntController extends AbstractController
{
    #[Route('/treasure_hunt', name: 'app_treasure_hunt')]
    public function index(TreasureHuntRepository $treasureHuntRepository, #[CurrentUser] User $user): Response
    {
        $treasureHunts = $treasureHuntRepository->findAllUserHunts($user->getId());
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
            $jsonData = $request->request->get('riddles_json');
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
                        $riddle->setQrCodeValue('test'); // TODO: Generate QR code value
                    }
                    $riddle->setQuestion($riddleData['question']);
                    $riddle->setAddress($riddleData['address']);
                    $riddle->setPostalCode($riddleData['postal']);
                    $riddle->setCity($riddleData['city']);
                    $riddle->setPenalityValue((float) $riddleData['penality']);
                    $riddle->setPlaceDescription($riddleData['description'] ?? null);
                    $riddle->setOrderNum($index + 1);
                    $hunt->addRiddle($riddle);
                }
            }
            $entityManager->persist($hunt);
            $entityManager->flush();

            return $this->redirectToRoute('app_treasure_hunt');
        }

        return $this->render('treasure_hunt/create.html.twig', [
            'form' => $form->createView(),
        ]);
    }

}
