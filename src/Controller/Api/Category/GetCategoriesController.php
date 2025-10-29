<?php

namespace App\Controller\Api\Category;

use App\Repository\CategoryRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/get-categories/{id}', methods: ['GET'])]
class GetCategoriesController extends AbstractController
{

    public function __invoke(int $id, CategoryRepository $repo): JsonResponse
    {
        $categories = $repo->findBy(['overCategory' => $id]);
        $variations =
        $datas = array_map(fn($c) => [
            'id' => $c->getId(),
            'name' => $c->getName(),
            'suggestedMental' => $c->getSuggestedMental(),
            'suggestedPhysical' => $c->getSuggestedPhysical(),
        ], $categories);
//        dd($categories, $data);
//        return $this->json('Hello');
        return $this->json($datas);
    }
}