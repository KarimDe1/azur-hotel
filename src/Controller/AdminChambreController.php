<?php

namespace App\Controller;

use App\Entity\Chambre;
use App\Form\ChambreType;
use App\Repository\ChambreRepository;
use App\Repository\ReservationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

#[Route('/admin/chambre')]
final class AdminChambreController extends AbstractController
{
    #[Route(name: 'app_admin_chambre_index', methods: ['GET'])]
    public function index(ChambreRepository $chambreRepository): Response
    {
        return $this->render('admin_chambre/index.html.twig', [
            'chambres' => $chambreRepository->findBy([], ['numero' => 'ASC']),
        ]);
    }

    #[Route('/new', name: 'app_admin_chambre_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
    {
        $chambre = new Chambre();
        $form = $this->createForm(ChambreType::class, $chambre);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $photoFile = $form->get('photo')->getData();

            if ($photoFile) {
                $filename = pathinfo($photoFile->getClientOriginalName(), PATHINFO_FILENAME);
                $originalname = $slugger->slug($filename);
                $newFilename = $originalname.'-'.uniqid().'.'.$photoFile->guessExtension();

                try {
                    $photoFile->move($this->getParameter('photos_directory'), $newFilename);
                } catch (FileException $e) {
                }

                $chambre->setPhotoFilename($newFilename);
            }

            $entityManager->persist($chambre);
            $entityManager->flush();

            $this->addFlash('success', 'Chambre ajoutée.');

            return $this->redirectToRoute('app_admin_chambre_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin_chambre/new.html.twig', [
            'chambre' => $chambre,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_admin_chambre_show', methods: ['GET'])]
    public function show(Chambre $chambre): Response
    {
        return $this->render('admin_chambre/show.html.twig', [
            'chambre' => $chambre,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_admin_chambre_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Chambre $chambre, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
    {
        $form = $this->createForm(ChambreType::class, $chambre);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $photoFile = $form->get('photo')->getData();

            if ($photoFile) {
                $filename = pathinfo($photoFile->getClientOriginalName(), PATHINFO_FILENAME);
                $originalname = $slugger->slug($filename);
                $newFilename = $originalname.'-'.uniqid().'.'.$photoFile->guessExtension();

                try {
                    $photoFile->move($this->getParameter('photos_directory'), $newFilename);
                } catch (FileException $e) {
                }

                $oldFilename = $chambre->getPhotoFilename();
                if ($oldFilename && file_exists($this->getParameter('photos_directory').'/'.$oldFilename)) {
                    unlink($this->getParameter('photos_directory').'/'.$oldFilename);
                }

                $chambre->setPhotoFilename($newFilename);
            }

            $entityManager->flush();

            $this->addFlash('success', 'Chambre modifiée.');

            return $this->redirectToRoute('app_admin_chambre_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin_chambre/edit.html.twig', [
            'chambre' => $chambre,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_admin_chambre_delete', methods: ['POST'])]
    public function delete(Request $request, Chambre $chambre, EntityManagerInterface $entityManager, ReservationRepository $reservationRepository): Response
    {
        if ($this->isCsrfTokenValid('delete'.$chambre->getId(), $request->getPayload()->getString('_token'))) {
            if ($reservationRepository->count(['chambre' => $chambre]) > 0) {
                $this->addFlash('danger', 'Cette chambre a des réservations, elle ne peut pas être supprimée. Mettez-la en maintenance.');

                return $this->redirectToRoute('app_admin_chambre_index', [], Response::HTTP_SEE_OTHER);
            }

            $oldFilename = $chambre->getPhotoFilename();
            if ($oldFilename && file_exists($this->getParameter('photos_directory').'/'.$oldFilename)) {
                unlink($this->getParameter('photos_directory').'/'.$oldFilename);
            }

            $entityManager->remove($chambre);
            $entityManager->flush();

            $this->addFlash('success', 'Chambre supprimée.');
        }

        return $this->redirectToRoute('app_admin_chambre_index', [], Response::HTTP_SEE_OTHER);
    }
}
