<?php

namespace App\Controller\Web\OverCategory;


use App\Repository\OverCategoryRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/domain', name: 'app_over_category_index', methods: ['GET'])]
class IndexOverCategoryController extends AbstractController
{
    public function __invoke(OverCategoryRepository $overCategoryRepository): Response
    {
        return $this->render('over_category/homepage.html.twig', [
            'over_categories' => $overCategoryRepository->findAll(),
        ]);
    }
}