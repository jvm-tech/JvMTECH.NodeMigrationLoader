<?php
declare(strict_types=1);

namespace JvMTECH\NodeMigrationLoader\Domain\Migration;

use Traversable, IteratorAggregate;
use Neos\Flow\Annotations as Flow;

/**
 * @implements IteratorAggregate<int, MigrationFilter>
 */
#[Flow\Proxy(false)]
final class MigrationFilters implements IteratorAggregate
{
    private function __construct(
        private array $filters = [],
    )
    {
    }

    public static function create(MigrationFilter ...$filters): self
    {
        return new self($filters);
    }

    public function getIterator(): Traversable
    {
        yield from $this->filters;
    }

    public function toArray(): array
    {
        return array_map(static fn(MigrationFilter $item): array => $item->toArray(), $this->filters);
    }
}
