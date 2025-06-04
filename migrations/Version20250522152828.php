<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250522152828 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE achievement ADD is_effective TINYINT(1) NOT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE category CHANGE suggested_mental suggested_mental INT NOT NULL, CHANGE suggested_physical suggested_physical INT NOT NULL
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE category CHANGE suggested_mental suggested_mental INT DEFAULT NULL, CHANGE suggested_physical suggested_physical INT DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE achievement DROP is_effective
        SQL);
    }
}
