<?php

namespace App\Tests\Integration\Repository;

use App\Entity\Formation;
use App\Repository\CategorieRepository;
use App\Repository\FormationRepository;
use App\Repository\PlaylistRepository;
use App\Tests\Support\DatabaseTestTrait;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class RepositoryTest extends KernelTestCase
{
    use DatabaseTestTrait;

    private EntityManagerInterface $entityManager;
    private FormationRepository $formationRepository;
    private PlaylistRepository $playlistRepository;
    private CategorieRepository $categorieRepository;
    private array $dataset;

    protected function setUp(): void
    {
        self::bootKernel();
        $container = static::getContainer();
        $this->entityManager = $container->get(EntityManagerInterface::class);
        $this->formationRepository = $container->get(FormationRepository::class);
        $this->playlistRepository = $container->get(PlaylistRepository::class);
        $this->categorieRepository = $container->get(CategorieRepository::class);

        $this->resetDatabase($this->entityManager);
        $this->dataset = $this->loadDefaultDataset($this->entityManager);
    }

    public function testFormationRepositoryFindAllOrderBy(): void
    {
        $results = $this->formationRepository->findAllOrderBy('title', 'ASC');

        self::assertSame('Alpha Formation', $results[0]->getTitle());
    }

    public function testFormationRepositoryFindByContainValue(): void
    {
        $results = $this->formationRepository->findByContainValue('title', 'Gamma');

        self::assertCount(1, $results);
        self::assertSame('Gamma Formation', $results[0]->getTitle());
    }

    public function testFormationRepositoryFindAllLasted(): void
    {
        $results = $this->formationRepository->findAllLasted(2);

        self::assertCount(2, $results);
        self::assertSame('Gamma Formation', $results[0]->getTitle());
    }

    public function testFormationRepositoryFindAllForOnePlaylist(): void
    {
        $playlist = $this->dataset['playlists'][0];
        $results = $this->formationRepository->findAllForOnePlaylist($playlist->getId());

        self::assertCount(2, $results);
        self::assertSame('Alpha Formation', $results[0]->getTitle());
    }

    public function testFormationRepositoryAddAndRemove(): void
    {
        $playlist = $this->dataset['playlists'][1];
        $formation = (new Formation())
            ->setTitle('Delta Formation')
            ->setVideoId('delta123')
            ->setPublishedAt(new \DateTimeImmutable('2024-04-01'))
            ->setPlaylist($playlist);

        $this->formationRepository->add($formation);
        self::assertNotNull($formation->getId());

        $formationId = $formation->getId();
        $this->formationRepository->remove($formation);
        self::assertNull($this->formationRepository->find($formationId));
    }

    public function testPlaylistRepositoryFindAllOrderByName(): void
    {
        $results = $this->playlistRepository->findAllOrderByName('ASC');

        self::assertSame('Alpha Playlist', $results[0]->getName());
    }

    public function testPlaylistRepositoryFindAllOrderByFormationCount(): void
    {
        $results = $this->playlistRepository->findAllOrderBy('nbformations', 'DESC');

        self::assertSame('Alpha Playlist', $results[0]->getName());
    }

    public function testPlaylistRepositoryFindByContainValue(): void
    {
        $results = $this->playlistRepository->findByContainValue('id', (string) $this->dataset['categories'][1]->getId(), 'categories');

        self::assertCount(1, $results);
        self::assertSame('Beta Playlist', $results[0]->getName());
    }

    public function testCategorieRepositoryFindAllForOnePlaylist(): void
    {
        $playlist = $this->dataset['playlists'][0];
        $results = $this->categorieRepository->findAllForOnePlaylist($playlist->getId());

        self::assertCount(2, $results);
        self::assertSame('Cloud', $results[0]->getName());
    }

    public function testCategorieRepositoryFindOneByNameInsensitive(): void
    {
        $result = $this->categorieRepository->findOneByNameInsensitive('cloud');

        self::assertNotNull($result);
        self::assertSame('Cloud', $result->getName());
    }
}
