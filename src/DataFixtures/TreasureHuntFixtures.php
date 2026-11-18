<?php

namespace App\DataFixtures;

use App\Factory\MultipleChoiceRiddleFactory;
use App\Factory\QrCodeRiddleFactory;
use App\Factory\TextFieldRiddleFactory;
use App\Factory\TreasureHuntFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

use function Zenstruck\Foundry\faker;

class TreasureHuntFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        TreasureHuntFactory::createOne([
            'title' => 'La hunt fonctionnelle',
            'description' => 'Cette hunt sert pour les tests',
            'riddles' => [
                MultipleChoiceRiddleFactory::createOne([
                    'orderNum' => 1,
                ]),
                TextFieldRiddleFactory::createOne([
                    'orderNum' => 2,
                ]),
            ],
        ]);

        $file = __DIR__.'/data/hunt.json';
        $data = json_decode(file_get_contents($file, true), true);

        $hunts = TreasureHuntFactory::createSequence(
            $data
        );
        foreach ($hunts as $hunt) {
            $this->addRiddlesToHunt($hunt);
        }
    }

    public function getDependencies(): array
    {
        return [
            TeamFixtures::class,
        ];
    }

    public static function addRiddlesToHunt(mixed $hunt): void
    {
        $order = [1, 2, 3];
        $order = faker()->shuffle($order);
        $qr = QrCodeRiddleFactory::createOne([
            'orderNum' => array_pop($order),
        ]);
        $multiple = MultipleChoiceRiddleFactory::createOne([
            'orderNum' => array_pop($order),
        ]);
        $text = TextFieldRiddleFactory::createOne([
            'orderNum' => array_pop($order),
        ]);
        $hunt->addRiddle($qr)
            ->addRiddle($multiple)
            ->addRiddle($text);
    }
}
