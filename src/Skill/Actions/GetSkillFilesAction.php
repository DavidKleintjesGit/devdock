<?php

declare(strict_types=1);

namespace Src\Skill\Actions;

use Src\Packages\Cqrs\Command;
use Src\Skill\Contracts\SkillFileSystemRepositoryContract;
use Src\Skill\Contracts\SkillRepositoryContract;
use Src\Skill\Objects\SkillFileEntityCollection;
use Src\Skill\Objects\SkillId;

/**
 * The files in the folder of a skill next to its SKILL.md, by path.
 *
 * @method static SkillFileEntityCollection execute(SkillId $skillId)
 */
class GetSkillFilesAction extends Command
{
	public function __construct(
		public readonly SkillId $skillId,
	) {
	}

	public function handle(
		SkillRepositoryContract $skillRepository,
		SkillFileSystemRepositoryContract $skillFileSystemRepository,
	): SkillFileEntityCollection {
		$skillEntity = $skillRepository->getById($this->skillId);

		return $skillEntity === null
			? SkillFileEntityCollection::fromArray([])
			: $skillFileSystemRepository->getFiles($skillEntity);
	}
}
