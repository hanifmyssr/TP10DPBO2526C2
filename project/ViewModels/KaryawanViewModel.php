<?php
// ViewModel karyawan: validasi, CRUD, dan binding view.
class KaryawanViewModel extends BaseViewModel
{
    private $model;

    public function __construct()
    {
        $this->model = new KaryawanIT();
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
        $rows = $this->renderRows('karyawan_row.html', $this->model->all(), function ($row) {
            $id = urlencode($row['id_karyawan']);
            return [
                'id' => $this->e($row['id_karyawan']),
                'nama_karyawan' => $this->e($row['nama_karyawan']),
                'peran_keahlian' => $this->e($row['peran_keahlian']),
                'status' => $this->e($row['status_ketersediaan']),
                'edit_url' => $this->e('index.php?page=karyawan&action=edit&id=' . $id),
                'delete_url' => $this->e('index.php?page=karyawan&action=delete&id=' . $id),
            ];
        });

        $content = $this->render('karyawan_index.html', [
            'rows' => $rows,
        ]);

        return $this->page('Data Karyawan IT', $content, 'karyawan');
    }

    private function showForm($mode, $id = '', $data = null, $error = '', $originalId = '')
    {
        if ($data === null) {
            if ($mode === 'edit') {
                $row = $this->model->find($id);
                if ($row === null) {
                    $this->setFlash('error', 'Data karyawan tidak ditemukan.');
                    $this->redirect('index.php?page=karyawan');
                }
                $data = $row;
                $originalId = $row['id_karyawan'];
            } else {
                $data = [
                    'id_karyawan' => '',
                    'nama_karyawan' => '',
                    'peran_keahlian' => '',
                    'status_ketersediaan' => 'Aktif',
                ];
            }
        }

        $isEdit = $mode === 'edit';
        $statusOptions = $this->options([
            'Aktif' => 'Aktif',
            'Sibuk' => 'Sibuk',
            'Idle' => 'Idle',
        ], $data['status_ketersediaan']);

        $content = $this->render('karyawan_form.html', [
            'form_title' => $isEdit ? 'Edit Karyawan IT' : 'Tambah Karyawan IT',
            'form_desc' => 'Catat anggota tim teknis beserta keahlian dan ketersediaannya.',
            'mode' => $this->e($mode),
            'original_id' => $this->e($originalId),
            'id_karyawan' => $this->e($data['id_karyawan']),
            'id_readonly' => $isEdit ? 'readonly' : '',
            'nama_karyawan' => $this->e($data['nama_karyawan']),
            'peran_keahlian' => $this->e($data['peran_keahlian']),
            'status_options' => $statusOptions,
            'error' => $this->errorBox($error),
            'cancel_url' => 'index.php?page=karyawan',
        ]);

        return $this->page($isEdit ? 'Edit Karyawan IT' : 'Tambah Karyawan IT', $content, 'karyawan');
    }

    private function save()
    {
        $mode = $_POST['mode'] ?? 'create';
        $originalId = trim($_POST['original_id'] ?? '');

        $data = [
            'id_karyawan' => trim($_POST['id_karyawan'] ?? ''),
            'nama_karyawan' => trim($_POST['nama_karyawan'] ?? ''),
            'peran_keahlian' => trim($_POST['peran_keahlian'] ?? ''),
            'status_ketersediaan' => trim($_POST['status_ketersediaan'] ?? ''),
        ];

        $error = $this->validate($data);
        if ($error !== '') {
            return $this->showForm($mode, '', $data, $error, $originalId);
        }

        if ($mode === 'edit') {
            $this->model->update($originalId, $data);
            $this->setFlash('success', 'Data karyawan berhasil diperbarui.');
        } else {
            if ($this->model->exists($data['id_karyawan'])) {
                return $this->showForm('create', '', $data, 'ID Karyawan sudah digunakan.', '');
            }
            $this->model->create($data);
            $this->setFlash('success', 'Data karyawan berhasil ditambahkan.');
        }

        $this->redirect('index.php?page=karyawan');
        return '';
    }

    private function delete($id)
    {
        if ($this->model->find($id) === null) {
            $this->setFlash('error', 'Data karyawan tidak ditemukan.');
            $this->redirect('index.php?page=karyawan');
        }

        try {
            $this->model->delete($id);
            $this->setFlash('success', 'Data karyawan berhasil dihapus.');
        } catch (PDOException $e) {
            $this->setFlash('error', 'Karyawan tidak bisa dihapus karena masih dialokasikan ke proyek.');
        }

        $this->redirect('index.php?page=karyawan');
        return '';
    }

    private function validate(array $data)
    {
        if ($data['id_karyawan'] === '') {
            return 'ID Karyawan wajib diisi.';
        }
        if (strlen($data['id_karyawan']) > 10) {
            return 'ID Karyawan maksimal 10 karakter.';
        }
        if ($data['nama_karyawan'] === '') {
            return 'Nama karyawan wajib diisi.';
        }
        if (strlen($data['nama_karyawan']) > 100) {
            return 'Nama karyawan maksimal 100 karakter.';
        }
        if ($data['peran_keahlian'] === '') {
            return 'Peran/keahlian wajib diisi.';
        }
        if (strlen($data['peran_keahlian']) > 50) {
            return 'Peran/keahlian maksimal 50 karakter.';
        }
        if (!in_array($data['status_ketersediaan'], ['Aktif', 'Sibuk', 'Idle'], true)) {
            return 'Status ketersediaan tidak valid.';
        }
        return '';
    }
}
