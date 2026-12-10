<?php
declare(strict_types=1);

namespace JvMTECH\NodeMigrationLoader\Domain\Migration\Filters;

use JvMTECH\NodeMigrationLoader\Domain\Migration\MigrationFilter;
use Neos\Flow\Annotations as Flow;

/**
 * @see \Neos\ContentRepository\Migration\Filters\PropertyNotEmpty
 */
#[Flow\Proxy(false)]
final class PropertyNotEmptyFilter extends MigrationFilter
{
    protected array $allowedSettings = ['propertyName'];

    #[\Override]
    public static function type(): string
    {
        return 'PropertyNotEmpty';
    }

    public static function withPropertyName(string $propertyName): self
    {
        return new self(['propertyName' => $propertyName]);
    }
}
