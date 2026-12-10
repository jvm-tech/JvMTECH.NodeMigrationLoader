<?php
declare(strict_types=1);

namespace JvMTECH\NodeMigrationLoader\Domain\Migration;

use Traversable, IteratorAggregate;
use Neos\Flow\Annotations as Flow;

/**
 * @implements IteratorAggregate<int, Migration>
 */
#[Flow\Proxy(false)]
final class Migrations implements IteratorAggregate
{
    private function __construct(
        /** @var Migration[] */
        private readonly array $migrations,
    )
    {
    }

    public static function create(Migration ...$migrations): self
    {
        return new self($migrations);
    }

    public static function createEmpty(): self
    {
        return new self([]);
    }

    public function getIterator(): Traversable
    {
        yield from $this->migrations;
    }

    public function toArray(): array
    {
        return array_map(static fn(Migration $item): array => $item->toArray(), $this->migrations);
    }
}
