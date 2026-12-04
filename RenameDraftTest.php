<?php

declare(strict_types=1);

namespace LaravelExamples\OptimisticLocking\Tests;

use LaravelExamples\OptimisticLocking\RenameDraft;
use Illuminate\Database\ConnectionInterface;
use PHPUnit\Framework\TestCase;

final class RenameDraftTest extends TestCase
{
    private \Illuminate\Database\Connection $db;

    protected function setUp(): void
    {
        $manager = new \Illuminate\Database\Capsule\Manager();
        $manager->addConnection(['driver' => 'sqlite', 'database' => ':memory:']);
        $this->db = $manager->getConnection();
        $this->db->getPdo()->exec("CREATE TABLE drafts (id INTEGER PRIMARY KEY, workspace_id INTEGER NOT NULL, title TEXT NOT NULL, version INTEGER NOT NULL DEFAULT 0)");
    }

    public function test_rejects_a_stale_version_without_overwriting(): void
    {
        $this->db->table('drafts')->insert(['id' => 1, 'workspace_id' => 7, 'title' => 'First']);
        $draft = new RenameDraft($this->db);
        self::assertTrue($draft->rename(7, 1, 0, 'New'));
        self::assertFalse($draft->rename(7, 1, 0, 'Stale'));
        self::assertFalse($draft->rename(8, 1, 1, 'Other workspace'));
        self::assertSame('New', $this->db->table('drafts')->value('title'));
    }
}
