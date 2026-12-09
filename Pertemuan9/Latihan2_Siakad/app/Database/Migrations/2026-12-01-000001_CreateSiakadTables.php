<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSiakadTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 120, 'unique' => true],
            'password'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'role'       => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'mahasiswa'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('users', true);

        $this->forge->addField([
            'id'         => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nidn'       => ['type' => 'VARCHAR', 'constraint' => 20, 'unique' => true],
            'nama'       => ['type' => 'VARCHAR', 'constraint' => 120],
            'bidang'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 120],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('dosen', true);

        $this->forge->addField([
            'id'         => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nim'        => ['type' => 'VARCHAR', 'constraint' => 20, 'unique' => true],
            'nama'       => ['type' => 'VARCHAR', 'constraint' => 120],
            'prodi'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'angkatan'   => ['type' => 'INTEGER', 'constraint' => 4],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 120],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('mahasiswa', true);

        $this->forge->addField([
            'id'         => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'kode_mk'    => ['type' => 'VARCHAR', 'constraint' => 20, 'unique' => true],
            'nama_mk'    => ['type' => 'VARCHAR', 'constraint' => 150],
            'sks'        => ['type' => 'INTEGER', 'constraint' => 2],
            'semester'   => ['type' => 'INTEGER', 'constraint' => 2],
            'dosen_id'   => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('dosen_id', 'dosen', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('matakuliah', true);

        $this->forge->addField([
            'id'             => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'mahasiswa_id'   => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true],
            'matakuliah_id'  => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true],
            'tahun_akademik' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => '2026/2027 Ganjil'],
            'nilai_huruf'    => ['type' => 'VARCHAR', 'constraint' => 5, 'null' => true],
            'nilai_angka'    => ['type' => 'DECIMAL', 'constraint' => '4,2', 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('mahasiswa_id', 'mahasiswa', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('matakuliah_id', 'matakuliah', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('krs', true);
    }

    public function down()
    {
        $this->forge->dropTable('krs', true);
        $this->forge->dropTable('matakuliah', true);
        $this->forge->dropTable('mahasiswa', true);
        $this->forge->dropTable('dosen', true);
        $this->forge->dropTable('users', true);
    }
}
