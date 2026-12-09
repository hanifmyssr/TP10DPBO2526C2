<?php
// ViewModel klien: validasi, CRUD, dan binding view.
class KlienViewModel extends BaseViewModel
{
    private $model;

    public function __construct()
    {
        $this->model = new Klien();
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
        $rows = $this->renderRows('klien_row.html', $this->model->all(), function ($row) {
            $id = urlencode($row['id_klien']);
            return [
                'id' => $this->e($row['id_klien']),
                'nama_perusahaan' => $this->e($row['nama_perusahaan']),
                'nama_kontak' => $this->e($row['nama_kontak']),
                'email' => $this->e($row['email']),
                'no_telepon' => $this->e($row['no_telepon']),
                'edit_url' => $this->e('index.php?page=klien&action=edit&id=' . $id),
                'delete_url' => $this->e('index.php?page=klien&action=delete&id=' . $id),
            ];
        });

        $content = $this->render('klien_index.html', [
            'rows' => $rows,
        ]);

        return $this->page('Data Klien', $content, 'klien');
    }

    private function showForm($mode, $id = '', $data = null, $error = '', $originalId = '')
    {
        if ($data === null) {
            if ($mode === 'edit') {
                $row = $this->model->find($id);
                if ($row === null) {
                    $this->setFlash('error', 'Data klien tidak ditemukan.');
                    $this->redirect('index.php?page=klien');
                }
                $data = $row;
                $originalId = $row['id_klien'];
            } else {
                $data = [
                    'id_klien' => '',
                    'nama_perusahaan' => '',
                    'nama_kontak' => '',
                    'email' => '',
                    'no_telepon' => '',
                ];
            }
        }

        $isEdit = $mode === 'edit';

        $content = $this->render('klien_form.html', [
            'form_title' => $isEdit ? 'Edit Klien' : 'Tambah Klien',
            'form_desc' => 'Lengkapi informasi perusahaan dan kontak penanggung jawab.',
            'mode' => $this->e($mode),
            'original_id' => $this->e($originalId),
            'id_klien' => $this->e($data['id_klien']),
            'id_readonly' => $isEdit ? 'readonly' : '',
            'nama_perusahaan' => $this->e($data['nama_perusahaan']),
            'nama_kontak' => $this->e($data['nama_kontak']),
            'email' => $this->e($data['email']),
            'no_telepon' => $this->e($data['no_telepon']),
            'error' => $this->errorBox($error),
            'cancel_url' => 'index.php?page=klien',
        ]);

        return $this->page($isEdit ? 'Edit Klien' : 'Tambah Klien', $content, 'klien');
    }

    private function save()
    {
        $mode = $_POST['mode'] ?? 'create';
        $originalId = trim($_POST['original_id'] ?? '');

        $data = [
            'id_klien' => trim($_POST['id_klien'] ?? ''),
            'nama_perusahaan' => trim($_POST['nama_perusahaan'] ?? ''),
            'nama_kontak' => trim($_POST['nama_kontak'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'no_telepon' => trim($_POST['no_telepon'] ?? ''),
        ];

        $error = $this->validate($data);
        if ($error !== '') {
            return $this->showForm($mode, '', $data, $error, $originalId);
        }

        if ($mode === 'edit') {
            $this->model->update($originalId, $data);
            $this->setFlash('success', 'Data klien berhasil diperbarui.');
        } else {
            if ($this->model->exists($data['id_klien'])) {
                return $this->showForm('create', '', $data, 'ID Klien sudah digunakan.', '');
            }
            $this->model->create($data);
            $this->setFlash('success', 'Data klien berhasil ditambahkan.');
        }

        $this->redirect('index.php?page=klien');
        return '';
    }

    private function delete($id)
    {
        if ($this->model->find($id) === null) {
            $this->setFlash('error', 'Data klien tidak ditemukan.');
            $this->redirect('index.php?page=klien');
        }

        try {
            $this->model->delete($id);
            $this->setFlash('success', 'Data klien berhasil dihapus.');
        } catch (PDOException $e) {
            $this->setFlash('error', 'Klien tidak bisa dihapus karena masih memiliki proyek terkait.');
        }

        $this->redirect('index.php?page=klien');
        return '';
    }

    private function validate(array $data)
    {
        if ($data['id_klien'] === '') {
            return 'ID Klien wajib diisi.';
        }
        if (strlen($data['id_klien']) > 10) {
            return 'ID Klien maksimal 10 karakter.';
        }
        if ($data['nama_perusahaan'] === '') {
            return 'Nama perusahaan wajib diisi.';
        }
        if (strlen($data['nama_perusahaan']) > 100) {
            return 'Nama perusahaan maksimal 100 karakter.';
        }
        if ($data['nama_kontak'] === '') {
            return 'Nama kontak wajib diisi.';
        }
        if ($data['email'] === '') {
            return 'Email wajib diisi.';
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return 'Format email tidak valid.';
        }
        if ($data['no_telepon'] === '') {
            return 'No telepon wajib diisi.';
        }
        return '';
    }
}
