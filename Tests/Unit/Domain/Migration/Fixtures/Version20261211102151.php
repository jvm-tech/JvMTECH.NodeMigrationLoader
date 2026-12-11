<?php
declare(strict_types=1);

namespace JvMTECH\NodeMigrationLoader\Tests\Unit\Domain\Migration\Fixtures;

use JvMTECH\NodeMigrationLoader\Domain\Migration\Filters\NodeTypeFilter;
use JvMTECH\NodeMigrationLoader\Domain\Migration\Migration;
use JvMTECH\NodeMigrationLoader\Domain\Migration\NodeMigration;
use JvMTECH\NodeMigrationLoader\Domain\Migration\Transformations\RemovePropertyTransformation;

class Version20261211102151 extends NodeMigration
{
    #[\Override]
    public static function create(): self
    {
        return (new self())
            ->withUp(
                'Remove obsolete property from Acme:Document',
                Migration::create()
                    ->withFilters(NodeTypeFilter::withNodeType('Acme:Document'))
                    ->withTransformations(RemovePropertyTransformation::withProperty('oldProperty')),
            )
            ->withDown('No down migration available');
    }
}
