<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261229111844 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE emprunt (id INT AUTO_INCREMENT NOT NULL, date_emprunt DATE NOT NULL, date_retour_prevue DATE NOT NULL, date_retour DATE DEFAULT NULL, materiel_actif INT GENERATED ALWAYS AS (IF(date_retour IS NULL, materiel_id, NULL)) STORED, materiel_id INT NOT NULL, emprunteur_id INT NOT NULL, UNIQUE INDEX UNIQ_364071D7DA5887B6 (materiel_actif), INDEX IDX_364071D716880AAF (materiel_id), INDEX IDX_364071D7F0840037 (emprunteur_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE emprunteur (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, prenom VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE etiquette (id INT AUTO_INCREMENT NOT NULL, libelle VARCHAR(40) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE materiel_etiquette (materiel_id INT NOT NULL, etiquette_id INT NOT NULL, INDEX IDX_259638C516880AAF (materiel_id), INDEX IDX_259638C57BD2EA57 (etiquette_id), PRIMARY KEY (materiel_id, etiquette_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE emprunt ADD CONSTRAINT FK_364071D716880AAF FOREIGN KEY (materiel_id) REFERENCES materiel (id)');
        $this->addSql('ALTER TABLE emprunt ADD CONSTRAINT FK_364071D7F0840037 FOREIGN KEY (emprunteur_id) REFERENCES emprunteur (id)');
        $this->addSql('ALTER TABLE materiel_etiquette ADD CONSTRAINT FK_259638C516880AAF FOREIGN KEY (materiel_id) REFERENCES materiel (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE materiel_etiquette ADD CONSTRAINT FK_259638C57BD2EA57 FOREIGN KEY (etiquette_id) REFERENCES etiquette (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE emprunt DROP FOREIGN KEY FK_364071D716880AAF');
        $this->addSql('ALTER TABLE emprunt DROP FOREIGN KEY FK_364071D7F0840037');
        $this->addSql('ALTER TABLE materiel_etiquette DROP FOREIGN KEY FK_259638C516880AAF');
        $this->addSql('ALTER TABLE materiel_etiquette DROP FOREIGN KEY FK_259638C57BD2EA57');
        $this->addSql('DROP TABLE emprunt');
        $this->addSql('DROP TABLE emprunteur');
        $this->addSql('DROP TABLE etiquette');
        $this->addSql('DROP TABLE materiel_etiquette');
    }
}
