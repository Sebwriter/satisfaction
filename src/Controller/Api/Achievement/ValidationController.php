<?php

namespace App\Controller\Api\Achievement;

use App\Repository\AchievementRepository;
use App\Service\GetVariationsService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/achievement-validation', name:"api_achievement_validation", methods: ['POST'])]
class ValidationController extends AbstractController
{
    public function __invoke(Request $request, AchievementRepository $repo, EntityManagerInterface $entityManager, GetVariationsService $service): JsonResponse
    {
        $data=json_decode($request->getContent(), true);
        $achievement = $repo->find($data['id']);
        $achievement->setIsEffective($data['validation']);
        $achievement->setEffectiveAt(new \DateTime($data['effectiveAt']));
        $entityManager->flush();
        return new JsonResponse([
            "isEffective" => $achievement->isEffective(),
            "variations" => $service->getVariations()
        ]);
    }
}