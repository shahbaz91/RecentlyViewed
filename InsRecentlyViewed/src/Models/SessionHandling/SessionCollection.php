<?php declare(strict_types=1);

namespace InsRecentlyViewed\Models\SessionHandling;

use Shopware\Core\Framework\DataAbstractionLayer\EntityCollection;

/**
 * @extends EntityCollection<SessionEntity>
 */
class SessionCollection extends EntityCollection
{
    protected function getExpectedClass(): string
    {
        return SessionEntity::class;
    }
}