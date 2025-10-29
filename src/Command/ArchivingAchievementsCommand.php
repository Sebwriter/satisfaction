<?php

namespace App\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:archive', description: 'Archive achievements')]
class ArchivingAchievementsCommand extends Command
{
    protected function configure() {

    }
    public function execute(InputInterface $input, OutputInterface $output): null
    {
        $output->writeln([
            'Archiving Achievements',
            '======================',
            ''
        ]);

        $output->writeln('Archived achievements : ' . ' '); //TODO

    }
}