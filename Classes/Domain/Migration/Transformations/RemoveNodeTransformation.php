<?php
declare(strict_types=1);

namespace JvMTECH\NodeMigrationLoader\Domain\Migration\Transformations;

use JvMTECH\NodeMigrationLoader\Domain\Migration\MigrationTransformation;
use Neos\Flow\Annotations as Flow;

/**
 * @see \Neos\ContentRepository\Migration\Transformations\RemoveNode
 */
#[Flow\Proxy(false)]
final class RemoveNodeTransformation extends MigrationTransformation
{
    protected array $allowedSettings = [];

    #[\Override]
    public static function type(): string
    {
        return 'RemoveNode';
    }

    public static function removeNode(): self
    {
        return new self([]);
    }
}
