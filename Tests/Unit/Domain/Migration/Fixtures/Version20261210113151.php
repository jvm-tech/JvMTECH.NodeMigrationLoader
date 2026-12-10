<?php
declare(strict_types=1);

namespace JvMTECH\NodeMigrationLoader\Tests\Unit\Domain\Migration\Fixtures;

use JvMTECH\NodeMigrationLoader\Domain\Migration\Filters\NodeTypeFilter;
use JvMTECH\NodeMigrationLoader\Domain\Migration\Migration;
use JvMTECH\NodeMigrationLoader\Domain\Migration\MigrationDirection;
use JvMTECH\NodeMigrationLoader\Domain\Migration\MigrationFilters;
use JvMTECH\NodeMigrationLoader\Domain\Migration\Migrations;
use JvMTECH\NodeMigrationLoader\Domain\Migration\MigrationTransformations;
use JvMTECH\NodeMigrationLoader\Domain\Migration\NodeMigration;
use JvMTECH\NodeMigrationLoader\Domain\Migration\Transformations\RemovePropertyTransformation;

/**
 * The example migration from the README
 */
class Version20261210113151 extends NodeMigration
{
    public static function create(): NodeMigration
    {
        return new self(
            up: MigrationDirection::create(
                'Remove obsolete property from Acme:Document',
                Migrations::create(
                    Migration::create(
                        filters: MigrationFilters::create(
                            NodeTypeFilter::withNodeType('Acme:Document'),
                        ),
                        transformations: MigrationTransformations::create(
                            RemovePropertyTransformation::withProperty('oldProperty'),
                        ),
                    ),
                ),
            ),
            down: MigrationDirection::create(
                'No down migration available',
                Migrations::createEmpty(),
            ),
        );
    }
}
