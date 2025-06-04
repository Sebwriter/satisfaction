<?php

namespace App\Controller\Web\OverCategory;

use App\Entity\OverCategory;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/domain/{id}', name: 'app_over_category_show', methods: ['GET'])]
class ShowOverCategoryController extends AbstractController
{
    public function __invoke(OverCategory $overCategory): Response
    {
        return $this->render('over_category/show.html.twig', [
            'over_category' => $overCategory,
        ]);
    }
}