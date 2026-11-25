<?php

namespace App\DataFixtures;

use App\Entity\MultipleChoiceRiddle;
use App\Entity\TreasureHunt;
use App\Factory\ChoiceFactory;
use App\Factory\MultipleChoiceRiddleFactory;
use App\Factory\QrCodeRiddleFactory;
use App\Factory\TextFieldRiddleFactory;
use App\Factory\TreasureHuntFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

use function Zenstruck\Foundry\faker;
use function Zenstruck\Foundry\Persistence\flush_after;

class TreasureHuntFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        flush_after(function (): void {
            $functionalHunt = TreasureHuntFactory::createOne([
                'title' => 'La hunt fonctionnelle',
                'description' => 'Cette hunt sert pour les tests',
            ]);
            self::addRiddlesToHunt($functionalHunt, ['multiple', 'text'], false);

            $data = json_decode(file_get_contents(__DIR__.'/data/hunt.json'), true);

            foreach (TreasureHuntFactory::createSequence($data) as $hunt) {
                self::addRiddlesToHunt($hunt);
            }
        });
    }

    public function getDependencies(): array
    {
        return [
            TeamFixtures::class,
        ];
    }

    /**
     * @param list<'qr'|'multiple'|'text'> $types
     */
    public static function addRiddlesToHunt(
        TreasureHunt $hunt,
        array $types = ['qr', 'multiple', 'text'],
        bool $shuffle = true,
    ): void {
        $orders = range(1, count($types));
        if ($shuffle) {
            $orders = faker()->shuffle($orders);
        }

        foreach ($types as $index => $type) {
            $attributes = [
                'treasureHunt' => $hunt,
                'orderNum' => $orders[$index],
            ];

            $riddle = match ($type) {
                'qr' => QrCodeRiddleFactory::createOne($attributes),
                'multiple' => MultipleChoiceRiddleFactory::createOne($attributes),
                'text' => TextFieldRiddleFactory::createOne($attributes),
            };

            $hunt->addRiddle($riddle);

            if ($riddle instanceof MultipleChoiceRiddle) {
                self::addChoices($riddle);
            }
        }
    }

    private static function addChoices(MultipleChoiceRiddle $riddle): void
    {
        $correctIndex = faker()->numberBetween(0, 3);

        for ($i = 0; $i < 4; ++$i) {
            $riddle->addChoice(ChoiceFactory::createOne([
                'riddle' => $riddle,
                'isTrue' => $i === $correctIndex,
            ]));
        }
    }
}
