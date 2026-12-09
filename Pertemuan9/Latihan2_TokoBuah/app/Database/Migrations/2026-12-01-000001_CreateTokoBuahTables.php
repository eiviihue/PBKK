<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTokoBuahTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 120, 'unique' => true],
            'password'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'role'       => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'customer'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('users', true);

        $this->forge->addField([
            'id'         => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama_buah'  => ['type' => 'VARCHAR', 'constraint' => 120],
            'kategori'   => ['type' => 'VARCHAR', 'constraint' => 60],
            'harga'      => ['type' => 'INTEGER', 'constraint' => 11],
            'satuan'     => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'kg'],
            'stok'       => ['type' => 'INTEGER', 'constraint' => 11, 'default' => 0],
            'gambar'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'deskripsi'  => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('buah', true);

        $this->forge->addField([
            'id'            => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'       => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true],
            'kode_order'    => ['type' => 'VARCHAR', 'constraint' => 40, 'unique' => true],
            'nama_penerima' => ['type' => 'VARCHAR', 'constraint' => 100],
            'alamat'        => ['type' => 'TEXT'],
            'total_harga'   => ['type' => 'INTEGER', 'constraint' => 11],
            'status'        => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'Diproses'],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('pesanan', true);

        $this->forge->addField([
            'id'         => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'pesanan_id' => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true],
            'buah_id'    => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true],
            'nama_buah'  => ['type' => 'VARCHAR', 'constraint' => 120],
            'harga'      => ['type' => 'INTEGER', 'constraint' => 11],
            'qty'        => ['type' => 'INTEGER', 'constraint' => 11],
            'subtotal'   => ['type' => 'INTEGER', 'constraint' => 11],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('pesanan_detail', true);
    }

    public function down()
    {
        $this->forge->dropTable('pesanan_detail', true);
        $this->forge->dropTable('pesanan', true);
        $this->forge->dropTable('buah', true);
        $this->forge->dropTable('users', true);
    }
}
