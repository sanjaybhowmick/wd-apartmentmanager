<?php
/**
 * Global Helper Functions
 */

/**
 * Check if admin is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['admin_id']);
}

/**
 * Redirect with message
 */
function redirect($url, $msg = '', $type = 'success') {
    if ($msg) {
        $_SESSION['alert_msg'] = $msg;
        $_SESSION['alert_type'] = $type;
    }
    header("Location: " . SITE_URL . $url);
    exit();
}

/**
 * Sanitize input
 */
function sanitize($data) {
    global $conn;
    return mysqli_real_escape_string($conn, trim($data));
}

/**
 * Format currency
 */
function formatCurrency($amount) {
    return CURRENCY . ' ' . number_format($amount, 2);
}

/**
 * Get Setting Value
 */
function getSetting($key, $default = '') {
    global $settings;
    return $settings[$key] ?? $default;
}

/**
 * Generate Receipt Number
 */
function generateReceiptNo() {
    global $conn;
    $prefix = getSetting('receipt_prefix', 'REC-');
    $result = $conn->query("SELECT MAX(id) as last_id FROM maintenance_payments");
    $row = $result->fetch_assoc();
    $next_id = ($row['last_id'] ?? 0) + 1;
    return $prefix . str_pad($next_id, 6, '0', STR_PAD_LEFT);
}

/**
 * Calculate Flat Balance
 * Formula: Total Paid - Total Expense Share
 */
function getFlatBalance($flat_id) {
    global $conn;
    
    // Total Paid
    $p_res = $conn->query("SELECT SUM(amount_paid) as total_paid FROM maintenance_payments WHERE flat_id = $flat_id");
    $p_row = $p_res->fetch_assoc();
    $total_paid = $p_row['total_paid'] ?? 0;
    
    // Total Expense Share
    $s_res = $conn->query("SELECT SUM(share_amount) as total_share FROM expense_shares WHERE flat_id = $flat_id");
    $s_row = $s_res->fetch_assoc();
    $total_share = $s_row['total_share'] ?? 0;
    
    return $total_paid - total_share; // Logic check: Balance = what is left from payments after expenses
}

/**
 * Log Activity
 */
function logActivity($action, $details = '') {
    global $conn;
    $admin_id = $_SESSION['admin_id'] ?? null;
    $ip = $_SERVER['REMOTE_ADDR'];
    $stmt = $conn->prepare("INSERT INTO activity_logs (admin_id, action, details, ip_address) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $admin_id, $action, $details, $ip);
    $stmt->execute();
}
