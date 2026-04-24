<?php

namespace App\Entity;

use App\Repository\SweatshirtRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SweatshirtRepository::class)]
class Sweatshirt
{
    public const SIZES = ['XS', 'S', 'M', 'L', 'XL'];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 120)]
    private ?string $name = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private string $price = '0.00';

    #[ORM\Column(length: 255)]
    private ?string $imagePath = null;

    #[ORM\Column(options: ['default' => false])]
    private bool $featured = false;

    #[ORM\Column(type: 'json')]
    private array $stockBySize = ['XS' => 2, 'S' => 2, 'M' => 2, 'L' => 2, 'XL' => 2];

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function getPrice(): string
    {
        return $this->price;
    }

    public function setPrice(string $price): self
    {
        $this->price = number_format((float) $price, 2, '.', '');

        return $this;
    }

    public function getImagePath(): ?string
    {
        return $this->imagePath;
    }

    public function setImagePath(string $imagePath): self
    {
        $this->imagePath = $imagePath;

        return $this;
    }

    public function isFeatured(): bool
    {
        return $this->featured;
    }

    public function setFeatured(bool $featured): self
    {
        $this->featured = $featured;

        return $this;
    }

    public function getStockBySize(): array
    {
        return $this->stockBySize;
    }

    public function setStockBySize(array $stockBySize): self
    {
        $normalized = [];

        foreach (self::SIZES as $size) {
            $normalized[$size] = max(0, (int) ($stockBySize[$size] ?? 0));
        }

        $this->stockBySize = $normalized;

        return $this;
    }

    public function getStockForSize(string $size): int
    {
        return (int) ($this->stockBySize[$size] ?? 0);
    }

    public function reduceStock(string $size, int $quantity = 1): void
    {
        $this->stockBySize[$size] = max(0, $this->getStockForSize($size) - $quantity);
    }
}