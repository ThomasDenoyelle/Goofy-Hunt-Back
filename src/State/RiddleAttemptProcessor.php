<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Entity\MultipleChoiceRiddle;
use App\Entity\QrCodeRiddle;
use App\Entity\RiddleAttempt;
use App\Entity\TextFieldRiddle;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

/**
 * @implements ProcessorInterface<mixed, RiddleAttempt>
 */
class RiddleAttemptProcessor implements ProcessorInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly Security $security,
    ) {
    }

    public function process(
        mixed $data,
        Operation $operation,
        array $uriVariables = [],
        array $context = [],
    ): mixed {
        if (!$data instanceof RiddleAttempt) {
            throw new BadRequestHttpException('Données invalides.');
        }

        $riddle = $data->getRiddle();
        $attempt = $data->getTreasureHuntAttempt();
        $user = $this->security->getUser();

        if (!$riddle || !$attempt) {
            throw new BadRequestHttpException('La tentative et l’énigme sont obligatoires.');
        }

        if (
            !$user instanceof User
            || $attempt->getPlayer()?->getId() !== $user->getId()
        ) {
            throw new AccessDeniedHttpException('Vous ne pouvez pas modifier cette tentative.');
        }

        $riddleHunt = $riddle->getTreasureHunt();
        $attemptHunt = $attempt->getTreasureHunt();

        if (
            !$riddleHunt
            || !$attemptHunt
            || $riddleHunt->getId() !== $attemptHunt->getId()
        ) {
            throw new BadRequestHttpException('Cette énigme ne fait pas partie de cette chasse.');
        }

        if ('IN_PROGRESS' !== $attempt->getStatus()) {
            throw new BadRequestHttpException('Cette partie n’est plus en cours.');
        }

        $answer = $data->getAnswer();

        if ('' === $answer) {
            throw new BadRequestHttpException('Une réponse est obligatoire.');
        }

        $isValid = false;

        // Vérification selon le type d'énigme.
        if ($riddle instanceof TextFieldRiddle) {
            $expectedAnswer = $riddle->getAnswer();

            $isValid = null !== $expectedAnswer
                && mb_strtolower(trim($answer))
                === mb_strtolower(trim($expectedAnswer));
        } elseif ($riddle instanceof QrCodeRiddle) {
            $expectedAnswer = $riddle->getQrCodeValue();

            $isValid = null !== $expectedAnswer
                && $answer === $expectedAnswer;
        } elseif ($riddle instanceof MultipleChoiceRiddle) {
            if (!ctype_digit($answer)) {
                throw new BadRequestHttpException('Identifiant de choix invalide.');
            }

            $choiceId = (int) $answer;

            foreach ($riddle->getChoices() as $choice) {
                if ($choice->getId() === $choiceId) {
                    $isValid = $choice->isTrue();
                    break;
                }
            }
        } else {
            throw new BadRequestHttpException('Type d’énigme non supporté.');
        }

        // Le résultat est toujours calculé par le serveur.
        $now = new \DateTimeImmutable();

        $data->setIsValid($isValid);
        $data->setFinishedAt($now);

        $solvingTime = $data->getSolvingTime();

        if (null === $solvingTime || $solvingTime < 0) {
            throw new BadRequestHttpException('Temps de résolution invalide.');
        }

        $data->setStartedAt(
            $now->modify('-'.$solvingTime.' seconds')
        );

        $this->entityManager->persist($data);
        $this->entityManager->flush();

        return $data;
    }
}
