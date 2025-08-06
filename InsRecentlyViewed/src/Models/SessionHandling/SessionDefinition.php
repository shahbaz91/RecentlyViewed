<?php declare(strict_types=1);

namespace InsRecentlyViewed\Models\SessionHandling;

use http\QueryString;
use Shopware\Core\Framework\DataAbstractionLayer\EntityDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\Field\JsonField;
use Shopware\Core\Framework\DataAbstractionLayer\FieldCollection;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\PrimaryKey;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\Required;
use Shopware\Core\Framework\DataAbstractionLayer\Field\StringField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\ConfigJsonField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\DateTimeField;
use InsRecentlyViewed\Models\SessionHandling\SessionCollection;
use InsRecentlyViewed\Models\SessionHandling\SessionEntity;

class SessionDefinition extends EntityDefinition
{
    public const ENTITY_NAME = 'session';

    public function getEntityName(): string
    {
        return self::ENTITY_NAME;
    }

    public function getEntityClass(): string
    {
        return SessionEntity::class;
    }

    public function getCollectionClass(): string
    {
        return SessionCollection::class;
    }

    protected function defineFields(): FieldCollection
    {
        return new FieldCollection([
            (new StringField('token', 'token'))->addFlags(new PrimaryKey(), new Required()),
            (new StringField('sess_id','sessionID'))->addFlags(new Required()),
            (new JsonField('products_ids','productIds'))->addFlags(new Required()),
        ]);
    }
}