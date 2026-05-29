<?php

declare(strict_types = 1);

namespace App\Component\User;

use App\Entity\User;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFactory

{
    public function __construct(private UserPasswordHasherInterface $passwordHasher)
    {
    }

    public function create(
        string $fullname,
        string $surName,
        int $age,
        string $email,
        string $password
    ): User
    {
    $user = new User();
    $user->setFullName($fullname);
    $user->setSurName($surName);
    $user->setAge($age);
    $user->setEmail($email);
    $user->setPassword($this->passwordHasher->hashPassword($user, $password));
    return $user;
    }

}
