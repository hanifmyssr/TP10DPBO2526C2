<?php
// Model data proyek IT beserta relasi ke klien.
class ProyekIT
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function all()
    {
        $sql = 'SELECT p.*, k.nama_perusahaan
                FROM proyek_it p
                INNER JOIN klien k ON k.id_klien = p.id_klien
                ORDER BY p.id_proyek ASC';
        return $this->db->query($sql)->fetchAll();
    }

    public function find($id)
    {
        $sql = 'SELECT p.*, k.nama_perusahaan
                FROM proyek_it p
                INNER JOIN klien k ON k.id_klien = p.id_klien
                WHERE p.id_proyek = :id
                LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function exists($id)
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM proyek_it WHERE id_proyek = :id');
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(array $data)
    {
        $stmt = $this->db->prepare(
            'INSERT INTO proyek_it
                (id_proyek, id_klien, nama_proyek, tanggal_mulai, target_selesai, nilai_kontrak, status_proyek)
             VALUES
                (:id_proyek, :id_klien, :nama_proyek, :tanggal_mulai, :target_selesai, :nilai_kontrak, :status_proyek)'
        );
        $stmt->execute([
            ':id_proyek' => $data['id_proyek'],
            ':id_klien' => $data['id_klien'],
            ':nama_proyek' => $data['nama_proyek'],
            ':tanggal_mulai' => $data['tanggal_mulai'],
            ':target_selesai' => $data['target_selesai'],
            ':nilai_kontrak' => $data['nilai_kontrak'],
            ':status_proyek' => $data['status_proyek'],
        ]);
    }

    public function update($id, array $data)
    {
        $stmt = $this->db->prepare(
            'UPDATE proyek_it
             SET id_klien = :id_klien,
                 nama_proyek = :nama_proyek,
                 tanggal_mulai = :tanggal_mulai,
                 target_selesai = :target_selesai,
                 nilai_kontrak = :nilai_kontrak,
                 status_proyek = :status_proyek
             WHERE id_proyek = :id_proyek'
        );
        $stmt->execute([
            ':id_proyek' => $id,
            ':id_klien' => $data['id_klien'],
            ':nama_proyek' => $data['nama_proyek'],
            ':tanggal_mulai' => $data['tanggal_mulai'],
            ':target_selesai' => $data['target_selesai'],
            ':nilai_kontrak' => $data['nilai_kontrak'],
            ':status_proyek' => $data['status_proyek'],
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare('DELETE FROM proyek_it WHERE id_proyek = :id');
        $stmt->execute([':id' => $id]);
    }

    public function count()
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM proyek_it')->fetchColumn();
    }

    public function options()
    {
        $options = [];
        foreach ($this->all() as $row) {
            $options[$row['id_proyek']] = $row['nama_proyek'] . ' - ' . $row['nama_perusahaan'];
        }
        return $options;
    }
}
