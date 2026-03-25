<?php

namespace App\Tests\Support;

use App\Entity\Categorie;
use App\Entity\Formation;
use App\Entity\Playlist;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;

trait DatabaseTestTrait
{
    protected function resetDatabase(EntityManagerInterface $entityManager): void
    {
        $metadata = $entityManager->getMetadataFactory()->getAllMetadata();
        $schemaTool = new SchemaTool($entityManager);

        if ($metadata !== []) {
            $schemaTool->dropSchema($metadata);
            $schemaTool->createSchema($metadata);
        }
    }

    protected function loadDefaultDataset(EntityManagerInterface $entityManager): array
    {
        $playlistAlpha = (new Playlist())
            ->setName('Alpha Playlist')
            ->setDescription('Playlist alpha');

        $playlistBeta = (new Playlist())
            ->setName('Beta Playlist')
            ->setDescription('Playlist beta');

        $categorieCloud = (new Categorie())->setName('Cloud');
        $categorieDev = (new Categorie())->setName('Developpement');
        $categorieData = (new Categorie())->setName('Data');

        $formationAlpha = (new Formation())
            ->setTitle('Alpha Formation')
            ->setDescription('Description alpha')
            ->setVideoId('alpha123')
            ->setPublishedAt(new \DateTimeImmutable('2024-01-15'))
            ->setPlaylist($playlistAlpha)
            ->addCategory($categorieCloud);

        $formationBeta = (new Formation())
            ->setTitle('Beta Formation')
            ->setDescription('Description beta')
            ->setVideoId('beta123')
            ->setPublishedAt(new \DateTimeImmutable('2024-02-20'))
            ->setPlaylist($playlistBeta)
            ->addCategory($categorieDev);

        $formationGamma = (new Formation())
            ->setTitle('Gamma Formation')
            ->setDescription('Description gamma')
            ->setVideoId('gamma123')
            ->setPublishedAt(new \DateTimeImmutable('2024-03-10'))
            ->setPlaylist($playlistAlpha)
            ->addCategory($categorieCloud)
            ->addCategory($categorieData);

        foreach ([
            $playlistAlpha,
            $playlistBeta,
            $categorieCloud,
            $categorieDev,
            $categorieData,
            $formationAlpha,
            $formationBeta,
            $formationGamma,
        ] as $entity) {
            $entityManager->persist($entity);
        }

        $entityManager->flush();

        return [
            'playlists' => [$playlistAlpha, $playlistBeta],
            'categories' => [$categorieCloud, $categorieDev, $categorieData],
            'formations' => [$formationAlpha, $formationBeta, $formationGamma],
        ];
    }
}
