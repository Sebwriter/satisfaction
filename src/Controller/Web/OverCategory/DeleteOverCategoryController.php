<?php

namespace App\Controller\Web\OverCategory;

use App\Entity\OverCategory;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/domain/{id}', name: 'app_over_category_delete', methods: ['POST'])]
class DeleteOverCategoryController extends AbstractController
{
    public function __invoke(Request $request, OverCategory $overCategory, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$overCategory->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($overCategory);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_over_category_index', [], Response::HTTP_SEE_OTHER);
    }
}