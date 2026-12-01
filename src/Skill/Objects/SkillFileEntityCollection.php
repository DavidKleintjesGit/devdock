<?php

declare(strict_types=1);

namespace Src\Skill\Objects;

use Src\Packages\ValueObject\ValueObjectCollection;

class SkillFileEntityCollection extends ValueObjectCollection
{
	protected function __construct(SkillFileEntity ...$skillFileEntities)
	{
	}
}
