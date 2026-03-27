<?php

namespace App\Tests\Api;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;

class NotificationControllerTest extends ApiTestCase
{
    public function testSomething(): void
    {
        static::$alwaysBootKernel = true;
        $response = static::createClient()->request('GET', '/notify');

        $this->assertResponseIsSuccessful();
    }
}
