<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Flash;
use App\Core\HttpException;
use App\Core\Upload;
use App\Core\Validator;
use App\Core\View;

final class CrudController
{
    private array $resources;

    public function __construct()
    {
        $this->resources = require BASE_PATH . '/app/Support/resources.php';
    }

    public function index(string $slug): void
    {
        $config = $this->resource($slug);
        $table = $config['table'];
        $search = $config['search'] ?? [];
        $q = trim((string) ($_GET['q'] ?? ''));
        $where = '1=1';
        $params = [];
        if ($q !== '' && $search !== []) {
            $parts = [];
            foreach ($search as $column) {
                $parts[] = $column . ' LIKE ?';
                $params[] = '%' . $q . '%';
            }
            $where = '(' . implode(' OR ', $parts) . ')';
        }

        $total = (int) Database::scalar("SELECT COUNT(*) FROM {$table} WHERE {$where}", $params);
        $perPage = 25;
        $pages = max(1, (int) ceil($total / $perPage));
        $page = max(1, min($pages, (int) ($_GET['page'] ?? 1)));
        $offset = ($page - 1) * $perPage;
        $rows = Database::rows(
            "SELECT * FROM {$table} WHERE {$where} ORDER BY {$config['order']} LIMIT {$perPage} OFFSET {$offset}",
            $params
        );
        if (isset($config['decorate']) && is_callable($config['decorate'])) {
            $rows = array_map($config['decorate'], $rows);
        }

        View::render('admin.crud.index', [
            'title'      => $config['title'] . ' — ' . setting('site_name'),
            'resource'   => $slug,
            'config'     => $config,
            'rows'       => $rows,
            'q'          => $q,
            'page'       => $page,
            'pages'      => $pages,
            'total'      => $total,
        ], 'layouts.admin');
    }

    public function create(string $slug): void
    {
        $config = $this->resource($slug);
        View::render('admin.crud.form', [
            'title'    => 'Tambah ' . $config['singular'] . ' — ' . setting('site_name'),
            'resource' => $slug,
            'config'   => $config,
            'record'   => null,
            'fields'   => $this->fieldsForView($config, null),
        ], 'layouts.admin');
    }

    public function store(string $slug): void
    {
        $config = $this->resource($slug);
        $this->save($slug, $config, null);
    }

    public function edit(string $slug, string $id): void
    {
        $config = $this->resource($slug);
        $record = Database::row("SELECT * FROM {$config['table']} WHERE id = ?", [(int) $id]);
        if (!$record) {
            throw new HttpException(404, $config['singular'] . ' tidak ditemukan.');
        }
        View::render('admin.crud.form', [
            'title'    => 'Edit ' . $config['singular'] . ' — ' . setting('site_name'),
            'resource' => $slug,
            'config'   => $config,
            'record'   => $record,
            'fields'   => $this->fieldsForView($config, $record),
        ], 'layouts.admin');
    }

    public function update(string $slug, string $id): void
    {
        $config = $this->resource($slug);
        $record = Database::row("SELECT * FROM {$config['table']} WHERE id = ?", [(int) $id]);
        if (!$record) {
            throw new HttpException(404, $config['singular'] . ' tidak ditemukan.');
        }
        $this->save($slug, $config, $record);
    }

    public function destroy(string $slug, string $id): void
    {
        $config = $this->resource($slug);
        if ($slug === 'akun') {
            if ((int) $id === Auth::id()) {
                Flash::add('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
                redirect('/admin/' . $slug);
            }
            $superadmins = (int) Database::scalar("SELECT COUNT(*) FROM admins WHERE role = 'superadmin' AND is_active = 1");
            $target = Database::row('SELECT * FROM admins WHERE id = ?', [(int) $id]);
            if ($target && $target['role'] === 'superadmin' && $superadmins <= 1) {
                Flash::add('error', 'Minimal harus ada satu akun superadmin aktif.');
                redirect('/admin/' . $slug);
            }
        }

        $record = Database::row("SELECT * FROM {$config['table']} WHERE id = ?", [(int) $id]);
        if (!$record) {
            throw new HttpException(404, $config['singular'] . ' tidak ditemukan.');
        }

        try {
            Database::delete($config['table'], (int) $id);
        } catch (\PDOException $e) {
            Flash::add('error', 'Data ini masih terhubung dengan data lain sehingga tidak dapat dihapus. Nonaktifkan saja datanya.');
            redirect('/admin/' . $slug);
        }

        foreach ($config['fields'] as $name => $field) {
            if (($field['type'] ?? '') === 'image' && !empty($record[$name])) {
                Upload::delete((string) $record[$name]);
            }
        }
        log_activity('crud_delete', 'Menghapus ' . $config['singular'] . ' #' . $id);
        Flash::add('success', $config['singular'] . ' berhasil dihapus.');
        redirect('/admin/' . $slug);
    }

    private function save(string $slug, array $config, ?array $record): void
    {
        $isEdit = $record !== null;
        $id = $isEdit ? (int) $record['id'] : 0;
        $formUrl = '/admin/' . $slug . ($isEdit ? '/' . $id . '/edit' : '/baru');

        $raw = [];
        $rules = [];
        foreach ($config['fields'] as $name => $field) {
            $type = $field['type'] ?? 'text';
            if ($type === 'image') {
                continue;
            }
            if ($type === 'password') {
                continue;
            }
            if ($type === 'checkbox') {
                $raw[$name] = isset($_POST[$name]) ? 1 : 0;
                continue;
            }
            $value = $_POST[$name] ?? null;
            if (is_string($value)) {
                $value = trim($value);
            }
            $raw[$name] = $value === '' ? null : $value;
            if (!empty($field['rules'])) {
                $rule = (string) $field['rules'];
                if ($type === 'password' && $isEdit) {
                    $rule = str_replace('required|', '', $rule);
                }
                $rules[$name] = ['label' => $field['label'] ?? $name, 'rules' => $rule];
            }
        }

        $validated = Validator::validate($raw, $rules);
        $errors = $validated['errors'];
        $data = array_merge($raw, $validated['data']);

        // Password handling
        $password = (string) ($_POST['password'] ?? '');
        if (isset($config['fields']['password'])) {
            if ($password !== '') {
                if (strlen($password) < 8) {
                    $errors['password'] = 'Kata sandi minimal 8 karakter.';
                } else {
                    $data['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
                }
            } elseif (!$isEdit) {
                $errors['password'] = 'Kata sandi wajib diisi untuk akun baru.';
            }
        }

        // Auto slug + uniqueness
        foreach ($config['fields'] as $name => $field) {
            if (!empty($field['auto_from'])) {
                if (empty($data[$name])) {
                    $data[$name] = slugify((string) ($data[$field['auto_from']] ?? $name));
                }
            }
            if (!empty($field['unique']) && isset($data[$name]) && $data[$name] !== null) {
                $value = (string) $data[$name];
                $sql = "SELECT COUNT(*) FROM {$config['table']} WHERE {$name} = ?";
                $params = [$value];
                if ($id > 0) {
                    $sql .= ' AND id != ?';
                    $params[] = $id;
                }
                $exists = (int) Database::scalar($sql, $params);
                if ($exists && ($field['unique_suffix'] ?? true) === false) {
                    $errors[$name] = ($field['label'] ?? ucfirst($name)) . ' tersebut sudah digunakan.';
                } elseif ($exists) {
                    $data[$name] = $this->uniqueValue($config['table'], $name, $value, $id);
                }
            }
        }

        // Image uploads
        $oldImages = [];
        foreach ($config['fields'] as $name => $field) {
            if (($field['type'] ?? '') !== 'image') {
                continue;
            }
            $file = $_FILES[$name] ?? null;
            $hasFile = $file && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
            if ($hasFile) {
                $upload = Upload::save($file, 'content', 'image');
                if (!$upload['ok']) {
                    $errors[$name] = $upload['error'] ?? 'Gagal mengunggah gambar.';
                } else {
                    $data[$name] = $upload['path'];
                    if ($isEdit && !empty($record[$name])) {
                        $oldImages[] = (string) $record[$name];
                    }
                }
            } elseif (!$isEdit && !empty($field['required_on_create'])) {
                $errors[$name] = ($field['label'] ?? 'Gambar') . ' wajib diunggah.';
            }
        }

        if ($errors) {
            flash_old($_POST);
            flash_errors($errors);
            redirect($formUrl);
        }

        if (isset($config['before_save']) && is_callable($config['before_save'])) {
            $data = $config['before_save']($data);
        }

        if (!$isEdit && !empty($config['created_at'])) {
            $data['created_at'] = now();
        }
        if (!empty($config['updated_at'])) {
            $data['updated_at'] = now();
        }

        try {
            if ($isEdit) {
                Database::update($config['table'], $id, $data);
            } else {
                Database::insert($config['table'], $data);
            }
        } catch (\PDOException $e) {
            error_log('[BP99 crud] ' . $e->getMessage());
            if (str_contains(strtolower($e->getMessage()), 'unique') || str_contains($e->getMessage(), 'Duplicate')) {
                Flash::add('error', 'Data dengan nilai unik tersebut sudah ada. Periksa kembali isian Anda.');
            } else {
                Flash::add('error', 'Data gagal disimpan. Pastikan semua isian valid dan tidak terhubung dengan data yang tidak ada.');
            }
            flash_old($_POST);
            redirect($formUrl);
        }

        foreach ($oldImages as $old) {
            Upload::delete($old);
        }
        log_activity('crud_save', ($isEdit ? 'Mengubah ' : 'Menambah ') . $config['singular'] . ' #' . ($isEdit ? $id : 'baru'));
        Flash::add('success', $config['singular'] . ' berhasil ' . ($isEdit ? 'diperbarui' : 'ditambahkan') . '.');
        redirect('/admin/' . $slug);
    }

    private function uniqueValue(string $table, string $column, string $value, int $ignoreId): string
    {
        $candidate = $value;
        $suffix = 2;
        while (true) {
            $sql = "SELECT COUNT(*) FROM {$table} WHERE {$column} = ?";
            $params = [$candidate];
            if ($ignoreId > 0) {
                $sql .= ' AND id != ?';
                $params[] = $ignoreId;
            }
            if (!(int) Database::scalar($sql, $params)) {
                return $candidate;
            }
            $candidate = $value . '-' . $suffix;
            $suffix++;
            if ($suffix > 100) {
                return $value . '-' . bin2hex(random_bytes(2));
            }
        }
    }

    private function resource(string $slug): array
    {
        if (!isset($this->resources[$slug])) {
            throw new HttpException(404, 'Modul admin tidak ditemukan.');
        }
        $config = $this->resources[$slug];
        if (!empty($config['superadmin_only'])) {
            $user = Auth::user();
            if (!$user || $user['role'] !== 'superadmin') {
                throw new HttpException(403, 'Hanya superadmin yang dapat mengakses modul ini.');
            }
        }
        return $config;
    }

    /**
     * @return array<string,array<string,mixed>>
     */
    private function fieldsForView(array $config, ?array $record): array
    {
        $fields = [];
        foreach ($config['fields'] as $name => $field) {
            $options = $field['options'] ?? [];
            if (is_string($options) && function_exists($options)) {
                $options = $options();
            }
            $value = old($name, $record[$name] ?? ($field['default'] ?? ''));
            if (($field['type'] ?? '') === 'datetime' && is_string($value) && $value !== '') {
                $value = str_replace(' ', 'T', substr($value, 0, 16));
            }
            if (($field['type'] ?? '') === 'password') {
                $value = '';
            }
            $fields[$name] = array_merge($field, [
                'name'    => $name,
                'options' => is_array($options) ? $options : [],
                'value'   => $value,
                'error'   => error_for($name),
            ]);
        }
        return $fields;
    }
}
