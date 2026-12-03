<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTiketinTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'role_name'   => ['type' => 'VARCHAR', 'constraint' => 50, 'unique' => true],
            'description' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('roles', true);

        $this->forge->addField([
            'id'         => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'role_id'    => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 120],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 120, 'unique' => true],
            'password'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'phone'      => ['type' => 'VARCHAR', 'constraint' => 25, 'null' => true],
            'status'     => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'active'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('role_id', 'roles', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('users', true);

        $this->forge->addField([
            'id'            => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'category_name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'slug'          => ['type' => 'VARCHAR', 'constraint' => 120, 'unique' => true],
            'description'   => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('event_categories', true);

        $this->forge->addField([
            'id'           => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'organizer_id' => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true],
            'category_id'  => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true],
            'event_name'   => ['type' => 'VARCHAR', 'constraint' => 180],
            'slug'         => ['type' => 'VARCHAR', 'constraint' => 200, 'unique' => true],
            'description'  => ['type' => 'TEXT', 'null' => true],
            'poster'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'event_date'   => ['type' => 'DATE'],
            'start_time'   => ['type' => 'VARCHAR', 'constraint' => 10],
            'end_time'     => ['type' => 'VARCHAR', 'constraint' => 10],
            'venue'        => ['type' => 'VARCHAR', 'constraint' => 150],
            'address'      => ['type' => 'VARCHAR', 'constraint' => 255],
            'is_popular'   => ['type' => 'INTEGER', 'constraint' => 1, 'default' => 0],
            'status'       => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'published'],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('organizer_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('category_id', 'event_categories', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('events', true);

        $this->forge->addField([
            'id'            => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'event_id'      => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true],
            'ticket_name'   => ['type' => 'VARCHAR', 'constraint' => 80],
            'price'         => ['type' => 'INTEGER', 'constraint' => 11],
            'quota'         => ['type' => 'INTEGER', 'constraint' => 11],
            'reserved_qty'  => ['type' => 'INTEGER', 'constraint' => 11, 'default' => 0],
            'sold_qty'      => ['type' => 'INTEGER', 'constraint' => 11, 'default' => 0],
            'max_per_order' => ['type' => 'INTEGER', 'constraint' => 11, 'default' => 4],
            'status'        => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'active'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('event_id', 'events', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('ticket_categories', true);
    }

    public function down()
    {
        foreach (['ticket_categories', 'events', 'event_categories', 'users', 'roles'] as $t) {
            $this->forge->dropTable($t, true);
        }
    }
}
