<?php
// ViewModel proyek: validasi, CRUD, dan binding view.
class ProyekViewModel extends BaseViewModel
{
    private $model;
    private $klien;

    public function __construct()
    {
        $this->model = new ProyekIT();
        $this->klien = new Klien();
    }

    public function handle()
    {
        $action = $_GET['action'] ?? 'index';

        switch ($action) {
            case 'create':
                return $this->showForm('create');
            case 'edit':
                return $this->showForm('edit', $_GET['id'] ?? '');
            case 'save':
                return $this->save();
            case 'delete':
                return $this->delete($_GET['id'] ?? '');
            default:
                return $this->index();
        }
    }

    private function index()
    {
        $rows = $this->renderRows('proyek_row.html', $this->model->all(), function ($row) {
            $id = urlencode($row['id_proyek']);
            return [
                'id' => $this->e($row['id_proyek']),
                'nama_proyek' => $this->e($row['nama_proyek']),
                'nama_perusahaan' => $this->e($row['nama_perusahaan']),
                'periode' => $this->e($row['tanggal_mulai'] . ' s/d ' . $row['target_selesai']),
                'nilai_kontrak' => $this->e($this->formatRupiah($row['nilai_kontrak'])),
                'status' => $this->e($row['status_proyek']),
                'edit_url' => $this->e('index.php?page=proyek&action=edit&id=' . $id),
                'delete_url' => $this->e('index.php?page=proyek&action=delete&id=' . $id),
            ];
        });

        $content = $this->render('proyek_index.html', [
            'rows' => $rows,
        ]);

        return $this->page('Data Proyek IT', $content, 'proyek');
    }

    private function showForm($mode, $id = '', $data = null, $error = '', $originalId = '')
    {
        if ($data === null) {
            if ($mode === 'edit') {
                $row = $this->model->find($id);
                if ($row === null) {
                    $this->setFlash('error', 'Data proyek tidak ditemukan.');
                    $this->redirect('index.php?page=proyek');
                }
                $data = $row;
                $originalId = $row['id_proyek'];
            } else {
                $data = [
                    'id_proyek' => '',
                    'id_klien' => '',
                    'nama_proyek' => '',
                    'tanggal_mulai' => date('Y-m-d'),
                    'target_selesai' => date('Y-m-d', strtotime('+30 days')),
                    'nilai_kontrak' => '0',
                    'status_proyek' => 'Analisis',
                ];
            }
        }

        $isEdit = $mode === 'edit';
        $klienOptions = $this->options($this->klien->options(), $data['id_klien']);
        $statusOptions = $this->options([
            'Analisis' => 'Analisis',
            'Development' => 'Development',
            'Testing' => 'Testing',
            'Live' => 'Live',
        ], $data['status_proyek']);

        $content = $this->render('proyek_form.html', [
            'form_title' => $isEdit ? 'Edit Proyek IT' : 'Tambah Proyek IT',
            'form_desc' => 'Catat kontrak proyek, klien pemilik, nilai, dan status pengerjaan.',
            'mode' => $this->e($mode),
            'original_id' => $this->e($originalId),
            'id_proyek' => $this->e($data['id_proyek']),
            'id_readonly' => $isEdit ? 'readonly' : '',
            'klien_options' => $klienOptions,
            'nama_proyek' => $this->e($data['nama_proyek']),
            'tanggal_mulai' => $this->e($data['tanggal_mulai']),
            'target_selesai' => $this->e($data['target_selesai']),
            'nilai_kontrak' => $this->e(number_format((float) $data['nilai_kontrak'], 2, '.', '')),
            'status_options' => $statusOptions,
            'error' => $this->errorBox($error),
            'cancel_url' => 'index.php?page=proyek',
        ]);

        return $this->page($isEdit ? 'Edit Proyek IT' : 'Tambah Proyek IT', $content, 'proyek');
    }

    private function save()
    {
        $mode = $_POST['mode'] ?? 'create';
        $originalId = trim($_POST['original_id'] ?? '');

        $data = [
            'id_proyek' => trim($_POST['id_proyek'] ?? ''),
            'id_klien' => trim($_POST['id_klien'] ?? ''),
            'nama_proyek' => trim($_POST['nama_proyek'] ?? ''),
            'tanggal_mulai' => trim($_POST['tanggal_mulai'] ?? ''),
            'target_selesai' => trim($_POST['target_selesai'] ?? ''),
            'nilai_kontrak' => trim($_POST['nilai_kontrak'] ?? '0'),
            'status_proyek' => trim($_POST['status_proyek'] ?? ''),
        ];

        $error = $this->validate($data);
        if ($error !== '') {
            return $this->showForm($mode, '', $data, $error, $originalId);
        }

        if ($mode === 'edit') {
            $this->model->update($originalId, $data);
            $this->setFlash('success', 'Data proyek berhasil diperbarui.');
        } else {
            if ($this->model->exists($data['id_proyek'])) {
                return $this->showForm('create', '', $data, 'ID Proyek sudah digunakan.', '');
            }
            $this->model->create($data);
            $this->setFlash('success', 'Data proyek berhasil ditambahkan.');
        }

        $this->redirect('index.php?page=proyek');
        return '';
    }

    private function delete($id)
    {
        if ($this->model->find($id) === null) {
            $this->setFlash('error', 'Data proyek tidak ditemukan.');
            $this->redirect('index.php?page=proyek');
        }

        try {
            $this->model->delete($id);
            $this->setFlash('success', 'Data proyek dan alokasi tim terkait berhasil dihapus.');
        } catch (PDOException $e) {
            $this->setFlash('error', 'Proyek tidak bisa dihapus karena masih terhubung dengan data lain.');
        }

        $this->redirect('index.php?page=proyek');
        return '';
    }

    private function validate(array $data)
    {
        if ($data['id_proyek'] === '') {
            return 'ID Proyek wajib diisi.';
        }
        if (strlen($data['id_proyek']) > 10) {
            return 'ID Proyek maksimal 10 karakter.';
        }
        if ($data['id_klien'] === '') {
            return 'Klien wajib dipilih.';
        }
        if (!$this->klien->exists($data['id_klien'])) {
            return 'Klien yang dipilih tidak ditemukan.';
        }
        if ($data['nama_proyek'] === '') {
            return 'Nama proyek wajib diisi.';
        }
        if (strlen($data['nama_proyek']) > 150) {
            return 'Nama proyek maksimal 150 karakter.';
        }
        if (!$this->isValidDate($data['tanggal_mulai'])) {
            return 'Tanggal mulai tidak valid.';
        }
        if (!$this->isValidDate($data['target_selesai'])) {
            return 'Target selesai tidak valid.';
        }
        if ($data['target_selesai'] < $data['tanggal_mulai']) {
            return 'Target selesai tidak boleh lebih awal dari tanggal mulai.';
        }
        if (!is_numeric($data['nilai_kontrak']) || (float) $data['nilai_kontrak'] < 0) {
            return 'Nilai kontrak harus berupa angka dan tidak boleh negatif.';
        }
        if (!in_array($data['status_proyek'], ['Analisis', 'Development', 'Testing', 'Live'], true)) {
            return 'Status proyek tidak valid.';
        }
        return '';
    }

    private function isValidDate($value)
    {
        $date = DateTime::createFromFormat('Y-m-d', $value);
        return $date !== false && $date->format('Y-m-d') === $value;
    }
}
