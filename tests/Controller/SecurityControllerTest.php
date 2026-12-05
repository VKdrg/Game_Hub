<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class SecurityControllerTest extends WebTestCase
{
    public function testLoginForm(): void
    {
        $client = static::createClient();
        $client->request('GET', '/login');

        self::assertResponseIsSuccessful();

        self::assertSelectorTextContains(
            'h1',
            'Sign in'
        );

        self::assertSelectorExists(
            'form'
        );

        self::assertSelectorExists('input[name="_username"]');
        self::assertSelectorExists('input[name="_password"]');
        self::assertSelectorTextContains(
            'button[type="submit"]',
            'Sign in'
        );
    }
}
