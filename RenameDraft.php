<?php

declare(strict_types=1);

namespace LaravelExamples\OptimisticLocking;

use Illuminate\Database\ConnectionInterface;

final class RenameDraft
{
    public function __construct(private readonly ConnectionInterface $db)
    {
    }

    public function rename(int $workspace, int $id, int $version, string $title): bool
    {
        return $this->db->table('drafts')->where('workspace_id', $workspace)
            ->where('id', $id)->where('version', $version)
            ->increment('version', 1, ['title' => $title]) === 1;
    }
}
