<?php
declare(strict_types=1);

namespace JvMTECH\NodeMigrationLoader\Domain\Migration\Transformations;

use JvMTECH\NodeMigrationLoader\Domain\Migration\MigrationTransformation;
use Neos\Flow\Annotations as Flow;

/**
 * @see \Neos\ContentRepository\Migration\Transformations\StripTagsOnProperty
 */
#[Flow\Proxy(false)]
final class StripTagsOnPropertyTransformation extends MigrationTransformation
{
    protected array $allowedSettings = ['property'];

    #[\Override]
    public static function type(): string
    {
        return 'StripTagsOnProperty';
    }

    public static function forProperty(string $property): self
    {
        return new self(['property' => $property]);
    }
}
