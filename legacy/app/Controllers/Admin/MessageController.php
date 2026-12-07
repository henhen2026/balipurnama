<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\Flash;
use App\Core\HttpException;
use App\Core\View;

final class MessageController
{
    public function index(): void
    {
        $status = (string) ($_GET['status'] ?? '');
        $q = trim((string) ($_GET['q'] ?? ''));
        $where = ['1=1'];
        $params = [];
        if (in_array($status, ['new', 'read', 'replied'], true)) {
            $where[] = 'status = ?';
            $params[] = $status;
        }
        if ($q !== '') {
            $where[] = '(name LIKE ? OR email LIKE ? OR phone LIKE ? OR subject LIKE ?)';
            $like = '%' . $q . '%';
            array_push($params, $like, $like, $like, $like);
        }
        $whereSql = implode(' AND ', $where);
        $total = (int) Database::scalar("SELECT COUNT(*) FROM messages WHERE {$whereSql}", $params);
        $perPage = 20;
        $pages = max(1, (int) ceil($total / $perPage));
        $page = max(1, min($pages, (int) ($_GET['page'] ?? 1)));
        $offset = ($page - 1) * $perPage;
        $messages = Database::rows(
            "SELECT * FROM messages WHERE {$whereSql} ORDER BY id DESC LIMIT {$perPage} OFFSET {$offset}",
            $params
        );

        View::render('admin.messages.index', [
            'title'    => 'Pesan Masuk — ' . setting('site_name'),
            'messages' => $messages,
            'status'   => $status,
            'q'        => $q,
            'page'     => $page,
            'pages'    => $pages,
            'total'    => $total,
        ], 'layouts.admin');
    }

    public function show(string $id): void
    {
        $message = Database::row('SELECT * FROM messages WHERE id = ?', [(int) $id]);
        if (!$message) {
            throw new HttpException(404, 'Pesan tidak ditemukan.');
        }
        if ($message['status'] === 'new') {
            Database::update('messages', (int) $id, ['status' => 'read']);
            $message['status'] = 'read';
        }
        View::render('admin.messages.show', [
            'title'   => 'Pesan dari ' . $message['name'] . ' — ' . setting('site_name'),
            'message' => $message,
        ], 'layouts.admin');
    }

    public function markReplied(string $id): void
    {
        $message = Database::row('SELECT * FROM messages WHERE id = ?', [(int) $id]);
        if (!$message) {
            throw new HttpException(404, 'Pesan tidak ditemukan.');
        }
        Database::update('messages', (int) $id, ['status' => 'replied']);
        Flash::add('success', 'Pesan ditandai sudah dibalas.');
        redirect('/admin/pesan/' . (int) $id);
    }

    public function destroy(string $id): void
    {
        $message = Database::row('SELECT * FROM messages WHERE id = ?', [(int) $id]);
        if (!$message) {
            throw new HttpException(404, 'Pesan tidak ditemukan.');
        }
        Database::delete('messages', (int) $id);
        log_activity('message_deleted', 'Menghapus pesan dari ' . $message['name']);
        Flash::add('success', 'Pesan berhasil dihapus.');
        redirect('/admin/pesan');
    }
}
