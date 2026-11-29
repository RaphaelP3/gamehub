<?php

namespace App\Service;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class RegistrationService
{
    public function __construct(
        private UserRepository $userRepository,
        private EntityManagerInterface $em,
        private UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    /**
     * Crée le compte. Renvoie false si l'email est déjà utilisé.
     */
    public function registerUser(string $lastName, string $firstName, string $email, string $password): bool
    {
        // Vérifier si l'email existe déjà dans la base de données
        if ($this->userRepository->findOneBy(['email' => $email])) {
            return false;
        }

        // Créer le nouvel utilisateur
        $user = new User();
        $user->setLastName($lastName);
        $user->setFirstName($firstName);
        $user->setEmail($email);
        $user->setPassword($this->passwordHasher->hashPassword($user, $password));
        $user->setCreatedAt(new \DateTimeImmutable());
        $user->setRoles(['ROLE_USER']);

        // Enregistrer dans la base de données
        try {
            $this->em->persist($user);
            $this->em->flush();
        } catch (UniqueConstraintViolationException) {
            // l'email a été enregistré entre-temps par une autre requête
            return false;
        }

        return true;
    }
}