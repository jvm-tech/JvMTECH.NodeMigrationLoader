<?php
declare(strict_types=1);

namespace JvMTECH\NodeMigrationLoader\Configuration;

use JvMTECH\NodeMigrationLoader\Domain\Migration\NodeMigration;
use JvMTECH\NodeMigrationLoader\Exception\FileNotFoundException;

class PhpSourceImporter
{
    /**
     * @throws FileNotFoundException
     */
    public function load(string $pathAndFileName): array
    {
        $file = $pathAndFileName . '.php';
        if (!file_exists($file)) {
            throw new FileNotFoundException(sprintf('File %s cannot be found', $file));
        }

        $className = $this->resolveClassName($file);
        if (!class_exists($className, false)) {
            require_once $file;
        }
        if (!is_subclass_of($className, NodeMigration::class)) {
            throw new \RuntimeException(sprintf('%s must extend %s', $className, NodeMigration::class));
        }

        $migration = $className::create();
        return $migration->toArray();
    }

    private function resolveClassName(string $file): string
    {
        $tokens = \PhpToken::tokenize(file_get_contents($file));
        $namespace = '';
        foreach ($tokens as $i => $token) {
            if ($token->is(T_NAMESPACE)) {
                for ($j = $i + 1; isset($tokens[$j]) && !$tokens[$j]->is([';', '{']); $j++) {
                    if ($tokens[$j]->is([T_NAME_QUALIFIED, T_STRING])) {
                        $namespace = $tokens[$j]->text;
                    }
                }
            }
            if ($token->is(T_CLASS)) {
                // skip `Foo::class` and anonymous `new class`
                $prev = $tokens[$i - 1] ?? null;
                if ($prev && $prev->is([T_DOUBLE_COLON, T_NEW])) {
                    continue;
                }
                for ($j = $i + 1; isset($tokens[$j]); $j++) {
                    if ($tokens[$j]->is(T_STRING)) {
                        return ltrim($namespace . '\\' . $tokens[$j]->text, '\\');
                    }
                }
            }
        }
        throw new \RuntimeException(sprintf('No class found in %s', $file));
    }
}
