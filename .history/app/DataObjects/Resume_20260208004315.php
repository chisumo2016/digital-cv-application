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

    public static function fromArray(array $data): self
    {
        $basics = null;
        if (isset($data['basics']) && is_array($data['basics'])) {
            $basics = Basics::fromArray($data['basics']);
        }

        $work = [];
        if (isset($data['work']) && is_array($data['work'])) {
            foreach ($data['work'] as $item) {
                $work[] = WorkExperience::fromArray($item);
            }
        }

        $volunteer = [];
        if (isset($data['volunteer']) && is_array($data['volunteer'])) {
            foreach ($data['volunteer'] as $item) {
                $volunteer[] = Volunteer::fromArray($item);
            }
        }

        $education = [];
        if (isset($data['education']) && is_array($data['education'])) {
            foreach ($data['education'] as $item) {
                $education[] = Education::fromArray($item);
            }
        }

        $awards = [];
        if (isset($data['awards']) && is_array($data['awards'])) {
            foreach ($data['awards'] as $item) {
                $awards[] = Award::fromArray($item);
            }
        }

        $certificates = [];
        if (isset($data['certificates']) && is_array($data['certificates'])) {
            foreach ($data['certificates'] as $item) {
                $certificates[] = Certificate::fromArray($item);
            }
        }

        $publications = [];
        if (isset($data['publications']) && is_array($data['publications'])) {
            foreach ($data['publications'] as $item) {
                $publications[] = Publication::fromArray($item);
            }
        }

        $skills = [];
        if (isset($data['skills']) && is_array($data['skills'])) {
            foreach ($data['skills'] as $item) {
                $skills[] = Skill::fromArray($item);
            }
        }

        $languages = [];
        if (isset($data['languages']) && is_array($data['languages'])) {
            foreach ($data['languages'] as $item) {
                $languages[] = Language::fromArray($item);
            }
        }

        $interests = [];
        if (isset($data['interests']) && is_array($data['interests'])) {
            foreach ($data['interests'] as $item) {
                $interests[] = Interest::fromArray($item);
            }
        }

        $references = [];
        if (isset($data['references']) && is_array($data['references'])) {
            foreach ($data['references'] as $item) {
                $references[] = Reference::fromArray($item);
            }
        }

        $projects = [];
        if (isset($data['projects']) && is_array($data['projects'])) {
            foreach ($data['projects'] as $item) {
                $projects[] = Project::fromArray($item);
            }
        }

        return new self(
            basics: $basics,
            work: $work,
            volunteer: $volunteer,
            education: $education,
            awards: $awards,
            certificates: $certificates,
            publications: $publications,
            skills: $skills,
            languages: $languages,
            interests: $interests,
            references: $references,
            projects: $projects,
        );
    }
}
