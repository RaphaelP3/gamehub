<?php

namespace App\Tests\Entity;

use App\Entity\User;
use PHPUnit\Framework\TestCase;

class UserTest extends TestCase
{
    public function testEnregistrementUtilisateur(): void
    {
        $user = new User();

        $user->setLastName('Dupont');
        $user->setFirstName('Alice');
        $user->setEmail('alice.d@mail.com');
        $user->setPassword('Azerty123!');

        self::assertSame(
            'Dupont', 
            $user->getLastName());
        self::assertSame(
            'Alice', 
            $user->getFirstName());
        self::assertSame(
            'alice.d@mail.com', 
            $user->getEmail());
        self::assertSame(
            'Azerty123!', 
            $user->getPassword());
    }

    public function testRoleParDefaut(): void
    {
        $user = new User();

        self::assertContains('ROLE_USER', $user->getRoles());
    }

    public function testIdentifiantConnexion(): void
    {
        $user = new User();
        $user->setEmail('alice.d@mail.com');

        self::assertSame(
            'alice.d@mail.com', 
            $user->getUserIdentifier());
    }
}