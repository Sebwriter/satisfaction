<?php

namespace App\Controller\Web\Category;

use App\Entity\Category;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/category/{id}', name: 'app_category_show', methods: ['GET'])]
class ShowCategoryController extends AbstractController
{
    public function __invoke(Category $category): Response
    {
        return $this->render('category/show.html.twig', [
            'category' => $category,
        ]);
    }
}