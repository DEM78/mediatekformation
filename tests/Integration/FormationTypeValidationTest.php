<?php

namespace App\Tests\Integration;

use App\Entity\Formation;
use App\Form\FormationType;
use App\Tests\Support\DatabaseTestTrait;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Form\FormFactoryInterface;
use Doctrine\ORM\EntityManagerInterface;

class FormationTypeValidationTest extends KernelTestCase
{
    use DatabaseTestTrait;

    private EntityManagerInterface $entityManager;
    private FormFactoryInterface $formFactory;
    private array $dataset;

    protected function setUp(): void
    {
        self::bootKernel();
        $container = static::getContainer();
        $this->entityManager = $container->get(EntityManagerInterface::class);
        $this->formFactory = $container->get('form.factory');

        $this->resetDatabase($this->entityManager);
        $this->dataset = $this->loadDefaultDataset($this->entityManager);
    }

    public function testAddFormationRejectsFutureDate(): void
    {
        $playlist = $this->dataset['playlists'][0];
        $categorie = $this->dataset['categories'][0];

        $form = $this->formFactory->create(FormationType::class, new Formation());
        $form->submit([
            'title' => 'Nouvelle formation',
            'description' => 'Description',
            'videoId' => 'future001',
            'publishedAt' => (new \DateTimeImmutable('+1 day'))->format('Y-m-d'),
            'playlist' => $playlist->getId(),
            'categories' => [$categorie->getId()],
        ]);

        self::assertTrue($form->isSubmitted());
        self::assertFalse($form->isValid());
    }

    public function testEditFormationRejectsFutureDate(): void
    {
        $formation = $this->dataset['formations'][0];
        $playlist = $this->dataset['playlists'][0];
        $categorie = $this->dataset['categories'][0];

        $form = $this->formFactory->create(FormationType::class, $formation);
        $form->submit([
            'title' => $formation->getTitle(),
            'description' => $formation->getDescription(),
            'videoId' => $formation->getVideoId(),
            'publishedAt' => (new \DateTimeImmutable('+2 day'))->format('Y-m-d'),
            'playlist' => $playlist->getId(),
            'categories' => [$categorie->getId()],
        ]);

        self::assertTrue($form->isSubmitted());
        self::assertFalse($form->isValid());
    }
}
