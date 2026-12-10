<?php
declare(strict_types=1);

namespace JvMTECH\NodeMigrationLoader\Domain\Migration\Transformations;

use JvMTECH\NodeMigrationLoader\Domain\Migration\MigrationTransformation;
use Neos\Flow\Annotations as Flow;

/**
 * @see \Neos\ContentRepository\Migration\Transformations\ChangePropertyValue
 */
#[Flow\Proxy(false)]
final class ChangePropertyValueTransformation extends MigrationTransformation
{
    protected array $allowedSettings = ['property', 'newValue', 'search', 'replace', 'currentValuePlaceholder'];

    #[\Override]
    public static function type(): string
    {
        return 'ChangePropertyValue';
    }

    /**
     * $newValue may contain the placeholder (default "{current}") for the current value;
     * $search / $replace are applied to the result afterwards.
     */
    public static function forProperty(
        string $property,
        string $newValue = '{current}',
        string $search = '',
        string $replace = '',
        string $currentValuePlaceholder = '{current}',
    ): self {
        return new self([
            'property' => $property,
            'newValue' => $newValue,
            'search' => $search,
            'replace' => $replace,
            'currentValuePlaceholder' => $currentValuePlaceholder,
        ]);
    }
}
