<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use PDO;

class AnnouncementController extends Controller
{
    public function index(Request $request): Response
    {
        $db = Database::connect();
        // Auto-remove announcements past their expiry date (no manual cleanup needed)
        $db->exec("DELETE FROM `announcements` WHERE `expires_at` IS NOT NULL AND `expires_at` < CURDATE()");

        $stmt = $db->query("
            SELECT a.*, u.name AS creator_name,
                   (SELECT COUNT(*) FROM `announcement_reads` WHERE `announcement_id` = a.id) AS read_count
            FROM `announcements` a
            JOIN `users` u ON u.id = a.created_by
            ORDER BY a.created_at DESC
        ");
        $announcements = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        return $this->render('admin/announcements/index', [
            'title' => 'Pengumuman & Broadcast Kost',
            'announcements' => $announcements,
            'user' => Session::get('user'),
        ]);
    }

    public function store(Request $request): Response
    {
        $validated = $this->validate($request, [
            'title' => 'required|max:200',
            'content' => 'required',
        ]);

        $user = Session::get('user');
        $db = Database::connect();

        $title = trim((string)$validated['title']);
        $content = trim((string)$validated['content']);
        $expiresRaw = trim((string)$request->post('expires_at', ''));
        $expiresAt = preg_match('/^\d{4}-\d{2}-\d{2}$/', $expiresRaw) ? $expiresRaw : null;
        $sendWa = (bool)$request->post('send_wa');

        $stmt = $db->prepare("
            INSERT INTO `announcements` (`title`, `content`, `created_by`, `is_active`, `expires_at`)
            VALUES (:title, :content, :created_by, :is_active, :expires_at)
        ");
        $stmt->execute([
            'title' => $title,
            'content' => $content,
            'created_by' => $user['id'] ?? 1,
            'is_active' => $request->post('is_active') ? 1 : 0,
            'expires_at' => $expiresAt,
        ]);
        $annId = (int)$db->lastInsertId();

        $waQueued = 0;
        if ($sendWa) {
            $bizName = setting('business_name', 'Kost Zenerie');
            $tenants = $db->query("
                SELECT DISTINCT u.id, u.name, u.phone
                FROM `rental_contracts` c
                JOIN `tenants` t ON t.id = c.tenant_id
                JOIN `users` u ON u.id = t.user_id
                WHERE c.status = 'active' AND u.phone IS NOT NULL AND u.phone != ''
            ")->fetchAll(PDO::FETCH_ASSOC) ?: [];

            $waStmt = $db->prepare("
                INSERT IGNORE INTO `whatsapp_logs` (`idempotency_key`, `recipient_phone`, `message`, `status`)
                VALUES (:key, :phone, :msg, 'pending')
            ");
            $msg = "*Pengumuman {$bizName}*\n*{$title}*\n\n{$content}";
            if ($expiresAt) {
                $msg .= "\n\nBerlaku sampai: " . date('d M Y', strtotime($expiresAt));
            }
            foreach ($tenants as $tn) {
                $waStmt->execute([
                    'key' => "ann_{$annId}_u_{$tn['id']}",
                    'phone' => (string)$tn['phone'],
                    'msg' => $msg,
                ]);
                if ($waStmt->rowCount() > 0) {
                    $waQueued++;
                }
            }
        }

        if ($sendWa) {
            Session::flash('success', "Pengumuman disiarkan & {$waQueued} pesan WA Blast masuk antrean notifikasi.");
        } else {
            Session::flash('success', 'Pengumuman baru berhasil disiarkan ke seluruh anak kost!');
        }
        return $this->redirect('/admin/announcements');
    }

    public function destroy(Request $request): Response
    {
        $id = (int)$request->param('id');
        $db = Database::connect();
        $stmt = $db->prepare("DELETE FROM `announcements` WHERE `id` = :id");
        $stmt->execute(['id' => $id]);

        Session::flash('success', 'Pengumuman berhasil dihapus.');
        return $this->redirect('/admin/announcements');
    }
}
