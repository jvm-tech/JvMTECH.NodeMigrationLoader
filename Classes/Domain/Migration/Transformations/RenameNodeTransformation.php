<?php
declare(strict_types=1);

namespace JvMTECH\NodeMigrationLoader\Domain\Migration\Transformations;

use JvMTECH\NodeMigrationLoader\Domain\Migration\MigrationTransformation;
use Neos\Flow\Annotations as Flow;

/**
 * @see \Neos\ContentRepository\Migration\Transformations\RenameNode
 */
#[Flow\Proxy(false)]
final class RenameNodeTransformation extends MigrationTransformation
{
    protected array $allowedSettings = ['newName'];

    #[\Override]
    public static function type(): string
    {
        return 'RenameNode';
    }

    public static function toName(string $newName): self
    {
        return new self(['newName' => $newName]);
    }
}
