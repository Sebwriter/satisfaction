<?php

namespace App\Controller\Web\OverCategory;

use App\Entity\OverCategory;
use App\Form\OverCategoryType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/domain/{id}/edit', name: 'app_over_category_edit', methods: ['GET', 'POST'])]
class EditOverCategoryController extends AbstractController
{
    public function __invoke(Request $request, OverCategory $overCategory, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(OverCategoryType::class, $overCategory);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_over_category_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('over_category/edit.html.twig', [
            'over_category' => $overCategory,
            'form' => $form,
        ]);
    }
}