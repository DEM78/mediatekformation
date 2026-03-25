<?php

namespace App\Tests\Unit;

use App\Entity\Formation;
use PHPUnit\Framework\TestCase;

class FormationTest extends TestCase
{
    public function testGetPublishedAtStringReturnsFormattedDate(): void
    {
        $formation = (new Formation())->setPublishedAt(new \DateTimeImmutable('2024-05-21'));

        self::assertSame('21/05/2024', $formation->getPublishedAtString());
    }

    public function testGetPublishedAtStringReturnsEmptyStringWhenDateIsMissing(): void
    {
        self::assertSame('', (new Formation())->getPublishedAtString());
    }
}
