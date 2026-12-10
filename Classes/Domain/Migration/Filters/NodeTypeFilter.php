<?php
declare(strict_types=1);

namespace JvMTECH\NodeMigrationLoader\Domain\Migration\Filters;

use JvMTECH\NodeMigrationLoader\Domain\Migration\MigrationFilter;
use Neos\Flow\Annotations as Flow;

/**
 * @see \Neos\ContentRepository\Migration\Filters\NodeType
 */
#[Flow\Proxy(false)]
final class NodeTypeFilter extends MigrationFilter
{
    protected array $allowedSettings = ['nodeType', 'withSubTypes', 'exclude'];

    #[\Override]
    public static function type(): string
    {
        return 'NodeType';
    }

    public static function withNodeType(string $nodeType, bool $withSubTypes = false, bool $exclude = false): self
    {
        return new self([
            'nodeType' => $nodeType,
            'withSubTypes' => $withSubTypes,
            'exclude' => $exclude,
        ]);
    }
}
