<?php
declare(strict_types=1);

namespace JvMTECH\NodeMigrationLoader\Domain\Migration;

abstract class NodeMigration
{
    protected readonly MigrationDirection $up;
    protected readonly MigrationDirection $down;

    final protected function __construct(
        ?MigrationDirection $up = null,
        ?MigrationDirection $down = null,
    )
    {
        $this->up = $up ?: MigrationDirection::createEmpty();
        $this->down = $down ?: MigrationDirection::createEmpty();
    }

    abstract public static function create(): self;

    final public function toArray(): array
    {
        return [
            'up' => $this->up->toArray(),
            'down' => $this->down->toArray(),
        ];
    }

    final public function withUp(string $comment, Migration ...$up): static
    {
        return new static(MigrationDirection::create($comment, ...$up), $this->down);
    }


    final public function withDown(string $comment, Migration ...$down): static
    {
        return new static($this->up, MigrationDirection::create($comment, ...$down));
    }
}
