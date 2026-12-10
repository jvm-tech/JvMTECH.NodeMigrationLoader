<?php
declare(strict_types=1);

namespace JvMTECH\NodeMigrationLoader\Domain\Migration\Filters;

use JvMTECH\NodeMigrationLoader\Domain\Migration\MigrationFilter;
use Neos\Flow\Annotations as Flow;

/**
 * @see \Neos\ContentRepository\Migration\Filters\NodeName
 */
#[Flow\Proxy(false)]
final class NodeNameFilter extends MigrationFilter
{
    protected array $allowedSettings = ['nodeName'];

    #[\Override]
    public static function type(): string
    {
        return 'NodeName';
    }

    public static function withNodeName(string $nodeName): self
    {
        return new self(['nodeName' => $nodeName]);
    }
}
