<?php
declare(strict_types=1);

namespace JvMTECH\NodeMigrationLoader\Domain\Migration\Transformations;

use JvMTECH\NodeMigrationLoader\Domain\Migration\MigrationTransformation;
use Neos\Flow\Annotations as Flow;

/**
 * @see \Neos\ContentRepository\Migration\Transformations\AddDimensions
 */
#[Flow\Proxy(false)]
final class AddDimensionsTransformation extends MigrationTransformation
{
    protected array $allowedSettings = ['dimensionValues', 'addDefaultDimensionValues'];

    #[\Override]
    public static function type(): string
    {
        return 'AddDimensions';
    }

    /**
     * @param array<string, string[]> $dimensionValues e.g. ['language' => ['de']]
     */
    public static function withDimensionValues(array $dimensionValues, bool $addDefaultDimensionValues = true): self
    {
        return new self([
            'dimensionValues' => $dimensionValues,
            'addDefaultDimensionValues' => $addDefaultDimensionValues,
        ]);
    }
}
