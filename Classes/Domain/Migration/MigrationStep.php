<?php
declare(strict_types=1);

namespace JvMTECH\NodeMigrationLoader\Domain\Migration;

abstract class MigrationStep
{
    protected array $allowedSettings = [];

    final protected function __construct(
        private readonly array $settings
    )
    {
    }

    abstract public static function type(): string;
    public static function create(array $settings): static
    {
        return new static($settings);
    }


    final public function toArray(): array
    {
        return [
            'type' => static::type(),
            'settings' => $this->filterSettings($this->settings),
        ];
    }

    final protected function filterSettings(array $settings): array
    {
        return array_filter(
            $settings,
            fn($key) => in_array($key, $this->allowedSettings, true),
            ARRAY_FILTER_USE_KEY
        );
    }
}
