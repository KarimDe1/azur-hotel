<?php

namespace App\Repository;

use App\Entity\Chambre;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ChambreRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Chambre::class);
    }

    public function rechercher(?int $categorie, ?int $capacite, ?float $prixMax): array
    {
        $query = $this->createQueryBuilder('c')
            ->where('c.statut = :statut')
            ->setParameter('statut', 'disponible');

        if ($categorie) {
            $query->andWhere('c.categorie = :categorie')
                ->setParameter('categorie', $categorie);
        }

        if ($capacite) {
            $query->andWhere('c.capacite >= :capacite')
                ->setParameter('capacite', $capacite);
        }

        if ($prixMax) {
            $query->andWhere('c.prix <= :prixMax')
                ->setParameter('prixMax', $prixMax);
        }

        return $query->orderBy('c.prix', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
