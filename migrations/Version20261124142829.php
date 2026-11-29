<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261124142829 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE board_game (id INT AUTO_INCREMENT NOT NULL, game_name VARCHAR(50) NOT NULL, game_description LONGTEXT NOT NULL, add_at DATETIME NOT NULL, min_players SMALLINT NOT NULL, max_players SMALLINT NOT NULL, average_duration SMALLINT NOT NULL, min_age SMALLINT NOT NULL, category_id INT NOT NULL, INDEX IDX_F9BD68AF12469DE2 (category_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE category (id INT AUTO_INCREMENT NOT NULL, category_name VARCHAR(50) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE party_game (id INT AUTO_INCREMENT NOT NULL, party_name VARCHAR(100) NOT NULL, party_description LONGTEXT NOT NULL, party_date DATETIME NOT NULL, capacity INT NOT NULL, board_game_id INT NOT NULL, INDEX IDX_3C88F05FAC91F10A (board_game_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE reservation (id INT AUTO_INCREMENT NOT NULL, reservation_date DATETIME NOT NULL, user_id INT NOT NULL, party_game_id INT NOT NULL, UNIQUE INDEX uniq_reservation_user_party (user_id, party_game_id), INDEX IDX_42C84955A76ED395 (user_id), INDEX IDX_42C84955F67E462E (party_game_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, last_name VARCHAR(50) NOT NULL, first_name VARCHAR(50) NOT NULL, email VARCHAR(100) NOT NULL, password VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, roles JSON NOT NULL, UNIQUE INDEX UNIQ_8D93D649E7927C74 (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE board_game ADD CONSTRAINT FK_F9BD68AF12469DE2 FOREIGN KEY (category_id) REFERENCES category (id)');
        $this->addSql('ALTER TABLE party_game ADD CONSTRAINT FK_3C88F05FAC91F10A FOREIGN KEY (board_game_id) REFERENCES board_game (id)');
        $this->addSql('ALTER TABLE reservation ADD CONSTRAINT FK_42C84955A76ED395 FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE reservation ADD CONSTRAINT FK_42C84955F67E462E FOREIGN KEY (party_game_id) REFERENCES party_game (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE board_game DROP FOREIGN KEY FK_F9BD68AF12469DE2');
        $this->addSql('ALTER TABLE party_game DROP FOREIGN KEY FK_3C88F05FAC91F10A');
        $this->addSql('ALTER TABLE reservation DROP FOREIGN KEY FK_42C84955A76ED395');
        $this->addSql('ALTER TABLE reservation DROP FOREIGN KEY FK_42C84955F67E462E');
        $this->addSql('DROP TABLE board_game');
        $this->addSql('DROP TABLE category');
        $this->addSql('DROP TABLE party_game');
        $this->addSql('DROP TABLE reservation');
        $this->addSql('DROP TABLE user');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
