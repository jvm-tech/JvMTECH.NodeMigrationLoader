<?php
declare(strict_types=1);

namespace JvMTECH\NodeMigrationLoader\Domain\Migration\Transformations;

use JvMTECH\NodeMigrationLoader\Domain\Migration\MigrationTransformation;
use Neos\Flow\Annotations as Flow;

/**
 * @see \Neos\ContentRepository\Migration\Transformations\ChangeNodeType
 */
#[Flow\Proxy(false)]
final class ChangeNodeTypeTransformation extends MigrationTransformation
{
    protected array $allowedSettings = ['newType'];

    #[\Override]
    public static function type(): string
    {
        return 'ChangeNodeType';
    }

    public static function toNodeType(string $newType): self
    {
        return new self(['newType' => $newType]);
    }
}
