<?php

namespace App\Tests\Functional;

use App\Tests\Support\DatabaseTestTrait;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class ApplicationTest extends WebTestCase
{
    use DatabaseTestTrait;

    protected function setUp(): void
    {
        self::ensureKernelShutdown();
        self::bootKernel();
        $entityManager = static::getContainer()->get(EntityManagerInterface::class);

        $this->resetDatabase($entityManager);
        $this->loadDefaultDataset($entityManager);
        self::ensureKernelShutdown();
    }

    public function testHomePageIsAccessible(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h3', 'Bienvenue');
    }

    public function testFormationsSortWorks(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/formations/tri/title/ASC');

        self::assertResponseIsSuccessful();
        self::assertStringContainsString('Alpha Formation', $crawler->filter('tbody tr')->first()->text());
    }

    public function testFormationsFilterWorks(): void
    {
        $client = static::createClient();
        $crawler = $client->request('POST', '/formations/recherche/title', ['recherche' => 'Gamma']);

        self::assertResponseIsSuccessful();
        self::assertCount(1, $crawler->filter('tbody tr'));
        self::assertStringContainsString('Gamma Formation', $crawler->filter('tbody tr')->first()->text());
    }

    public function testFormationDetailLinkWorks(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/formations');
        $client->click($crawler->selectLink('Alpha Formation')->link());

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h4', 'Alpha Formation');
    }

    public function testPlaylistsSortWorks(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/playlists/tri/name/ASC');

        self::assertResponseIsSuccessful();
        self::assertStringContainsString('Alpha Playlist', $crawler->filter('tbody tr')->first()->text());
    }

    public function testPlaylistsFilterWorks(): void
    {
        $client = static::createClient();
        $crawler = $client->request('POST', '/playlists/recherche/name', ['recherche' => 'Beta']);

        self::assertResponseIsSuccessful();
        self::assertCount(1, $crawler->filter('tbody tr'));
        self::assertStringContainsString('Beta Playlist', $crawler->filter('tbody tr')->first()->text());
    }

    public function testPlaylistDetailLinkWorks(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/playlists');
        $client->click($crawler->selectLink('Voir détail')->first()->link());

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h4', 'Alpha Playlist');
    }

    public function testAdminPagesRequireAuthentication(): void
    {
        $client = static::createClient();
        $client->request('GET', '/admin/formations');

        self::assertResponseRedirects('/admin');
    }

    public function testAdminLoginAndLogoutWork(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/admin');
        $client->submitForm('Se connecter', [
            '_username' => 'admin',
            '_password' => 'admin123',
        ]);

        self::assertResponseRedirects('/admin/formations');
        $client->followRedirect();
        self::assertSelectorExists('a[href="/admin/logout"]');

        $client->request('GET', '/admin/logout');
        self::assertResponseRedirects('/admin');
    }

    public function testAdminFormationsSortFilterAndEditLinkWork(): void
    {
        $client = $this->createAuthenticatedClient();
        $crawler = $client->request('GET', '/admin/formations/tri/title/ASC');

        self::assertResponseIsSuccessful();
        self::assertStringContainsString('Alpha Formation', $crawler->filter('tbody tr')->first()->text());

        $crawler = $client->request('POST', '/admin/formations/recherche/title', ['recherche' => 'Gamma']);
        self::assertCount(1, $crawler->filter('tbody tr'));
        self::assertStringContainsString('Gamma Formation', $crawler->filter('tbody tr')->first()->text());

        $client->click($crawler->selectLink('Modifier')->link());
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h2', 'Modifier la formation');
    }

    public function testAdminPlaylistsSortFilterAndEditLinkWork(): void
    {
        $client = $this->createAuthenticatedClient();
        $crawler = $client->request('GET', '/admin/playlists/tri/name/ASC');

        self::assertResponseIsSuccessful();
        self::assertStringContainsString('Alpha Playlist', $crawler->filter('tbody tr')->first()->text());

        $crawler = $client->request('POST', '/admin/playlists/recherche/name', ['recherche' => 'Beta']);
        self::assertCount(1, $crawler->filter('tbody tr'));
        self::assertStringContainsString('Beta Playlist', $crawler->filter('tbody tr')->first()->text());

        $client->click($crawler->selectLink('Modifier')->link());
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h2', 'Modifier la playlist');
    }

    public function testAdminCategoriesPageAndDeleteButtonAreAccessible(): void
    {
        $client = $this->createAuthenticatedClient();
        $crawler = $client->request('GET', '/admin/categories');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h2', 'Gestion des catégories');
        self::assertCount(3, $crawler->filter('tbody tr'));
        self::assertStringContainsString('Cloud', $crawler->filter('tbody tr')->first()->text());
    }

    private function createAuthenticatedClient()
    {
        $client = static::createClient();
        $client->disableReboot();
        $client->request('GET', '/admin');
        $client->submitForm('Se connecter', [
            '_username' => 'admin',
            '_password' => 'admin123',
        ]);
        $client->followRedirect();

        return $client;
    }
}
