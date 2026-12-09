<?php
// Model data karyawan IT: CRUD dan query terkait.
class KaryawanIT
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function all()
    {
        $stmt = $this->db->query('SELECT * FROM karyawan_it ORDER BY id_karyawan ASC');
        return $stmt->fetchAll();
    }

    public function find($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM karyawan_it WHERE id_karyawan = :id LIMIT 1');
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
            'INSERT INTO karyawan_it (id_karyawan, nama_karyawan, peran_keahlian, status_ketersediaan)
             VALUES (:id_karyawan, :nama_karyawan, :peran_keahlian, :status_ketersediaan)'
        );
        $stmt->execute([
            ':id_karyawan' => $data['id_karyawan'],
            ':nama_karyawan' => $data['nama_karyawan'],
            ':peran_keahlian' => $data['peran_keahlian'],
            ':status_ketersediaan' => $data['status_ketersediaan'],
        ]);
    }

    public function update($id, array $data)
    {
        $stmt = $this->db->prepare(
            'UPDATE karyawan_it
             SET nama_karyawan = :nama_karyawan,
                 peran_keahlian = :peran_keahlian,
                 status_ketersediaan = :status_ketersediaan
             WHERE id_karyawan = :id_karyawan'
        );
        $stmt->execute([
            ':id_karyawan' => $id,
            ':nama_karyawan' => $data['nama_karyawan'],
            ':peran_keahlian' => $data['peran_keahlian'],
            ':status_ketersediaan' => $data['status_ketersediaan'],
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare('DELETE FROM karyawan_it WHERE id_karyawan = :id');
        $stmt->execute([':id' => $id]);
    }

    public function count()
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM karyawan_it')->fetchColumn();
    }

    public function options()
    {
        $options = [];
        foreach ($this->all() as $row) {
            $options[$row['id_karyawan']] = $row['nama_karyawan'] . ' - ' . $row['peran_keahlian'];
        }
        return $options;
    }
}
