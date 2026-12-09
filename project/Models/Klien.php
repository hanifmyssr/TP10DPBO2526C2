<?php
// Model data klien: CRUD dan query terkait.
class Klien
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function all()
    {
        $stmt = $this->db->query('SELECT * FROM klien ORDER BY id_klien ASC');
        return $stmt->fetchAll();
    }

    public function find($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM klien WHERE id_klien = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function exists($id)
    {
        return $this->find($id) !== null;
    }

    public function create(array $data)
    {
        $stmt = $this->db->prepare(
            'INSERT INTO klien (id_klien, nama_perusahaan, nama_kontak, email, no_telepon)
             VALUES (:id_klien, :nama_perusahaan, :nama_kontak, :email, :no_telepon)'
        );
        $stmt->execute([
            ':id_klien' => $data['id_klien'],
            ':nama_perusahaan' => $data['nama_perusahaan'],
            ':nama_kontak' => $data['nama_kontak'],
            ':email' => $data['email'],
            ':no_telepon' => $data['no_telepon'],
        ]);
    }

    public function update($id, array $data)
    {
        $stmt = $this->db->prepare(
            'UPDATE klien
             SET nama_perusahaan = :nama_perusahaan,
                 nama_kontak = :nama_kontak,
                 email = :email,
                 no_telepon = :no_telepon
             WHERE id_klien = :id_klien'
        );
        $stmt->execute([
            ':id_klien' => $id,
            ':nama_perusahaan' => $data['nama_perusahaan'],
            ':nama_kontak' => $data['nama_kontak'],
            ':email' => $data['email'],
            ':no_telepon' => $data['no_telepon'],
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare('DELETE FROM klien WHERE id_klien = :id');
        $stmt->execute([':id' => $id]);
    }

    public function count()
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM klien')->fetchColumn();
    }

    public function options()
    {
        $options = [];
        foreach ($this->all() as $row) {
            $options[$row['id_klien']] = $row['nama_perusahaan'] . ' (' . $row['nama_kontak'] . ')';
        }
        return $options;
    }
}
