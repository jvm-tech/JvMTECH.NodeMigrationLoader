<?php
declare(strict_types=1);

namespace JvMTECH\NodeMigrationLoader\Domain\Migration;

use Neos\Flow\Annotations as Flow;

#[Flow\Proxy(false)]
final class Migration
{
    private function __construct(
        public readonly MigrationFilters $filters,
        public readonly MigrationTransformations $transformations,
    )
    {
    }

    public static function create(
        MigrationFilters $filters,
        MigrationTransformations $transformations
    ): self
    {
        return new self($filters, $transformations);
    }

    public function toArray(): array
    {
        return [
            'filters' => $this->filters->toArray(),
            'transformations' => $this->transformations->toArray(),
        ];
    }
}
