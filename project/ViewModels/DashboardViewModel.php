<?php
// ViewModel dashboard: ringkasan jumlah data.
class DashboardViewModel extends BaseViewModel
{
    public function handle()
    {
        $klien = new Klien();
        $karyawan = new KaryawanIT();
        $proyek = new ProyekIT();
        $alokasi = new AlokasiTimProyek();

        $content = $this->render('dashboard.html', [
            'total_klien' => $this->e($klien->count()),
            'total_karyawan' => $this->e($karyawan->count()),
            'total_proyek' => $this->e($proyek->count()),
            'total_alokasi' => $this->e($alokasi->count()),
        ]);

        return $this->page('Dashboard', $content, 'dashboard');
    }
}
