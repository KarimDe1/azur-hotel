<?php

namespace App\Controller;

use App\Entity\Service;
use App\Form\ServiceType;
use App\Repository\ServiceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

#[Route('/admin/service')]
final class AdminServiceController extends AbstractController
{
    #[Route(name: 'app_admin_service_index', methods: ['GET'])]
    public function index(ServiceRepository $serviceRepository): Response
    {
        return $this->render('admin_service/index.html.twig', [
            'services' => $serviceRepository->findBy([], ['nom' => 'ASC']),
        ]);
    }

    #[Route('/new', name: 'app_admin_service_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
    {
        $service = new Service();
        $form = $this->createForm(ServiceType::class, $service);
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

                $service->setPhotoFilename($newFilename);
            }

            $entityManager->persist($service);
            $entityManager->flush();

            $this->addFlash('success', 'Service ajouté.');

            return $this->redirectToRoute('app_admin_service_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin_service/new.html.twig', [
            'service' => $service,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_admin_service_show', methods: ['GET'])]
    public function show(Service $service): Response
    {
        return $this->render('admin_service/show.html.twig', [
            'service' => $service,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_admin_service_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Service $service, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
    {
        $form = $this->createForm(ServiceType::class, $service);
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

                $oldFilename = $service->getPhotoFilename();
                if ($oldFilename && file_exists($this->getParameter('photos_directory').'/'.$oldFilename)) {
                    unlink($this->getParameter('photos_directory').'/'.$oldFilename);
                }

                $service->setPhotoFilename($newFilename);
            }

            $entityManager->flush();

            $this->addFlash('success', 'Service modifié.');

            return $this->redirectToRoute('app_admin_service_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin_service/edit.html.twig', [
            'service' => $service,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_admin_service_delete', methods: ['POST'])]
    public function delete(Request $request, Service $service, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$service->getId(), $request->getPayload()->getString('_token'))) {
            $oldFilename = $service->getPhotoFilename();
            if ($oldFilename && file_exists($this->getParameter('photos_directory').'/'.$oldFilename)) {
                unlink($this->getParameter('photos_directory').'/'.$oldFilename);
            }

            $entityManager->remove($service);
            $entityManager->flush();

            $this->addFlash('success', 'Service supprimé.');
        }

        return $this->redirectToRoute('app_admin_service_index', [], Response::HTTP_SEE_OTHER);
    }
}
