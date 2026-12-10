<?php
declare(strict_types=1);

namespace JvMTECH\NodeMigrationLoader\Domain\Migration\Transformations;

use JvMTECH\NodeMigrationLoader\Domain\Migration\MigrationTransformation;
use Neos\Flow\Annotations as Flow;

/**
 * @see \Neos\ContentRepository\Migration\Transformations\RenameDimension
 */
#[Flow\Proxy(false)]
final class RenameDimensionTransformation extends MigrationTransformation
{
    protected array $allowedSettings = ['oldDimensionName', 'newDimensionName'];

    #[\Override]
    public static function type(): string
    {
        return 'RenameDimension';
    }

    public static function rename(string $oldDimensionName, string $newDimensionName): self
    {
        return new self([
            'oldDimensionName' => $oldDimensionName,
            'newDimensionName' => $newDimensionName,
        ]);
    }
}
