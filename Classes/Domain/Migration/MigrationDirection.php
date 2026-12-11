<?php
declare(strict_types=1);

namespace JvMTECH\NodeMigrationLoader\Domain\Migration;

use Neos\Flow\Annotations as Flow;

#[Flow\Proxy(false)]
final class MigrationDirection
{
    /**
     * @param Migration[] $migrations
     */
    private function __construct(
        public string $comments = '',
        private readonly array $migrations = [],
    ) {
    }

    public static function create(string $comments, Migration ...$migration): self
    {
        return new self($comments, array_values($migration));
    }

    public static function createEmpty(): self
    {
        return new self();
    }

    public function toArray(): array
    {
        return [
            'comments' => $this->comments,
            'migration' => array_map(static fn(Migration $item): array => $item->toArray(), $this->migrations),
        ];
    }
}
