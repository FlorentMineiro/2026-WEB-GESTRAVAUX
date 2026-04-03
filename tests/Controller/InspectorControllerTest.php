<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class InspectorControllerTest extends WebTestCase
{
    public function testIndex(): void
    {
        $client = static::createClient();
        $client->request('GET', '/inspector');

        // Route protégée : redirige vers /login si non authentifié
        self::assertResponseRedirects('/login');
    }
}
