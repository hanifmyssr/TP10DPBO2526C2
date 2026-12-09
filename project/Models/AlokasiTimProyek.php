<?php
// Model alokasi tim: relasi proyek dan karyawan.
class AlokasiTimProyek
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function all()
    {
        $sql = 'SELECT a.*, p.nama_proyek, p.status_proyek, k.nama_karyawan, k.peran_keahlian
                FROM alokasi_tim_proyek a
                INNER JOIN proyek_it p ON p.id_proyek = a.id_proyek
                INNER JOIN karyawan_it k ON k.id_karyawan = a.id_karyawan
                ORDER BY a.id_alokasi ASC';
        return $this->db->query($sql)->fetchAll();
    }

    public function find($id)
    {
        $sql = 'SELECT a.*, p.nama_proyek, p.status_proyek, k.nama_karyawan, k.peran_keahlian
                FROM alokasi_tim_proyek a
                INNER JOIN proyek_it p ON p.id_proyek = a.id_proyek
                INNER JOIN karyawan_it k ON k.id_karyawan = a.id_karyawan
                WHERE a.id_alokasi = :id
                LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function exists($id)
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM alokasi_tim_proyek WHERE id_alokasi = :id');
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(array $data)
    {
        $stmt = $this->db->prepare(
            'INSERT INTO alokasi_tim_proyek
                (id_alokasi, id_proyek, id_karyawan, peran_di_proyek, jam_kerja_per_minggu)
             VALUES
                (:id_alokasi, :id_proyek, :id_karyawan, :peran_di_proyek, :jam_kerja_per_minggu)'
        );
        $stmt->execute([
            ':id_alokasi' => $data['id_alokasi'],
            ':id_proyek' => $data['id_proyek'],
            ':id_karyawan' => $data['id_karyawan'],
            ':peran_di_proyek' => $data['peran_di_proyek'],
            ':jam_kerja_per_minggu' => $data['jam_kerja_per_minggu'],
        ]);
    }

    public function update($id, array $data)
    {
        $stmt = $this->db->prepare(
            'UPDATE alokasi_tim_proyek
             SET id_proyek = :id_proyek,
                 id_karyawan = :id_karyawan,
                 peran_di_proyek = :peran_di_proyek,
                 jam_kerja_per_minggu = :jam_kerja_per_minggu
             WHERE id_alokasi = :id_alokasi'
        );
        $stmt->execute([
            ':id_alokasi' => $id,
            ':id_proyek' => $data['id_proyek'],
            ':id_karyawan' => $data['id_karyawan'],
            ':peran_di_proyek' => $data['peran_di_proyek'],
            ':jam_kerja_per_minggu' => $data['jam_kerja_per_minggu'],
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare('DELETE FROM alokasi_tim_proyek WHERE id_alokasi = :id');
        $stmt->execute([':id' => $id]);
    }

    public function count()
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM alokasi_tim_proyek')->fetchColumn();
    }
}
