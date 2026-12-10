<?php
declare(strict_types=1);

namespace JvMTECH\NodeMigrationLoader\Domain\Migration;

use Neos\Flow\Annotations as Flow;

#[Flow\Proxy(false)]
final class MigrationDirection
{
    private function __construct(
        public string $comments,
        public Migrations $migration,
    ) {
    }

    public static function create(string $comments, Migrations $migration): self
    {
        return new self($comments, $migration);
    }

    public function toArray(): array
    {
        return [
            'comments' => $this->comments,
            'migration' => $this->migration->toArray(),
        ];
    }
}
