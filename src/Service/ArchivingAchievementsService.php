<?php

namespace App\Service;

use App\Repository\AchievementRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class ArchivingAchievementsService extends AbstractController
{
    public function __construct(private AchievementRepository $repo)
    {

    }

    public function archivingAchievements(): int
    {
        $achievements = $this->repo->findBy(['isEffective' => true]);
//        dd($achievements);
        return count($achievements);

    }
}