<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use App\Controller\UserCreateAction;
use App\Repository\UserRepository;
use App\State\UserUpdateProcessor;
use Symfony\Component\Validator\Constraints as Assert;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ApiResource(
    operations: [
        new GetCollection(),
        new Post(
            uriTemplate: '/users/create',
            controller: UserCreateAction::class,
            validate: false,
            name: 'craeteUser'
        ),
        new Post(
            uriTemplate: '/users/auth',
            name: 'auth'
        ),
        new Get(),
        new Put(
    denormalizationContext: ['groups' => ['user:update']],
    validationContext: ['groups' => ['user:update']],
    processor: UserUpdateProcessor::class
),
        new Delete()
    ],
    normalizationContext: ['groups' => ['user:read']],
    denormalizationContext: ['groups' => ['user:write']]
)]
#[UniqueEntity('email', message: "Bu {{ value }} email manzili orqalli allaqacjon  ro'yxatdan o'tilgan!")]
class User implements PasswordAuthenticatedUserInterface, UserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Full name kritish majburiy!", groups: ['Default', 'user:update'])]
    #[Groups(['user:read','user:write','user:update'])]
    private ?string $fullName = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Sur name kritish majburiy!", groups: ['Default', 'user:update'])]
    #[Groups(['user:read','user:write','user:update'])]
    private ?string $surName = null;

    #[ORM\Column(type: Types::SMALLINT)]
    #[Groups(['user:read','user:write','user:update'])]
    private ?int $age = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Email manzili krirtish majburiy!", groups: ['Default', 'user:update'])]
    #[Assert\Email(message: "Emailni xato kritildi!", groups: ['Default', 'user:update'])]
    #[Groups(['user:read','user:write','user:update'])]
    private ?string $email = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Parol kritish majburiy!")]
    #[Groups(['user:write'])]
    private ?string $password = null;

    #[ORM\Column]
    private array $roles = ['ROLE_USER'];

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFullName(): ?string
    {
        return $this->fullName;
    }

    public function setFullName(string $fullName): static
    {
        $this->fullName = $fullName;

        return $this;
    }

    public function getSurName(): ?string
    {
        return $this->surName;
    }

    public function setSurName(string $surName): static
    {
        $this->surName = $surName;

        return $this;
    }

    public function getAge(): ?int
    {
        return $this->age;
    }

    public function setAge(int $age): static
    {
        $this->age = $age;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    public function getRoles(): array
    {
        return $this->roles;
    }

    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }
    public function eraseCredentials(): void
    {
    }
    public function getUserIdentifier(): string
    {
        return $this->getEmail();
    }
}
