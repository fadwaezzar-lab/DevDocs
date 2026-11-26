<?php

namespace App\Controller;

use App\Repository\CategoryRepository;
use App\Repository\TagRepository;
use App\Repository\TutorialRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(
        Request $request,
        TutorialRepository $tutorialRepository,
        CategoryRepository $categoryRepository,
        TagRepository $tagRepository
    ): Response {
        $qb = $tutorialRepository->createQueryBuilder('t')
            ->leftJoin('t.category', 'c')
            ->leftJoin('t.tags', 'tag')
            ->addSelect('c', 'tag')
            ->orderBy('t.createdAt', 'DESC');

        $category = $request->query->get('category');
        $tag = $request->query->get('tag');

        if ($category) {
            $qb->andWhere('c.id = :category')
               ->setParameter('category', $category);
        }

        if ($tag) {
            $qb->andWhere('tag.id = :tag')
               ->setParameter('tag', $tag);
        }

        $tutorials = $qb->setMaxResults(6)->getQuery()->getResult();

        return $this->render('home/index.html.twig', [
            'tutorials' => $tutorials,
            'categories' => $categoryRepository->findAll(),
            'tags' => $tagRepository->findAll(),
            'selectedCategory' => $category,
            'selectedTag' => $tag,
        ]);
    }
}
