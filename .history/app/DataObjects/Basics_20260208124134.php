<?php
declare(strict_types=1);

namespace App\DataObjects;

readonly class Basics
{
    /**
     * @param array<SocialProfile> $profiles
     */
    public function __construct(
        public string $name = '',
        public string $label = '',
        public string $image = '',
        public string $email = '',
        public string $phone = '',
        public string $url = '',
        public string $summary = '',
        //public ?Location $location = null,
        public Location $location = new Location(),
        public array $profiles = [],
    ) {}

    public static function fromArray(array $data): self
    {
        //$loacation = isset($data['location']) ?  Location::fromArray($data['location'] ?? []) : new Location();
        $loacation = isset($data['location']) ?  Location::fromArray($data['location'] ?? []) : new Location();
        
        $profiles = [];
        if (isset($data['profiles']) && is_array($data['profiles'])) {
            foreach ($data['profiles'] as $profile) {
                $profiles[] = SocialProfile::fromArray($profile);
            }
        }

        $location = null;
        if (isset($data['location']) && is_array($data['location'])) {
            $location = Location::fromArray($data['location']);
        }

        return new self(
            name: $data['name'] ?? '',
            label: $data['label'] ?? '',
            image: $data['image'] ?? '',
            email: $data['email'] ?? '',
            phone: $data['phone'] ?? '',
            url: $data['url'] ?? '',
            summary: $data['summary'] ?? '',
            location: $location,
            profiles: $profiles,
        );
    }
}
