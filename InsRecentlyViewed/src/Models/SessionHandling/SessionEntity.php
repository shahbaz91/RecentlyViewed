<?php declare(strict_types=1);

namespace InsRecentlyViewed\Models\SessionHandling;

use Shopware\Core\Framework\DataAbstractionLayer\Entity;
use Shopware\Core\Framework\DataAbstractionLayer\EntityIdTrait;
class SessionEntity extends Entity
{
    use EntityIdTrait;

    protected ?string $token;

    protected ?string $sessionId;

    protected ?array $productIds;

    public function getToken(): ?string
    {
        return $this->token;
    }

    public function setToken(?string $token): void
    {
        $this->token = $token;
    }

    public function getSessionId(): ?string
    {
        return $this->sessionId;
    }

    public function setSessionId(?string $sessionId): void
    {
        $this->sessionId = $sessionId;
    }

    public function getProductIds(): ?array
    {
        return $this->productIds;
    }

    public function setProductIds(?array $productIds): void
    {
        $this->productIds = $productIds;
    }

}