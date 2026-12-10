<?php
declare(strict_types=1);

namespace JvMTECH\NodeMigrationLoader\Domain\Migration;

abstract class NodeMigration
{
    public function __construct(
        public MigrationDirection $up,
        public MigrationDirection $down,
    )
    {
    }

    abstract public static function create(): self;

    final public function toArray(): array
    {
        return [
            'up' => $this->up->toArray(),
            'down' => $this->down->toArray(),
        ];
    }
}
