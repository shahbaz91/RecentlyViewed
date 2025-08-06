<?php declare(strict_types=1);

namespace InsRecentlyViewed\Migration;

use Doctrine\DBAL\Connection;
use Shopware\Core\Framework\Migration\MigrationStep;

/**
 * @internal
 */
class Migration1747947496HandleSession extends MigrationStep
{
    public function getCreationTimestamp(): int
    {
        return 1747947496;
    }

    public function update(Connection $connection): void
    {
        $querry = <<< SQL
    CREATE TABLE IF NOT EXISTS `session` (
        `token` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
        `sess_id`                VARCHAR(255)             NULL,
        `products_ids`           json            NOT NULL,
        `created_at`              datetime(3)	 NOT NULL,
        `updated_at`              datetime(3)	  NULL,
        PRIMARY KEY (token)
    )
    ENGINE = InnoDB
    DEFAULT CHARSET = utf8mb4
    COLLATE = utf8mb4_unicode_ci;
SQL;

        $connection->executeQuery($querry);

    }
}
