<?php

namespace App\Controller;

use App\Entity\Tutorial;
use App\Entity\Comment;
use App\Form\TutorialType;
use App\Form\CommentType;
use App\Repository\TutorialRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class TutorialController extends AbstractController
{
    #[Route('/tutorial/new', name: 'app_tutorial_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_USER')]
    public function create(Request $request, EntityManagerInterface $entityManager): Response
    {
        $tutorial = new Tutorial();
        $form = $this->createForm(TutorialType::class, $tutorial);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $tutorial->setAuthor($this->getUser());
            $tutorial->setCreatedAt(new \DateTimeImmutable());

            $entityManager->persist($tutorial);
            $entityManager->flush();

            $this->addFlash('success', 'Tutorial published successfully!');

            return $this->redirectToRoute('app_tutorial_show', [
                'slug' => $tutorial->getSlug(),
            ]);
        }

        return $this->render('tutorial/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/tutorial/{slug}/edit', name: 'app_tutorial_edit', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_USER')]
    public function edit(
        string $slug,
        Request $request,
        TutorialRepository $tutorialRepository,
        EntityManagerInterface $entityManager
    ): Response {
        $tutorial = $tutorialRepository->findOneBy(['slug' => $slug]);

        if (!$tutorial) {
            throw $this->createNotFoundException('Tutorial not found');
        }

        $this->denyAccessUnlessGranted('EDIT', $tutorial);

        $form = $this->createForm(TutorialType::class, $tutorial);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Tutorial updated successfully!');

            return $this->redirectToRoute('app_tutorial_show', [
                'slug' => $tutorial->getSlug(),
            ]);
        }

        return $this->render('tutorial/edit.html.twig', [
            'form' => $form,
            'tutorial' => $tutorial,
        ]);
    }

    #[Route('/tutorial/{slug}/delete', name: 'app_tutorial_delete', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function delete(
        string $slug,
        Request $request,
        TutorialRepository $tutorialRepository,
        EntityManagerInterface $entityManager
    ): Response {
        $tutorial = $tutorialRepository->findOneBy(['slug' => $slug]);

        if (!$tutorial) {
            throw $this->createNotFoundException('Tutorial not found');
        }

        $this->denyAccessUnlessGranted('DELETE', $tutorial);

        if (!$this->isCsrfTokenValid(
            'delete' . $tutorial->getId(),
            $request->request->get('_token')
        )) {
            throw $this->createAccessDeniedException('Invalid security token.');
        }

        foreach ($tutorial->getComments() as $comment) {
            $entityManager->remove($comment);
        }

        $entityManager->remove($tutorial);
        $entityManager->flush();

        $this->addFlash('success', 'Tutorial deleted successfully!');

        return $this->redirectToRoute('app_home');
    }

    #[Route('/tutorial/{slug}/comment', name: 'app_tutorial_comment', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function comment(
        string $slug,
        Request $request,
        TutorialRepository $tutorialRepository,
        EntityManagerInterface $entityManager
    ): Response {
        $tutorial = $tutorialRepository->findOneBy(['slug' => $slug]);

        if (!$tutorial) {
            throw $this->createNotFoundException('Tutorial not found');
        }

        $comment = new Comment();
        $form = $this->createForm(CommentType::class, $comment);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $comment->setAuthor($this->getUser());
            $comment->setTutorial($tutorial);
            $comment->setCreatedAt(new \DateTimeImmutable());

            $entityManager->persist($comment);
            $entityManager->flush();

            $this->addFlash('success', 'Comment published successfully!');
        }

        return $this->redirectToRoute('app_tutorial_show', [
            'slug' => $slug,
        ]);
    }

    #[Route('/tutorial/{slug}', name: 'app_tutorial_show', methods: ['GET'])]
    public function show(
        string $slug,
        TutorialRepository $tutorialRepository
    ): Response {
        $tutorial = $tutorialRepository->findOneBy(['slug' => $slug]);

        if (!$tutorial) {
            throw $this->createNotFoundException('Tutorial not found');
        }

        $comment = new Comment();
        $commentForm = $this->createForm(CommentType::class, $comment);

        return $this->render('tutorial/show.html.twig', [
            'tutorial' => $tutorial,
            'commentForm' => $commentForm->createView(),
        ]);
    }
}
