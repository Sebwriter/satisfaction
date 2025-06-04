<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250514135607 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE category ADD over_category_id INT NOT NULL, CHANGE suggested_mental suggested_mental INT DEFAULT NULL, CHANGE suggested_physical suggested_physical INT DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE category ADD CONSTRAINT FK_64C19C19A4E6E4E FOREIGN KEY (over_category_id) REFERENCES over_category (id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_64C19C19A4E6E4E ON category (over_category_id)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE category DROP FOREIGN KEY FK_64C19C19A4E6E4E
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_64C19C19A4E6E4E ON category
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE category DROP over_category_id, CHANGE suggested_mental suggested_mental INT NOT NULL, CHANGE suggested_physical suggested_physical INT NOT NULL
        SQL);
    }
}
