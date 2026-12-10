<?php
declare(strict_types=1);

namespace JvMTECH\NodeMigrationLoader\Configuration;

use Neos\ContentRepository\Migration\Configuration\Configuration;
use Neos\ContentRepository\Migration\Configuration\YamlConfiguration;
use Neos\ContentRepository\Migration\Exception\MigrationException;
use Neos\Flow\Annotations as Flow;
use Neos\Flow\Package\PackageInterface;
use Neos\Flow\Package\PackageManager;
use Neos\Utility\Files as Files;

class ClassConfiguration extends Configuration
{
    #[Flow\Inject]
    protected PhpSourceImporter $phpSourceImporter;

    #[Flow\Inject]
    protected YamlConfiguration $yamlConfiguration;

    #[Flow\Inject]
    protected PackageManager $packageManager;

    #[\Override]
    protected function loadConfiguration($version): array
    {
        if (!$this->isVersionAvailable($version)) {
            throw new MigrationException('The requested ClassConfiguration was not available.', 1345822283);
        }

        $filePathAndName = $this->availableVersions[$version]['filePathAndName'];
        if (str_ends_with($filePathAndName, '.php')) {
            return $this->phpSourceImporter->load(substr($filePathAndName, 0, -4));
        }
        return $this->yamlConfiguration->getMigrationVersion($version);
    }

    #[\Override]
    protected function registerAvailableVersions()
    {
        $this->availableVersions = [];
        foreach ($this->packageManager->getAvailablePackages() as $package) {
            $this->registerVersionInDirectory($package, 'ContentRepository');
        }
        $this->availableVersions += $this->yamlConfiguration->getAvailableVersions();
        ksort($this->availableVersions);
    }

    protected function registerVersionInDirectory(PackageInterface $package, string $directoryName)
    {
        $possibleMigrationsPath = Files::concatenatePaths([$package->getPackagePath(), 'Migrations', $directoryName]);
        if (!is_dir($possibleMigrationsPath)) {
            return;
        }
        $directoryIterator = new \DirectoryIterator($possibleMigrationsPath);
        foreach ($directoryIterator as $fileInfo) {
            $fileName = $fileInfo->getFilename();
            if ($fileInfo->isFile() && !$fileInfo->isDot() && (substr($fileName, -4) === '.php')) {
                if (preg_match('/^Version[0-9]{14}.php$/', $fileName) !== 1) {
                    throw new MigrationException('The migration file ' . $fileName . ' is named wrong, expected format is "VersionYYYYMMDDHHmmss.php".', 1796901403);
                }
                $versionNumber = substr(substr($fileName, 7), 0, -4);
                if (array_key_exists($versionNumber, $this->availableVersions)) {
                    throw new MigrationException('The migration version ' . $versionNumber . ' exists twice, that is not supported.', 1796901430);
                }
                $versionFile = Files::getUnixStylePath($fileInfo->getPathname());
                $this->availableVersions[$versionNumber] = [
                    'filePathAndName' => $versionFile,
                    'package' => $package,
                    'formattedVersionNumber' =>
                    // DD-MM-YYYY HH:MM:SS
                        $versionNumber[6] . $versionNumber[7] . '-' .
                        $versionNumber[4] . $versionNumber[5] . '-' .
                        $versionNumber[0] . $versionNumber[1] . $versionNumber[2] . $versionNumber[3] . ' ' .
                        $versionNumber[8] . $versionNumber[9] . ':' . $versionNumber[10] . $versionNumber[11] . ':' . $versionNumber[12] . $versionNumber[13]
                ];
            }
        }
    }
}
