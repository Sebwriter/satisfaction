<?php

namespace App\Controller\Web\Category;

use App\Repository\CategoryRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/category', name: 'app_category_index', methods: ['GET'])]
class IndexCategoryController extends AbstractController
{
    public function __invoke(CategoryRepository $categoryRepository): Response
    {
//        dd($categoryRepository->findAll()[0]->getOverCategory()->getName());
        return $this->render('category/homepage.html.twig', [
            'categories' => $categoryRepository->findAll(),
        ]);
    }
}