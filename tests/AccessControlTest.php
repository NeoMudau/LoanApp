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

        // A 404 means the route is missing, not that security is broken.
        $this->assertNotSame(
            404,
            $client->getResponse()->getStatusCode(),
            sprintf('No route for %s. Update this test with the current path.', $url)
        );

        $this->assertResponseRedirects();
        $this->assertStringContainsString('/login', $client->getResponse()->headers->get('Location'));
    }

    public static function protectedUrls(): iterable
    {
        $urls = [
            // Admin area: replace these with the real paths from debug:router
            '/admin/dashboard/monthly-report',
            '/admin/dashboard/reports',
            '/admin/dashboard/reports/overdue',

            // Applicant and account pages
            '/applicant',
            '/applicant/loans',
            '/applicant/apply/loans',
            '/profile',
            '/admin/dashboard/settings',
        ];

        foreach ($urls as $url) {
            yield $url => [$url];
        }
    }
}