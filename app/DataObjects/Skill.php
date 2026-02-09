<?php
declare(strict_types=1);

namespace App\DataObjects;

use App\Enums\SkillLevel;

readonly class Skill
{
    /**
     * @param string[] $keywords
     */
    public function __construct(
        public string $name = '',
        public ?SkillLevel $level = null,//public string $level = '',
        public array $keywords = [],
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'] ?? '',
            level: isset($data['level']) ? SkillLevel::fromString($data['level']) : null,
            keywords: $data['keywords'] ?? [],
        );
    }
}
