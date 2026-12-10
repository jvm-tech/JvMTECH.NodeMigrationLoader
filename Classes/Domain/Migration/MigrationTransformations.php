<?php
declare(strict_types=1);

namespace JvMTECH\NodeMigrationLoader\Domain\Migration;

use Traversable, IteratorAggregate;
use Neos\Flow\Annotations as Flow;

/**
 * @implements IteratorAggregate<int, MigrationTransformation>
 */
#[Flow\Proxy(false)]
final class MigrationTransformations implements IteratorAggregate
{
    private function __construct(
        private array $transformations = [],
    )
    {
    }

    public static function create(MigrationTransformation ...$transformations): self
    {
        return new self($transformations);
    }

    public function getIterator(): Traversable
    {
        yield from $this->transformations;
    }

    public function toArray(): array
    {
        return array_map(static fn(MigrationTransformation $item): array => $item->toArray(), $this->transformations);
    }
}
