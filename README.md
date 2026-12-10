# JvMTECH.NodeMigrationLoader

Write Neos node migrations as typed PHP classes instead of YAML.

The package replaces the content repository's migration configuration
(`Neos\ContentRepository\Migration\Configuration\ConfigurationInterface`) with
`ClassConfiguration`, which loads PHP migrations **and** the existing YAML migrations.
Both appear in the regular `node:migrate` / `node:migrationstatus` commands.

## Writing a migration

Put a file `VersionYYYYMMDDHHmmss.php` into `Migrations/ContentRepository/` of any package.
The file name is the version, so it must be unique across all packages (PHP and YAML).

Your class must extend `JvMTECH\NodeMigrationLoader\Domain\Migration\NodeMigration` and only has to implement the static `::create()` method.

```php
<?php

use [...]

class Version20261210113151 extends NodeMigration
{
    public static function create(): self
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
```

This is equivalent to the YAML migration:

```yaml
up:
  comments: 'Remove obsolete property from Content.Section'
  migration:
    - filters:
        - type: 'NodeType'
          settings:
            nodeType: 'Acme:Document'
      transformations:
        - type: 'RemoveProperty'
          settings:
            property: 'oldProperty'
down:
  comments: 'No down migration available'
  migration: []
```

Run it as usual:

```bash
./flow node:migrationstatus
./flow node:migrate 19700101000000
```

## How it works
- The `NodeMigration` is instantiated and toArray() is called. This returns an array structure matching the current yaml-parser.
