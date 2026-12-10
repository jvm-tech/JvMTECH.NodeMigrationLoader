<?php
declare(strict_types=1);

namespace JvMTECH\NodeMigrationLoader\Domain\Migration\Transformations;

use JvMTECH\NodeMigrationLoader\Domain\Migration\MigrationTransformation;
use Neos\Flow\Annotations as Flow;

/**
 * @see \Neos\ContentRepository\Migration\Transformations\RenameProperty
 */
#[Flow\Proxy(false)]
final class RenamePropertyTransformation extends MigrationTransformation
{
    protected array $allowedSettings = ['from', 'to'];

    #[\Override]
    public static function type(): string
    {
        return 'RenameProperty';
    }

    public static function rename(string $from, string $to): self
    {
        return new self([
            'from' => $from,
            'to' => $to,
        ]);
    }
}
