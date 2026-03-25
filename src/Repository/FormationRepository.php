<?php

namespace App\Repository;

use App\Entity\Formation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use InvalidArgumentException;

/**
 * @extends ServiceEntityRepository<Formation>
 */
class FormationRepository extends ServiceEntityRepository
{
    private const DEFAULT_SORT_FIELD = 'publishedAt';
    private const SORT_ASC = 'ASC';
    private const SORT_DESC = 'DESC';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Formation::class);
    }

    public function add(Formation $entity): void
    {
        $em = $this->getEntityManager();
        $em->persist($entity);
        $em->flush();
    }

    public function remove(Formation $entity): void
    {
        $em = $this->getEntityManager();
        $em->remove($entity);
        $em->flush();
    }

    private function normalizeOrderDirection(string $direction): string
    {
        $direction = strtoupper($direction);
        return in_array($direction, [self::SORT_ASC, self::SORT_DESC], true)
            ? $direction
            : self::SORT_ASC;
    }

    public function findAllOrderBy(string $champ, string $ordre, ?string $table = null): array
    {
        $direction = $this->normalizeOrderDirection($ordre);

        $qb = $this->createQueryBuilder('f');
        if ($table !== null && $table !== '') {
            $qb->join('f.' . $table, 't')
               ->orderBy('t.' . $champ, $direction);
        } else {
            $qb->orderBy('f.' . $champ, $direction);
        }

        return $qb->getQuery()->getResult();
    }

    public function findByContainValue(string $champ, string $valeur, ?string $table = null): array
    {
        if ($valeur === '') {
            return $this->findAll();
        }

        $qb = $this->createQueryBuilder('f');

        if ($table !== null && $table !== '') {
            $qb->join('f.' . $table, 't')
               ->where('t.' . $champ . ' LIKE :valeur');
        } else {
            $qb->where('f.' . $champ . ' LIKE :valeur');
        }

        return $qb
            ->setParameter('valeur', '%' . $valeur . '%')
            ->orderBy('f.' . self::DEFAULT_SORT_FIELD, self::SORT_DESC)
            ->getQuery()
            ->getResult();
    }

    public function findAllLasted(int $nb): array
    {
        if ($nb < 1) {
            throw new InvalidArgumentException('Le nombre de résultats doit être supérieur à 0.');
        }

        return $this->createQueryBuilder('f')
            ->orderBy('f.' . self::DEFAULT_SORT_FIELD, self::SORT_DESC)
            ->setMaxResults($nb)
            ->getQuery()
            ->getResult();
    }

    public function findAllForOnePlaylist(int $idPlaylist): array
    {
        return $this->createQueryBuilder('f')
            ->join('f.playlist', 'p')
            ->where('p.id = :id')
            ->setParameter('id', $idPlaylist)
            ->orderBy('f.' . self::DEFAULT_SORT_FIELD, self::SORT_ASC)
            ->getQuery()
            ->getResult();
    }
}