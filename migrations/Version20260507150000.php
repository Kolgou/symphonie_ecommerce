<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260507150000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Replace stale sweatshirt image paths with the real image files shipped in public/images.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql("UPDATE sweatshirt SET image_path = CASE image_path
            WHEN 'images/blackbelt.svg' THEN 'images/1.jpeg'
            WHEN 'images/bluebelt.svg' THEN 'images/2.jpeg'
            WHEN 'images/street.svg' THEN 'images/3.jpeg'
            WHEN 'images/pokeball.svg' THEN 'images/4.jpeg'
            WHEN 'images/pinklady.svg' THEN 'images/5.jpeg'
            WHEN 'images/snow.svg' THEN 'images/6.jpeg'
            WHEN 'images/greyback.svg' THEN 'images/7.jpeg'
            WHEN 'images/bluecloud.svg' THEN 'images/8.jpeg'
            WHEN 'images/borninusa.svg' THEN 'images/9.jpeg'
            WHEN 'images/greenschool.svg' THEN 'images/10.jpeg'
            ELSE image_path
        END");
    }

    public function down(Schema $schema): void
    {
        $this->addSql("UPDATE sweatshirt SET image_path = CASE image_path
            WHEN 'images/1.jpeg' THEN 'images/blackbelt.svg'
            WHEN 'images/2.jpeg' THEN 'images/bluebelt.svg'
            WHEN 'images/3.jpeg' THEN 'images/street.svg'
            WHEN 'images/4.jpeg' THEN 'images/pokeball.svg'
            WHEN 'images/5.jpeg' THEN 'images/pinklady.svg'
            WHEN 'images/6.jpeg' THEN 'images/snow.svg'
            WHEN 'images/7.jpeg' THEN 'images/greyback.svg'
            WHEN 'images/8.jpeg' THEN 'images/bluecloud.svg'
            WHEN 'images/9.jpeg' THEN 'images/borninusa.svg'
            WHEN 'images/10.jpeg' THEN 'images/greenschool.svg'
            ELSE image_path
        END");
    }
}