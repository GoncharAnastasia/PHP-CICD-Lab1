<?php

declare(strict_types=1);

namespace App\Services {
    use App\Interfaces\LoggerInterface;
    use App\Models\AbstractEntity;

    class EntityService
    {
        public function __construct(
            private LoggerInterface $logger
        ) {}

        public function processEntity(AbstractEntity $entity): void
        {
            $this->logger->log('Початок обробки об’єкта');
            $this->logger->log($entity->getDetails());
            $this->logger->log('Об’єкт успішно оброблено');
        }
    }
}

namespace {
    function checkStock(int $stock, int $quantity): bool
    {
        return $quantity > 0 && $stock >= $quantity;
    }

    function applyDiscount(float $price, float $discount): float
    {
        if ($discount < 0 || $discount > 100) {
            throw new Exception('Неприпустиме значення знижки!');
        }

        return $price - ($price * $discount / 100);
    }
}
