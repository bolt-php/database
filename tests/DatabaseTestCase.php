<?php

namespace framework\tests;

use framework\db\drivers\SqliteDriver;
use framework\db\QueryBuilder;
use PHPUnit\Framework\TestCase;

abstract class DatabaseTestCase extends TestCase
{
    protected QueryBuilder $db;

    protected function setUp(): void
    {
        parent::setUp();

        // Build the database directly — no application container needed
        $this->db = new QueryBuilder(new SqliteDriver([
            'database' => ':memory:',
        ]));

        $this->db->init();

        // Set up the schema for the test
        $this->createSchema();
    }

    /**
     * Convenience accessor so subclasses can call $this->db() as well as $this->db.
     */
    protected function db(): QueryBuilder
    {
        return $this->db;
    }

    /**
     * Override this method in your test class to define the database schema.
     * Example:
     * $this->db()->execute("CREATE TABLE users (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT, email TEXT)");
     */
    protected function createSchema(): void
    {
    }

    protected function tearDown(): void
    {
        $this->db->conn()->disconnect();
        parent::tearDown();
    }
}
