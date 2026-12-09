<?php
// Base ViewModel: binding template dan helper tampilan.
abstract class BaseViewModel
{
    protected function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    protected function render($template, array $data = [])
    {
        $path = dirname(__DIR__) . '/Views/' . $template;
        if (!is_file($path)) {
            throw new RuntimeException('Template tidak ditemukan: ' . $template);
        }
        return $this->renderString(file_get_contents($path), $data);
    }

    protected function renderString($html, array $data)
    {
        foreach ($data as $key => $value) {
            $html = str_replace('{{' . $key . '}}', (string) $value, $html);
        }
        return $html;
    }

    protected function renderRows($template, array $rows, callable $mapper)
    {
        $path = dirname(__DIR__) . '/Views/' . $template;
        if (!is_file($path)) {
            throw new RuntimeException('Template tidak ditemukan: ' . $template);
        }
        $rowTemplate = file_get_contents($path);
        $html = '';
        foreach ($rows as $row) {
            $html .= $this->renderString($rowTemplate, $mapper($row));
        }
        return $html;
    }

    protected function options(array $items, $selected = null)
    {
        $html = '';
        foreach ($items as $value => $label) {
            $isSelected = (string) $value === (string) $selected ? ' selected' : '';
            $html .= '<option value="' . $this->e($value) . '"' . $isSelected . '>'
                . $this->e($label) . '</option>';
        }
        return $html;
    }

    protected function page($title, $content, $active = '')
    {
        $data = [
            'title' => $this->e($title),
            'content' => $content,
            'flash' => $this->flash(),
        ];
        foreach (['dashboard', 'klien', 'karyawan', 'proyek', 'alokasi'] as $nav) {
            $data['nav_' . $nav] = $nav === $active ? 'active' : '';
        }
        return $this->render('layout.html', $data);
    }

    protected function setFlash($type, $message)
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    protected function flash()
    {
        if (empty($_SESSION['flash'])) {
            return '';
        }
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        $class = $flash['type'] === 'error' ? 'flash flash-error' : 'flash flash-success';
        return '<div class="' . $class . '">' . $this->e($flash['message']) . '</div>';
    }

    protected function redirect($url)
    {
        header('Location: ' . $url);
        exit;
    }

    protected function formatRupiah($value)
    {
        return 'Rp ' . number_format((float) $value, 2, ',', '.');
    }

    protected function errorBox($message)
    {
        if ($message === '') {
            return '';
        }
        return '<div class="flash flash-error">' . $this->e($message) . '</div>';
    }
}
