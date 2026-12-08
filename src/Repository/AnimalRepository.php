<?php

namespace App\Repository;

use App\Entity\Animal;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Animal>
 */
class AnimalRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Animal::class);
    }

   
    public function rechercher(?string $motCle): array
    {
        $requete = $this->createQueryBuilder('a')       // a = animal
            ->leftJoin('a.categorie', 'c')              // c = sa catégorie (jointure)
            ->addSelect('c')
            ->orderBy('a.id', 'DESC');                  // les plus récents d'abord

        if ($motCle) {
            $requete
                ->andWhere('a.nom LIKE :mot OR c.nom LIKE :mot')
                ->setParameter('mot', '%' . $motCle . '%');
        }

        return $requete->getQuery()->getResult();
    }
}