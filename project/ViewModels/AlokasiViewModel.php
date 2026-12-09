<?php
// ViewModel alokasi: validasi, CRUD, dan binding view.
class AlokasiViewModel extends BaseViewModel
{
    private $model;
    private $proyek;
    private $karyawan;

    public function __construct()
    {
        $this->model = new AlokasiTimProyek();
        $this->proyek = new ProyekIT();
        $this->karyawan = new KaryawanIT();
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
        $rows = $this->renderRows('alokasi_row.html', $this->model->all(), function ($row) {
            $id = urlencode($row['id_alokasi']);
            return [
                'id' => $this->e($row['id_alokasi']),
                'nama_proyek' => $this->e($row['nama_proyek']),
                'nama_karyawan' => $this->e($row['nama_karyawan']),
                'peran_di_proyek' => $this->e($row['peran_di_proyek']),
                'jam_kerja' => $this->e($row['jam_kerja_per_minggu']),
                'edit_url' => $this->e('index.php?page=alokasi&action=edit&id=' . $id),
                'delete_url' => $this->e('index.php?page=alokasi&action=delete&id=' . $id),
            ];
        });

        $content = $this->render('alokasi_index.html', [
            'rows' => $rows,
        ]);

        return $this->page('Alokasi Tim Proyek', $content, 'alokasi');
    }

    private function showForm($mode, $id = '', $data = null, $error = '', $originalId = '')
    {
        if ($data === null) {
            if ($mode === 'edit') {
                $row = $this->model->find($id);
                if ($row === null) {
                    $this->setFlash('error', 'Data alokasi tidak ditemukan.');
                    $this->redirect('index.php?page=alokasi');
                }
                $data = $row;
                $originalId = $row['id_alokasi'];
            } else {
                $data = [
                    'id_alokasi' => '',
                    'id_proyek' => '',
                    'id_karyawan' => '',
                    'peran_di_proyek' => '',
                    'jam_kerja_per_minggu' => '0',
                ];
            }
        }

        $isEdit = $mode === 'edit';
        $proyekOptions = $this->options($this->proyek->options(), $data['id_proyek']);
        $karyawanOptions = $this->options($this->karyawan->options(), $data['id_karyawan']);

        $content = $this->render('alokasi_form.html', [
            'form_title' => $isEdit ? 'Edit Alokasi Tim' : 'Tambah Alokasi Tim',
            'form_desc' => 'Hubungkan karyawan ke proyek beserta peran dan beban jam kerjanya.',
            'mode' => $this->e($mode),
            'original_id' => $this->e($originalId),
            'id_alokasi' => $this->e($data['id_alokasi']),
            'id_readonly' => $isEdit ? 'readonly' : '',
            'proyek_options' => $proyekOptions,
            'karyawan_options' => $karyawanOptions,
            'peran_di_proyek' => $this->e($data['peran_di_proyek']),
            'jam_kerja_per_minggu' => $this->e($data['jam_kerja_per_minggu']),
            'error' => $this->errorBox($error),
            'cancel_url' => 'index.php?page=alokasi',
        ]);

        return $this->page($isEdit ? 'Edit Alokasi Tim' : 'Tambah Alokasi Tim', $content, 'alokasi');
    }

    private function save()
    {
        $mode = $_POST['mode'] ?? 'create';
        $originalId = trim($_POST['original_id'] ?? '');

        $data = [
            'id_alokasi' => trim($_POST['id_alokasi'] ?? ''),
            'id_proyek' => trim($_POST['id_proyek'] ?? ''),
            'id_karyawan' => trim($_POST['id_karyawan'] ?? ''),
            'peran_di_proyek' => trim($_POST['peran_di_proyek'] ?? ''),
            'jam_kerja_per_minggu' => trim($_POST['jam_kerja_per_minggu'] ?? '0'),
        ];

        $error = $this->validate($data);
        if ($error !== '') {
            return $this->showForm($mode, '', $data, $error, $originalId);
        }

        if ($mode === 'edit') {
            $this->model->update($originalId, $data);
            $this->setFlash('success', 'Data alokasi berhasil diperbarui.');
        } else {
            if ($this->model->exists($data['id_alokasi'])) {
                return $this->showForm('create', '', $data, 'ID Alokasi sudah digunakan.', '');
            }
            $this->model->create($data);
            $this->setFlash('success', 'Data alokasi berhasil ditambahkan.');
        }

        $this->redirect('index.php?page=alokasi');
        return '';
    }

    private function delete($id)
    {
        if ($this->model->find($id) === null) {
            $this->setFlash('error', 'Data alokasi tidak ditemukan.');
            $this->redirect('index.php?page=alokasi');
        }

        try {
            $this->model->delete($id);
            $this->setFlash('success', 'Data alokasi berhasil dihapus.');
        } catch (PDOException $e) {
            $this->setFlash('error', 'Data alokasi tidak bisa dihapus.');
        }

        $this->redirect('index.php?page=alokasi');
        return '';
    }

    private function validate(array $data)
    {
        if ($data['id_alokasi'] === '') {
            return 'ID Alokasi wajib diisi.';
        }
        if (strlen($data['id_alokasi']) > 10) {
            return 'ID Alokasi maksimal 10 karakter.';
        }
        if ($data['id_proyek'] === '') {
            return 'Proyek wajib dipilih.';
        }
        if (!$this->proyek->exists($data['id_proyek'])) {
            return 'Proyek yang dipilih tidak ditemukan.';
        }
        if ($data['id_karyawan'] === '') {
            return 'Karyawan wajib dipilih.';
        }
        if (!$this->karyawan->exists($data['id_karyawan'])) {
            return 'Karyawan yang dipilih tidak ditemukan.';
        }
        if ($data['peran_di_proyek'] === '') {
            return 'Peran di proyek wajib diisi.';
        }
        if (strlen($data['peran_di_proyek']) > 50) {
            return 'Peran di proyek maksimal 50 karakter.';
        }
        if (filter_var($data['jam_kerja_per_minggu'], FILTER_VALIDATE_INT) === false) {
            return 'Jam kerja per minggu harus berupa angka bulat.';
        }
        if ((int) $data['jam_kerja_per_minggu'] < 0 || (int) $data['jam_kerja_per_minggu'] > 168) {
            return 'Jam kerja per minggu harus di antara 0 dan 168.';
        }
        return '';
    }
}
