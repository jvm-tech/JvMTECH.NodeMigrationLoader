<?php
declare(strict_types=1);

namespace JvMTECH\NodeMigrationLoader\Domain\Migration\Filters;

use JvMTECH\NodeMigrationLoader\Domain\Migration\MigrationFilter;
use Neos\Flow\Annotations as Flow;

/**
 * @see \Neos\ContentRepository\Migration\Filters\DimensionValues
 */
#[Flow\Proxy(false)]
final class DimensionValuesFilter extends MigrationFilter
{
    protected array $allowedSettings = ['dimensionValues', 'filterForDefaultDimensionValues'];

    #[\Override]
    public static function type(): string
    {
        return 'DimensionValues';
    }

    /**
     * @param array<string, string[]> $dimensionValues e.g. ['language' => ['de']]
     */
    public static function withDimensionValues(array $dimensionValues, bool $filterForDefaultDimensionValues = false): self
    {
        return new self([
            'dimensionValues' => $dimensionValues,
            'filterForDefaultDimensionValues' => $filterForDefaultDimensionValues,
        ]);
    }
}
