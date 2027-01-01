<?php

namespace App\Controller;

use App\Entity\Chambre;
use App\Repository\CategorieRepository;
use App\Repository\ChambreRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ChambreController extends AbstractController
{
    #[Route('/chambres', name: 'app_chambres', methods: ['GET'])]
    public function index(Request $request, ChambreRepository $chambreRepository, CategorieRepository $categorieRepository): Response
    {
        $categorie = $request->query->getInt('categorie');
        $capacite = $request->query->getInt('capacite');
        $prixMax = (float) $request->query->get('prixMax', 0);

        $chambres = $chambreRepository->rechercher($categorie, $capacite, $prixMax);

        return $this->render('chambre/index.html.twig', [
            'chambres' => $chambres,
            'categories' => $categorieRepository->findAll(),
        ]);
    }

    #[Route('/chambres/{id}', name: 'app_chambre_show', methods: ['GET'])]
    public function show(Chambre $chambre): Response
    {
        return $this->render('chambre/show.html.twig', [
            'chambre' => $chambre,
        ]);
    }
}
