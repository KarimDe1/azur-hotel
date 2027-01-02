<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/client')]
final class AdminClientController extends AbstractController
{
    #[Route(name: 'app_admin_client_index', methods: ['GET'])]
    public function index(UserRepository $userRepository): Response
    {
        return $this->render('admin_client/index.html.twig', [
            'clients' => $userRepository->findClients(),
        ]);
    }

    #[Route('/{id}', name: 'app_admin_client_show', methods: ['GET'])]
    public function show(User $client): Response
    {
        return $this->render('admin_client/show.html.twig', [
            'client' => $client,
        ]);
    }

    #[Route('/{id}/bloquer', name: 'app_admin_client_bloquer', methods: ['POST'])]
    public function bloquer(Request $request, User $client, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('bloquer'.$client->getId(), $request->getPayload()->getString('_token'))) {
            if (in_array('ROLE_ADMIN', $client->getRoles())) {
                $this->addFlash('danger', 'Un compte administrateur ne peut pas être bloqué.');
            } else {
                $client->setActif(!$client->isActif());
                $entityManager->flush();

                $this->addFlash('success', $client->isActif() ? 'Compte débloqué.' : 'Compte bloqué.');
            }
        }

        return $this->redirectToRoute('app_admin_client_index', [], Response::HTTP_SEE_OTHER);
    }
}
