<?php
declare(strict_types=1);

namespace JvMTECH\NodeMigrationLoader\Domain\Migration\Filters;

use JvMTECH\NodeMigrationLoader\Domain\Migration\MigrationFilter;
use Neos\Flow\Annotations as Flow;

/**
 * @see \Neos\ContentRepository\Migration\Filters\PropertyValue
 */
#[Flow\Proxy(false)]
final class PropertyValueFilter extends MigrationFilter
{
    protected array $allowedSettings = ['propertyName', 'propertyValue'];

    #[\Override]
    public static function type(): string
    {
        return 'PropertyValue';
    }

    public static function withPropertyValue(string $propertyName, string|bool|int $propertyValue): self
    {
        return new self([
            'propertyName' => $propertyName,
            'propertyValue' => $propertyValue,
        ]);
    }
}
