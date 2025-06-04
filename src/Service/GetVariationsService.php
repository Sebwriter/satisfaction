<?php

namespace App\Service;

use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class GetVariationsService extends AbstractController
{
    private $difficulties = [[2, 5], [3,6], [4, 7]];
    public function getVariations(): array
    {
        $achievements = $this->getUser()->getAchievements();
        $difficulty = $this->getUser()->getDifficulty();
        if(!$difficulty) {
            $difficulty = 0;
        }

        $variations = ["mentalGauge" => 0, "physicalGauge" => 0];
        foreach ($achievements as $achievement) {
            if($achievement->isEffective()) {
                $variations["mentalGauge"] += $achievement->getMentalPoints();
                $variations["physicalGauge"] += $achievement->getPhysicalPoints();
            }
        }

        $variations = $this->getStatusVariations($variations, $difficulty);
        return $variations;
    }

    private function getStatusVariations(array $variations, int $difficulty): array
    {

        $difficulties = $this->difficulties[$difficulty];
        $loseLevel = $difficulties[0];
        $winLevel = $difficulties[1];
        $variations['mental'] = 0;
        $variations['physical'] = 0;

        if($variations['mentalGauge'] < $loseLevel) {
            $variations['mental'] += -1;
        } else if($variations['mentalGauge'] >= $winLevel) {
            $variations['mental'] += 1;
        }

        if($variations['physicalGauge'] < $loseLevel) {
            $variations['physical'] += -1;
        } else if($variations['physicalGauge'] >= $winLevel) {
            $variations['physical'] += 1;
        }
//        dd($variations);
        return $variations;
    }
}