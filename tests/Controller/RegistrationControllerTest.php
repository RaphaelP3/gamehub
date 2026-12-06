<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class RegistrationControllerTest extends WebTestCase
{
    public function testIndex(): void
    {
        $client = static::createClient();
        $client->request('GET', '/registration');

        //Vérifier que la page répond correctement
        self::assertResponseIsSuccessful();

        //Pour le code 200 précisément
        self::assertResponseStatusCodeSame(200);

        self::assertSelectorTextContains(
            'h1',
            'Créer un compte'
        );

        self::assertSelectorExists('form');

        self::assertSelectorExists('input[name="lastName"]');
        self::assertSelectorExists('input[name="firstName"]');
        self::assertSelectorExists('input[name="email"]');
        self::assertSelectorExists('input[name="password"]');

        self::assertSelectorTextContains(
            'button[type="submit"]',
            'Créer un compte'
        );
    }
}
