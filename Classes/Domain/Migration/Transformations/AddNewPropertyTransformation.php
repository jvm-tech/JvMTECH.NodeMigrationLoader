<?php
declare(strict_types=1);

namespace JvMTECH\NodeMigrationLoader\Domain\Migration\Transformations;

use JvMTECH\NodeMigrationLoader\Domain\Migration\MigrationTransformation;
use Neos\Flow\Annotations as Flow;

/**
 * @see \Neos\ContentRepository\Migration\Transformations\AddNewProperty
 */
#[Flow\Proxy(false)]
final class AddNewPropertyTransformation extends MigrationTransformation
{
    protected array $allowedSettings = ['newPropertyName', 'value'];

    #[\Override]
    public static function type(): string
    {
        return 'AddNewProperty';
    }

    public static function withProperty(string $newPropertyName, mixed $value): self
    {
        return new self([
            'newPropertyName' => $newPropertyName,
            'value' => $value,
        ]);
    }
}
