<?php

namespace App\Story;

use App\Factory\ChoiceFactory;
use App\Factory\MultipleChoiceRiddleFactory;
use App\Factory\QrCodeRiddleFactory;
use App\Factory\TeamFactory;
use App\Factory\TextFieldRiddleFactory;
use App\Factory\TreasureHuntFactory;
use App\Factory\UserFactory;
use Zenstruck\Foundry\Story;

final class CustomUserStory extends Story
{
    public function build(): void
    {
        $testUser = UserFactory::createOne([
            'firstname' => 'test',
            'lastname' => 'test',
            'email' => 'test@example.com',
            'roles' => ['ROLE_USER'],
        ]);
        $testUser2 = UserFactory::createOne([
            'firstname' => 'test2',
            'lastname' => 'test2',
            'email' => 'test2@example.com',
            'roles' => ['ROLE_USER'],
        ]);
        $testUser3 = UserFactory::createOne([
            'firstname' => 'test3',
            'lastname' => 'test3',
            'email' => 'test3@example.com',
            'roles' => ['ROLE_USER'],
        ]);
        $testTeam = TeamFactory::createOne([
            'name' => 'test Team',
            'owner' => $testUser,
            'teamates' => [
                $testUser2,
                $testUser3,
                $testUser,
            ],
        ]);
        $testTeam2 = TeamFactory::createOne([
            'name' => 'test Team 2',
            'owner' => $testUser2,
            'teamates' => [
                $testUser,
            ],
        ]);

        $hunt1 = TreasureHuntFactory::createOne([
            'title' => 'test Hunt 1',
            'description' => 'Une chasse pleine de défis et de découvertes. test 1',
            'createdBy' => $testTeam,
        ]);
        $hunt2 = TreasureHuntFactory::createOne([
            'title' => 'test Hunt 2',
            'description' => 'Une chasse pleine de défis et de découvertes. test 2',
            'createdBy' => $testTeam,
        ]);
        $hunt3 = TreasureHuntFactory::createOne([
            'title' => 'test Hunt 3',
            'description' => 'Une chasse pleine de défis et de découvertes. test 3',
            'createdBy' => $testTeam2,
        ]);

        MultipleChoiceRiddleFactory::createOne([
            'question' => 'What is the capital of France?',
            'treasureHunt' => $hunt1,
        ]);
        ChoiceFactory::createOne([
            'label' => 'Paris',
            'isTrue' => true,
            'riddle' => MultipleChoiceRiddleFactory::last(),
        ]);
        ChoiceFactory::createOne([
            'label' => 'London',
            'isTrue' => false,
            'riddle' => MultipleChoiceRiddleFactory::last(),
        ]);
        ChoiceFactory::createOne([
            'label' => 'Berlin',
            'isTrue' => false,
            'riddle' => MultipleChoiceRiddleFactory::last(),
        ]);
        MultipleChoiceRiddleFactory::createOne([
            'question' => 'What is the capital of Spain?',
            'treasureHunt' => $hunt2,
        ]);
        ChoiceFactory::createOne([
            'label' => 'Madrid',
            'isTrue' => true,
            'riddle' => MultipleChoiceRiddleFactory::last(),
        ]);
        ChoiceFactory::createOne([
            'label' => 'Barcelona',
            'isTrue' => false,
            'riddle' => MultipleChoiceRiddleFactory::last(),
        ]);
        ChoiceFactory::createOne([
            'label' => 'Seville',
            'isTrue' => false,
            'riddle' => MultipleChoiceRiddleFactory::last(),
        ]);
        QrCodeRiddleFactory::createOne([
            'question' => 'Scan this QR code to find the answer.',
            'qrCodeValue' => 'QR Code Answer',
            'treasureHunt' => $hunt1,
        ]);
        QrCodeRiddleFactory::createOne([
            'question' => 'Scan this QR code to find the answer.',
            'qrCodeValue' => 'QR Code Answer',
            'treasureHunt' => $hunt2,
        ]);
        QrCodeRiddleFactory::createOne([
            'question' => 'Scan this QR code to find the answer.',
            'qrCodeValue' => 'QR Code Answer',
            'treasureHunt' => $hunt3,
        ]);
        TextFieldRiddleFactory::createOne([
            'question' => 'What is the capital of Italy?',
            'answer' => 'Rome',
            'treasureHunt' => $hunt1,
        ]);
        TextFieldRiddleFactory::createOne([
            'question' => 'What is the capital of Portugal?',
            'answer' => 'Lisbon',
            'treasureHunt' => $hunt2,
        ]);
        TextFieldRiddleFactory::createOne([
            'question' => 'What is the capital of Greece?',
            'answer' => 'Athens',
            'treasureHunt' => $hunt3,
        ]);
    }
}
