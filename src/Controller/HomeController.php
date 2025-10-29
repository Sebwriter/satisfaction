<?php

namespace App\Controller;

use App\Entity\Achievement;
use App\Entity\User;
use App\Form\AchievementType;
use App\Service\ArchivingAchievementsService;
use App\Service\GetVariationsService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(Request $request, EntityManagerInterface $entityManager, GetVariationsService $service, ArchivingAchievementsService $s): Response
    {
$user = $this->getUser();

$s->archivingAchievements();

        $achievement = new Achievement();
        $form = $this->createForm(AchievementType::class, $achievement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $achievement->setUser($user);
            $achievement->setEffectiveAt(new \DateTime());
            $entityManager->persist($achievement);
            $entityManager->flush();

            return $this->redirectToRoute('app_home', [], Response::HTTP_SEE_OTHER);
        }

        $achievements = $entityManager->getRepository(Achievement::class)->findBy(['user' => $user]);
        usort($achievements, function (Achievement $a, Achievement $b) {
            return  $b->isEffective() - $a->isEffective();
        });


        return $this->render('home/homepage.html.twig', [
            'controller_name' => 'HomeController',
            'form' => $form,
            'user' => $user,
            'achievements' => $achievements,
            'variations' => $service->getVariations()
        ]);
    }
}
