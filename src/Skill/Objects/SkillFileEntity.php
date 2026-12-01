<?php

declare(strict_types=1);

namespace Src\Skill\Objects;

use Src\Packages\ValueObject\ValueObject;

/**
 * A file in the folder of a skill next to its SKILL.md, such as reference
 * material or a script. A binary file comes without contents.
 */
class SkillFileEntity extends ValueObject
{
	public function __construct(
		public readonly string $path,
		public readonly ?string $contents,
	) {
		parent::__construct();
	}

	public function isBinary(): bool
	{
		return $this->contents === null;
	}

	public function isMarkdown(): bool
	{
		return in_array(strtolower(pathinfo($this->path, PATHINFO_EXTENSION)), ['md', 'markdown'], true);
	}
}
