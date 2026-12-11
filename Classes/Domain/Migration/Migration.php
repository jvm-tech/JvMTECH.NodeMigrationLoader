<?php
declare(strict_types=1);

namespace JvMTECH\NodeMigrationLoader\Domain\Migration;

use Neos\Flow\Annotations as Flow;

#[Flow\Proxy(false)]
final class Migration
{
    protected readonly MigrationFilters $filters;
    protected readonly MigrationTransformations $transformations;

    private function __construct(
        ?MigrationFilters $filters = null,
        ?MigrationTransformations $transformations = null,
    )
    {
        $this->filters = $filters ?? MigrationFilters::create();
        $this->transformations = $transformations ?? MigrationTransformations::create();
    }

    public static function create(
        ?MigrationFilters $filters = null,
        ?MigrationTransformations $transformations = null
    ): self
    {
        return new self($filters, $transformations);
    }

    public function withFilters(MigrationFilter ...$filters): self
    {
        return new self(MigrationFilters::create(...$filters), $this->transformations);
    }


    public function withTransformations(MigrationTransformation ...$transformations): self
    {
        return new self($this->filters, MigrationTransformations::create(...$transformations));
    }

    public function toArray(): array
    {
        return [
            'filters' => $this->filters->toArray(),
            'transformations' => $this->transformations->toArray(),
        ];
    }
}
