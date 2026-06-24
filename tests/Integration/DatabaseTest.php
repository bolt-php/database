<?php

namespace framework\tests\Integration;

use framework\tests\DatabaseTestCase;

class DatabaseTest extends DatabaseTestCase
{
    protected function createSchema(): void
    {
        // SQLite syntax for auto-incrementing primary key
        $this->db()->execute("CREATE TABLE users (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT, email TEXT)");
    }

    public function testInsertAndSelect(): void
    {
        $this->db()->insert('users', ['name' => 'John Doe', 'email' => 'john@example.com']);

        $result = $this->db()->select('*')->from('users')->where('name', 'John Doe')->first();

        $this->assertEquals('John Doe', $result['name']);
        $this->assertEquals('john@example.com', $result['email']);
    }

    public function testMultipleInsertAndCount(): void
    {
        $this->db()->insert('users', ['name' => 'Alice', 'email' => 'alice@example.com']);
        $this->db()->insert('users', ['name' => 'Bob',   'email' => 'bob@example.com']);

        $rows = $this->db()->select('*')->from('users')->all();

        $this->assertCount(2, $rows);
    }

    public function testInsertAndDelete(): void
    {
        $this->db()->insert('users', ['name' => 'Jane Doe', 'email' => 'jane@example.com']);

        $inserted = $this->db()->select('*')->from('users')->where('name', 'Jane Doe')->first();
        $this->assertNotEmpty($inserted);

        $this->db()->delete('users')->where('name', 'Jane Doe')->execute();

        $deleted = $this->db()->select('*')->from('users')->where('name', 'Jane Doe')->first();
        $this->assertNull($deleted);
    }
}
