<?php
declare(strict_types=1);

namespace JvMTECH\NodeMigrationLoader\Domain\Migration\Filters;

use JvMTECH\NodeMigrationLoader\Domain\Migration\MigrationFilter;
use Neos\Flow\Annotations as Flow;

/**
 * @see \Neos\ContentRepository\Migration\Filters\IsRemoved
 */
#[Flow\Proxy(false)]
final class IsRemovedFilter extends MigrationFilter
{
    protected array $allowedSettings = [];

    #[\Override]
    public static function type(): string
    {
        return 'IsRemoved';
    }

    public static function removedNodes(): self
    {
        return new self([]);
    }
}
