<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/functions.php';

function admin(): ?array { return $_SESSION['admin'] ?? null; }

function require_admin(): void
{
    if (!admin()) {
        redirect(url('admin/login.php'));
    }
}

/** POST-only guard for state-changing admin actions. */
function require_post_csrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_check()) {
        http_response_code(400);
        exit('Invalid request (CSRF check failed). Go back and try again.');
    }
}

function status_badge(string $s): string
{
    $map = ['new' => 'b-new', 'contacted' => 'b-info', 'enrolled' => 'b-ok', 'closed' => 'b-muted', 'spam' => 'b-muted'];
    return '<span class="badge ' . ($map[$s] ?? 'b-muted') . '">' . e(ucfirst($s)) . '</span>';
}

const LEAD_STATUSES = ['new', 'contacted', 'enrolled', 'closed', 'spam'];

/** "5 min ago", "Yesterday", "12 Mar" style relative date for lists. */
function time_ago(string $ts): string
{
    $t = strtotime($ts);
    $d = time() - $t;
    if ($d < 60)     return 'Just now';
    if ($d < 3600)   return floor($d / 60) . ' min ago';
    if ($d < 86400 && date('Y-m-d', $t) === date('Y-m-d')) return floor($d / 3600) . ' h ago';
    if (date('Y-m-d', $t) === date('Y-m-d', strtotime('-1 day'))) return 'Yesterday, ' . date('H:i', $t);
    return date(date('Y', $t) === date('Y') ? 'd M' : 'd M Y', $t);
}

/** Initials for an avatar circle. */
function initials(string $name): string
{
    $parts = preg_split('/\s+/', trim(preg_replace('/[^\p{L}\s]/u', ' ', $name))) ?: [];
    $parts = array_values(array_filter($parts));
    $s = mb_substr($parts[0] ?? '?', 0, 1) . (count($parts) > 1 ? mb_substr(end($parts), 0, 1) : '');
    return mb_strtoupper($s);
}

/** WhatsApp chat link for an Indian mobile number (adds 91 to 10-digit numbers). */
function wa_chat(string $mobile, string $text = ''): string
{
    $d = preg_replace('/\D/', '', $mobile);
    if (strlen($d) === 10) $d = '91' . $d;
    return 'https://wa.me/' . $d . ($text !== '' ? '?text=' . rawurlencode($text) : '');
}

const LEAD_STATUS_LABELS = ['new' => 'New', 'contacted' => 'Contacted', 'enrolled' => 'Enrolled', 'closed' => 'Closed', 'spam' => 'Spam'];
