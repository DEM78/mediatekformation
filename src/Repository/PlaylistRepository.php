<?php

namespace App\Repository;

use App\Entity\Playlist;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Playlist>
 */
class PlaylistRepository extends ServiceEntityRepository
{
    private const P_ID = 'p.id';
    private const P_NAME = 'p.name';
    private const P_FORMATIONS = 'p.formations';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Playlist::class);
    }

    public function add(Playlist $entity): void
    {
        $em = $this->getEntityManager();
        $em->persist($entity);
        $em->flush();
    }

    public function remove(Playlist $entity): void
    {
        $em = $this->getEntityManager();
        $em->remove($entity);
        $em->flush();
    }

    /**
     * Retourne toutes les playlists triées selon le champ demandé.
     *
     * @return Playlist[]
     */
    public function findAllOrderBy($champ, $ordre): array
    {
        $qb = $this->createQueryBuilder('p')
            ->leftJoin(self::P_FORMATIONS, 'f')
            ->groupBy(self::P_ID);

        if ($champ === 'nbformations') {
            $qb->orderBy('COUNT(f.id)', $ordre);
        } else {
            $qb->orderBy('p.' . $champ, $ordre);
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * @return Playlist[]
     */
    public function findAllOrderByName($ordre): array
    {
        return $this->findAllOrderBy('name', $ordre);
    }

    /**
     * Enregistrements dont un champ contient une valeur
     * ou tous les enregistrements si la valeur est vide.
     *
     * @return Playlist[]
     */
    public function findByContainValue($champ, $valeur, $table = ''): array
    {
        if ($valeur === '') {
            return $this->findAllOrderByName('ASC');
        }

        $qb = $this->createQueryBuilder('p')
            ->leftJoin(self::P_FORMATIONS, 'f');

        if ($table === '') {
            $qb->where('p.' . $champ . ' LIKE :valeur');
        } else {
            $qb->leftJoin('f.categories', 'c')
                ->where('c.' . $champ . ' LIKE :valeur');
        }

        return $qb->setParameter('valeur', '%' . $valeur . '%')
            ->groupBy(self::P_ID)
            ->orderBy(self::P_NAME, 'ASC')
            ->getQuery()
            ->getResult();
    }
}
