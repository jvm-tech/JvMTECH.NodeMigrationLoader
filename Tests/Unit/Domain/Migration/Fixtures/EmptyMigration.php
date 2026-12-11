<?php
declare(strict_types=1);

namespace JvMTECH\NodeMigrationLoader\Tests\Unit\Domain\Migration\Fixtures;

use JvMTECH\NodeMigrationLoader\Domain\Migration\NodeMigration;

/**
 * A migration without up and down migrations, to be filled by tests via withUp() and withDown()
 */
final class EmptyMigration extends NodeMigration
{
    #[\Override]
    public static function create(): self
    {
        return new self();
    }
}
