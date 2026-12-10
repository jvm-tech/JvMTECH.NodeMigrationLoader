<?php
declare(strict_types=1);

namespace JvMTECH\NodeMigrationLoader\Tests\Unit\Domain\Migration;

use JvMTECH\NodeMigrationLoader\Domain\Migration\Filters\DimensionValuesFilter;
use JvMTECH\NodeMigrationLoader\Domain\Migration\Filters\IsRemovedFilter;
use JvMTECH\NodeMigrationLoader\Domain\Migration\Filters\NodeNameFilter;
use JvMTECH\NodeMigrationLoader\Domain\Migration\Filters\NodeTypeFilter;
use JvMTECH\NodeMigrationLoader\Domain\Migration\Filters\PropertyNotEmptyFilter;
use JvMTECH\NodeMigrationLoader\Domain\Migration\Filters\PropertyValueFilter;
use JvMTECH\NodeMigrationLoader\Domain\Migration\Filters\WorkspaceFilter;
use JvMTECH\NodeMigrationLoader\Domain\Migration\Migration;
use JvMTECH\NodeMigrationLoader\Domain\Migration\MigrationDirection;
use JvMTECH\NodeMigrationLoader\Domain\Migration\MigrationFilter;
use JvMTECH\NodeMigrationLoader\Domain\Migration\MigrationFilters;
use JvMTECH\NodeMigrationLoader\Domain\Migration\Migrations;
use JvMTECH\NodeMigrationLoader\Domain\Migration\MigrationTransformation;
use JvMTECH\NodeMigrationLoader\Domain\Migration\MigrationTransformations;
use JvMTECH\NodeMigrationLoader\Domain\Migration\NodeMigration;
use JvMTECH\NodeMigrationLoader\Domain\Migration\Transformations\AddDimensionsTransformation;
use JvMTECH\NodeMigrationLoader\Domain\Migration\Transformations\AddNewPropertyTransformation;
use JvMTECH\NodeMigrationLoader\Domain\Migration\Transformations\ChangeNodeTypeTransformation;
use JvMTECH\NodeMigrationLoader\Domain\Migration\Transformations\ChangePropertyValueTransformation;
use JvMTECH\NodeMigrationLoader\Domain\Migration\Transformations\RemoveNodeTransformation;
use JvMTECH\NodeMigrationLoader\Domain\Migration\Transformations\RemovePropertyTransformation;
use JvMTECH\NodeMigrationLoader\Domain\Migration\Transformations\RenameDimensionTransformation;
use JvMTECH\NodeMigrationLoader\Domain\Migration\Transformations\RenameNodeTransformation;
use JvMTECH\NodeMigrationLoader\Domain\Migration\Transformations\RenamePropertyTransformation;
use JvMTECH\NodeMigrationLoader\Domain\Migration\Transformations\SetDimensionsTransformation;
use JvMTECH\NodeMigrationLoader\Domain\Migration\Transformations\StripTagsOnPropertyTransformation;
use JvMTECH\NodeMigrationLoader\Tests\Unit\Domain\Migration\Fixtures\Version20261210113151;
use Neos\Flow\Tests\UnitTestCase;

require_once __DIR__ . '/Fixtures/Version20261210113151.php';

class NodeMigrationTest extends UnitTestCase
{
    /**
     * @test
     */
    public function createReturnsAnInstanceOfTheMigrationClass(): void
    {
        self::assertInstanceOf(Version20261210113151::class, Version20261210113151::create());
    }

    /**
     * @test
     */
    public function theReadmeExampleResultsInTheStructureOfTheReadmeYamlExample(): void
    {
        self::assertSame([
            'up' => [
                'comments' => 'Remove obsolete property from Acme:Document',
                'migration' => [
                    [
                        'filters' => [
                            ['type' => 'NodeType', 'settings' => ['nodeType' => 'Acme:Document', 'withSubTypes' => false, 'exclude' => false]],
                        ],
                        'transformations' => [
                            ['type' => 'RemoveProperty', 'settings' => ['property' => 'oldProperty']],
                        ],
                    ],
                ],
            ],
            'down' => [
                'comments' => 'No down migration available',
                'migration' => [],
            ],
        ], Version20261210113151::create()->toArray());
    }

    /**
     * @test
     */
    public function multipleMigrationsFiltersAndTransformationsKeepTheirOrder(): void
    {
        $nodeMigration = self::nodeMigration(
            MigrationDirection::create(
                'Up',
                Migrations::create(
                    Migration::create(
                        MigrationFilters::create(
                            NodeTypeFilter::withNodeType('Acme:Document', true),
                            PropertyNotEmptyFilter::withPropertyName('title'),
                        ),
                        MigrationTransformations::create(
                            RenamePropertyTransformation::rename('title', 'headline'),
                            RemovePropertyTransformation::withProperty('subtitle'),
                        ),
                    ),
                    Migration::create(
                        MigrationFilters::create(WorkspaceFilter::withWorkspaceName('live')),
                        MigrationTransformations::create(ChangeNodeTypeTransformation::toNodeType('Acme:Page')),
                    ),
                ),
            ),
            MigrationDirection::create(
                'Down',
                Migrations::create(
                    Migration::create(
                        MigrationFilters::create(NodeTypeFilter::withNodeType('Acme:Document', true)),
                        MigrationTransformations::create(RenamePropertyTransformation::rename('headline', 'title')),
                    ),
                ),
            ),
        );

        self::assertSame([
            'up' => [
                'comments' => 'Up',
                'migration' => [
                    [
                        'filters' => [
                            ['type' => 'NodeType', 'settings' => ['nodeType' => 'Acme:Document', 'withSubTypes' => true, 'exclude' => false]],
                            ['type' => 'PropertyNotEmpty', 'settings' => ['propertyName' => 'title']],
                        ],
                        'transformations' => [
                            ['type' => 'RenameProperty', 'settings' => ['from' => 'title', 'to' => 'headline']],
                            ['type' => 'RemoveProperty', 'settings' => ['property' => 'subtitle']],
                        ],
                    ],
                    [
                        'filters' => [
                            ['type' => 'Workspace', 'settings' => ['workspaceName' => 'live']],
                        ],
                        'transformations' => [
                            ['type' => 'ChangeNodeType', 'settings' => ['newType' => 'Acme:Page']],
                        ],
                    ],
                ],
            ],
            'down' => [
                'comments' => 'Down',
                'migration' => [
                    [
                        'filters' => [
                            ['type' => 'NodeType', 'settings' => ['nodeType' => 'Acme:Document', 'withSubTypes' => true, 'exclude' => false]],
                        ],
                        'transformations' => [
                            ['type' => 'RenameProperty', 'settings' => ['from' => 'headline', 'to' => 'title']],
                        ],
                    ],
                ],
            ],
        ], $nodeMigration->toArray());
    }

    public static function filterProvider(): array
    {
        return [
            'DimensionValues (default)' => [
                DimensionValuesFilter::withDimensionValues(['language' => ['de']]),
                ['type' => 'DimensionValues', 'settings' => ['dimensionValues' => ['language' => ['de']], 'filterForDefaultDimensionValues' => false]],
            ],
            'DimensionValues (default dimension values)' => [
                DimensionValuesFilter::withDimensionValues(['language' => ['de', 'en']], true),
                ['type' => 'DimensionValues', 'settings' => ['dimensionValues' => ['language' => ['de', 'en']], 'filterForDefaultDimensionValues' => true]],
            ],
            'IsRemoved' => [
                IsRemovedFilter::removedNodes(),
                ['type' => 'IsRemoved', 'settings' => []],
            ],
            'NodeName' => [
                NodeNameFilter::withNodeName('main'),
                ['type' => 'NodeName', 'settings' => ['nodeName' => 'main']],
            ],
            'NodeType (defaults)' => [
                NodeTypeFilter::withNodeType('Acme:Document'),
                ['type' => 'NodeType', 'settings' => ['nodeType' => 'Acme:Document', 'withSubTypes' => false, 'exclude' => false]],
            ],
            'NodeType (subtypes, exclude)' => [
                NodeTypeFilter::withNodeType('Acme:Document', true, true),
                ['type' => 'NodeType', 'settings' => ['nodeType' => 'Acme:Document', 'withSubTypes' => true, 'exclude' => true]],
            ],
            'PropertyNotEmpty' => [
                PropertyNotEmptyFilter::withPropertyName('title'),
                ['type' => 'PropertyNotEmpty', 'settings' => ['propertyName' => 'title']],
            ],
            'PropertyValue (string)' => [
                PropertyValueFilter::withPropertyValue('layout', 'wide'),
                ['type' => 'PropertyValue', 'settings' => ['propertyName' => 'layout', 'propertyValue' => 'wide']],
            ],
            'PropertyValue (bool)' => [
                PropertyValueFilter::withPropertyValue('hidden', true),
                ['type' => 'PropertyValue', 'settings' => ['propertyName' => 'hidden', 'propertyValue' => true]],
            ],
            'PropertyValue (int)' => [
                PropertyValueFilter::withPropertyValue('columns', 3),
                ['type' => 'PropertyValue', 'settings' => ['propertyName' => 'columns', 'propertyValue' => 3]],
            ],
            'Workspace' => [
                WorkspaceFilter::withWorkspaceName('live'),
                ['type' => 'Workspace', 'settings' => ['workspaceName' => 'live']],
            ],
        ];
    }

    /**
     * @test
     * @dataProvider filterProvider
     */
    public function filtersResultInTheExpectedStructure(MigrationFilter $filter, array $expectedFilter): void
    {
        $nodeMigration = self::nodeMigration(
            MigrationDirection::create('Up', Migrations::create(
                Migration::create(MigrationFilters::create($filter), MigrationTransformations::create()),
            )),
            MigrationDirection::create('Down', Migrations::createEmpty()),
        );

        self::assertSame([
            'up' => [
                'comments' => 'Up',
                'migration' => [
                    ['filters' => [$expectedFilter], 'transformations' => []],
                ],
            ],
            'down' => ['comments' => 'Down', 'migration' => []],
        ], $nodeMigration->toArray());
    }

    public static function transformationProvider(): array
    {
        return [
            'AddDimensions (default)' => [
                AddDimensionsTransformation::withDimensionValues(['language' => ['de']]),
                ['type' => 'AddDimensions', 'settings' => ['dimensionValues' => ['language' => ['de']], 'addDefaultDimensionValues' => true]],
            ],
            'AddDimensions (no defaults)' => [
                AddDimensionsTransformation::withDimensionValues(['language' => ['de']], false),
                ['type' => 'AddDimensions', 'settings' => ['dimensionValues' => ['language' => ['de']], 'addDefaultDimensionValues' => false]],
            ],
            'AddNewProperty (string)' => [
                AddNewPropertyTransformation::withProperty('teaser', 'Hello'),
                ['type' => 'AddNewProperty', 'settings' => ['newPropertyName' => 'teaser', 'value' => 'Hello']],
            ],
            'AddNewProperty (array)' => [
                AddNewPropertyTransformation::withProperty('tags', ['a', 'b']),
                ['type' => 'AddNewProperty', 'settings' => ['newPropertyName' => 'tags', 'value' => ['a', 'b']]],
            ],
            'AddNewProperty (null)' => [
                AddNewPropertyTransformation::withProperty('image', null),
                ['type' => 'AddNewProperty', 'settings' => ['newPropertyName' => 'image', 'value' => null]],
            ],
            'ChangeNodeType' => [
                ChangeNodeTypeTransformation::toNodeType('Acme:NewDocument'),
                ['type' => 'ChangeNodeType', 'settings' => ['newType' => 'Acme:NewDocument']],
            ],
            'ChangePropertyValue (defaults)' => [
                ChangePropertyValueTransformation::forProperty('title'),
                ['type' => 'ChangePropertyValue', 'settings' => [
                    'property' => 'title',
                    'newValue' => '{current}',
                    'search' => '',
                    'replace' => '',
                    'currentValuePlaceholder' => '{current}',
                ]],
            ],
            'ChangePropertyValue (all arguments)' => [
                ChangePropertyValueTransformation::forProperty('title', 'Prefix #', 'foo', 'bar', '#'),
                ['type' => 'ChangePropertyValue', 'settings' => [
                    'property' => 'title',
                    'newValue' => 'Prefix #',
                    'search' => 'foo',
                    'replace' => 'bar',
                    'currentValuePlaceholder' => '#',
                ]],
            ],
            'RemoveNode' => [
                RemoveNodeTransformation::removeNode(),
                ['type' => 'RemoveNode', 'settings' => []],
            ],
            'RemoveProperty' => [
                RemovePropertyTransformation::withProperty('oldProperty'),
                ['type' => 'RemoveProperty', 'settings' => ['property' => 'oldProperty']],
            ],
            'RenameDimension' => [
                RenameDimensionTransformation::rename('lang', 'language'),
                ['type' => 'RenameDimension', 'settings' => ['oldDimensionName' => 'lang', 'newDimensionName' => 'language']],
            ],
            'RenameNode' => [
                RenameNodeTransformation::toName('newName'),
                ['type' => 'RenameNode', 'settings' => ['newName' => 'newName']],
            ],
            'RenameProperty' => [
                RenamePropertyTransformation::rename('old', 'new'),
                ['type' => 'RenameProperty', 'settings' => ['from' => 'old', 'to' => 'new']],
            ],
            'SetDimensions (default)' => [
                SetDimensionsTransformation::withDimensionValues(['language' => ['en']]),
                ['type' => 'SetDimensions', 'settings' => ['dimensionValues' => ['language' => ['en']], 'addDefaultDimensionValues' => true]],
            ],
            'SetDimensions (no defaults)' => [
                SetDimensionsTransformation::withDimensionValues(['language' => ['en']], false),
                ['type' => 'SetDimensions', 'settings' => ['dimensionValues' => ['language' => ['en']], 'addDefaultDimensionValues' => false]],
            ],
            'StripTagsOnProperty' => [
                StripTagsOnPropertyTransformation::forProperty('text'),
                ['type' => 'StripTagsOnProperty', 'settings' => ['property' => 'text']],
            ],
        ];
    }

    /**
     * @test
     * @dataProvider transformationProvider
     */
    public function transformationsResultInTheExpectedStructure(MigrationTransformation $transformation, array $expectedTransformation): void
    {
        $nodeMigration = self::nodeMigration(
            MigrationDirection::create('Up', Migrations::create(
                Migration::create(MigrationFilters::create(), MigrationTransformations::create($transformation)),
            )),
            MigrationDirection::create('Down', Migrations::createEmpty()),
        );

        self::assertSame([
            'up' => [
                'comments' => 'Up',
                'migration' => [
                    ['filters' => [], 'transformations' => [$expectedTransformation]],
                ],
            ],
            'down' => ['comments' => 'Down', 'migration' => []],
        ], $nodeMigration->toArray());
    }

    private static function nodeMigration(MigrationDirection $up, MigrationDirection $down): NodeMigration
    {
        return new class($up, $down) extends NodeMigration {
            public static function create(): NodeMigration
            {
                throw new \LogicException('Not used in tests', 1765360000);
            }
        };
    }
}
