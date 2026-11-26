<?php

namespace App\Controller;

use App\Entity\Category;
use App\Entity\Tag;
use App\Repository\CategoryRepository;
use App\Repository\TagRepository;
use App\Repository\TutorialRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin')]
final class TaxonomyController extends AbstractController
{
    #[Route('/categories-tags', name: 'app_admin_taxonomy', methods: ['GET', 'POST'])]
    public function index(
        Request $request,
        EntityManagerInterface $em,
        CategoryRepository $categoryRepository,
        TagRepository $tagRepository
    ): Response {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        if ($request->isMethod('POST')) {
            if (!$this->isCsrfTokenValid('taxonomy', $request->request->get('_token'))) {
                throw $this->createAccessDeniedException('Invalid CSRF token.');
            }

            $type = $request->request->get('type');
            $name = trim((string) $request->request->get('name'));
            $description = trim((string) $request->request->get('description'));

            if ($name !== '') {
                if ($type === 'category') {
                    $item = new Category();
                    $item->setName($name);
                    $item->setDescription($description ?: null);
                    $em->persist($item);
                } elseif ($type === 'tag') {
                    $item = new Tag();
                    $item->setName($name);
                    $em->persist($item);
                }

                if (isset($item)) {
                    $em->flush();
                    $this->addFlash('success', ucfirst($type) . ' added successfully.');
                }
            }

            return $this->redirectToRoute('app_admin_taxonomy');
        }

        return $this->render('admin/taxonomy.html.twig', [
            'categories' => $categoryRepository->findAll(),
            'tags' => $tagRepository->findAll(),
        ]);
    }

    #[Route('/category/{id}/delete', name: 'app_admin_category_delete', methods: ['POST'])]
    public function deleteCategory(
        Category $category,
        Request $request,
        EntityManagerInterface $em,
        TutorialRepository $tutorialRepository
    ): Response {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        if (!$this->isCsrfTokenValid('delete-category-' . $category->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }

        $usageCount = $tutorialRepository->createQueryBuilder('t')
            ->select('COUNT(t.id)')
            ->andWhere('t.category = :category')
            ->setParameter('category', $category)
            ->getQuery()->getSingleScalarResult();

        if ((int) $usageCount > 0) {
            $this->addFlash('danger', 'You cannot delete a category that still has tutorials.');
        } else {
            $em->remove($category);
            $em->flush();
            $this->addFlash('success', 'Category deleted.');
        }

        return $this->redirectToRoute('app_admin_taxonomy');
    }

    #[Route('/tag/{id}/delete', name: 'app_admin_tag_delete', methods: ['POST'])]
    public function deleteTag(
        Tag $tag,
        Request $request,
        EntityManagerInterface $em,
        TutorialRepository $tutorialRepository
    ): Response {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        if (!$this->isCsrfTokenValid('delete-tag-' . $tag->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }

        $usageCount = $tutorialRepository->createQueryBuilder('t')
            ->select('COUNT(t.id)')
            ->andWhere(':tag MEMBER OF t.tags')
            ->setParameter('tag', $tag)
            ->getQuery()->getSingleScalarResult();

        if ((int) $usageCount > 0) {
            $this->addFlash('danger', 'You cannot delete a tag that is still used by tutorials.');
        } else {
            $em->remove($tag);
            $em->flush();
            $this->addFlash('success', 'Tag deleted.');
        }

        return $this->redirectToRoute('app_admin_taxonomy');
    }
}
