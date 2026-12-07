<?php

declare(strict_types=1);

namespace Src\Worktree\Objects;

use Src\Packages\ValueObject\ValueObject;

/**
 * How a branch stands against the main line on origin: how far behind it is,
 * and which files would clash if the two came together now, both for the
 * branch here and for the branch on origin that its pull request merges.
 */
class BranchStandingObject extends ValueObject
{
	public function __construct(
		public readonly int $behind,
		public readonly array $conflictedFiles,
		public readonly string $targetBranch,
		public readonly array $pushedConflictedFiles = [],
	) {
		parent::__construct();
	}

	public static function from(array $data): self
	{
		return new self(
			behind: (int) ($data['behind'] ?? 0),
			conflictedFiles: array_values((array) ($data['conflicted_files'] ?? [])),
			targetBranch: (string) ($data['target_branch'] ?? 'master'),
			pushedConflictedFiles: array_values((array) ($data['pushed_conflicted_files'] ?? [])),
		);
	}

	public function hasConflict(): bool
	{
		return $this->conflictedFiles !== [];
	}

	/**
	 * The pull request clashes with its target while the branch here already
	 * fits: a rebase that is not pushed yet.
	 */
	public function isSolvedOnlyHere(): bool
	{
		return $this->pushedConflictedFiles !== [] && $this->conflictedFiles === [];
	}
}
