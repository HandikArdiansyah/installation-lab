<?php
function badgeStatus($status) {
    switch ($status) {
        case 'menunggu': return 'warning';
        case 'dipinjam': return 'info';
        case 'dikembalikan': return 'success';
        case 'ditolak': return 'danger';
        default: return 'secondary';
    }
}
