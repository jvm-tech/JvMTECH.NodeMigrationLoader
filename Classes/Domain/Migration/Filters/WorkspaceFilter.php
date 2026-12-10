<?php
declare(strict_types=1);

namespace JvMTECH\NodeMigrationLoader\Domain\Migration\Filters;

use JvMTECH\NodeMigrationLoader\Domain\Migration\MigrationFilter;
use Neos\Flow\Annotations as Flow;

/**
 * @see \Neos\ContentRepository\Migration\Filters\Workspace
 */
#[Flow\Proxy(false)]
final class WorkspaceFilter extends MigrationFilter
{
    protected array $allowedSettings = ['workspaceName'];

    #[\Override]
    public static function type(): string
    {
        return 'Workspace';
    }

    public static function withWorkspaceName(string $workspaceName): self
    {
        return new self(['workspaceName' => $workspaceName]);
    }
}
