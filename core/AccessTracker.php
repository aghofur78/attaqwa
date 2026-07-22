<?php
// Core Class for Real-time Access & Session Tracking
class AccessTracker {
    public static function log($url = '') {
        try {
            $db = Database::getInstance();
            
            // Start session if not started
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

            $sessionId = session_id();
            if (empty($sessionId)) return;

            $userId = $_SESSION['user_id'] ?? null;
            $username = $_SESSION['username'] ?? null;
            $role = $_SESSION['role'] ?? 'guest';
            $isLoggedIn = !empty($userId) ? 1 : 0;

            // Get IP Address safely
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
            if (strpos($ip, ',') !== false) {
                $ip = trim(explode(',', $ip)[0]);
            }

            $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
            $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

            // Device Type Parser
            $deviceType = 'Desktop';
            if (preg_match('/(mobile|android|iphone|ipod|phone)/i', $userAgent)) {
                $deviceType = 'Mobile Smartphone';
            } elseif (preg_match('/(ipad|tablet)/i', $userAgent)) {
                $deviceType = 'Tablet';
            }

            // Browser Parser
            $browserName = 'Browser Lain';
            if (preg_match('/Chrome/i', $userAgent) && !preg_match('/Edg/i', $userAgent)) {
                $browserName = 'Google Chrome';
            } elseif (preg_match('/Safari/i', $userAgent) && !preg_match('/Chrome/i', $userAgent)) {
                $browserName = 'Apple Safari';
            } elseif (preg_match('/Firefox/i', $userAgent)) {
                $browserName = 'Mozilla Firefox';
            } elseif (preg_match('/Edg/i', $userAgent)) {
                $browserName = 'Microsoft Edge';
            }

            $currentPage = !empty($url) ? rtrim($url, '/') : 'home';

            // Check if session record exists
            $stmtCheck = $db->prepare("SELECT id FROM user_access_logs WHERE session_id = ? ORDER BY id DESC LIMIT 1");
            $stmtCheck->execute([$sessionId]);
            $existing = $stmtCheck->fetch();

            if ($existing) {
                $stmtUp = $db->prepare("UPDATE user_access_logs SET 
                    user_id = ?, username = ?, role = ?, ip_address = ?, user_agent = ?, 
                    device_type = ?, browser_name = ?, current_page = ?, request_method = ?, 
                    is_logged_in = ?, last_activity = NOW() WHERE id = ?");
                $stmtUp->execute([$userId, $username, $role, $ip, $userAgent, $deviceType, $browserName, $currentPage, $method, $isLoggedIn, $existing['id']]);
            } else {
                $stmtIns = $db->prepare("INSERT INTO user_access_logs 
                    (session_id, user_id, username, role, ip_address, user_agent, device_type, browser_name, current_page, request_method, is_logged_in, last_activity) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
                $stmtIns->execute([$sessionId, $userId, $username, $role, $ip, $userAgent, $deviceType, $browserName, $currentPage, $method, $isLoggedIn]);
            }
        } catch (Exception $e) {
            // Silently continue if DB error occurs
        }
    }
}
