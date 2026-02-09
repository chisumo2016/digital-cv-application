<?php
declare(strict_types=1);

namespace App\DataObjects;

readonly class Resume
{
    /**
     * @param WorkExperience[] $work
     * @param Volunteer[] $volunteer
     * @param Education[] $education
     * @param Award[] $awards
     * @param Certificate[] $certificates
     * @param Publication[] $publications
     * @param Skill[] $skills
     * @param Language[] $languages
     * @param Interest[] $interests
     * @param Reference[] $references
     * @param Project[] $projects
     */
    public function __construct(
        public ?Basics $basics = null,
        public array $work = [],
        public array $volunteer = [],
        public array $education = [],
        public array $awards = [],
        public array $certificates = [],
        public array $publications = [],
        public array $skills = [],
        public array $languages = [],
        public array $interests = [],
        public array $references = [],
        public array $projects = [],
    ) {}