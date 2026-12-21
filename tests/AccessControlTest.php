<?php

namespace App\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class AccessControlTest extends WebTestCase
{
    #[DataProvider('protectedUrls')]
    public function testAnonymousUsersAreSentToLogin(string $url): void
    {
        $client = static::createClient();
        $client->request('GET', $url);

        $this->assertResponseRedirects();
        $this->assertStringContainsString('/login', $client->getResponse()->headers->get('Location'));
    }

    public static function protectedUrls(): iterable
    {
        foreach (['/reports', '/reports/overdue', '/applicant', '/applicant/loans', '/settings', '/profile'] as $url) {
            yield $url => [$url];
        }
    }
}