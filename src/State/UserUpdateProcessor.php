<?php

declare(strict_types=1);

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Entity\User;
use App\Repository\UserRepository;

class UserUpdateProcessor implements ProcessorInterface
{
    public function __construct(
        private ProcessorInterface $persistProcessor,
        private UserRepository $userRepository
    ) {
    }

    public function process($data, Operation $operation, array $uriVariables = [], array $context = [])
    {
        if ($data instanceof User && empty($data->getPassword())) {
            $existingUser = $this->userRepository->find($uriVariables['id']);

            if ($existingUser !== null) {
                $data->setPassword($existingUser->getPassword());
            }
        }

        return $this->persistProcessor->process($data, $operation, $uriVariables, $context);
    }
}