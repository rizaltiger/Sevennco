<?php
header('Content-Type: application/json');

$data_file = '../data/notifications.json';

if (!file_exists('../data')) {
    mkdir('../data', 0777, true);
}

if (!file_exists($data_file)) {
    file_put_contents($data_file, json_encode([]));
}

function cleanOldNotifications($notifications) {
    $thirty_days_ago = time() - (30 * 24 * 60 * 60);
    return array_filter($notifications, function($n) use ($thirty_days_ago) {
        return (isset($n['timestamp']) && $n['timestamp'] > $thirty_days_ago);
    });
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $user = isset($_GET['user']) ? $_GET['user'] : null;
    $notifications = json_decode(file_get_contents($data_file), true);
    if (!is_array($notifications)) $notifications = [];
    
    $notifications = cleanOldNotifications($notifications);
    // Periodically save cleaned array (maybe not needed every GET, but ok for now)
    
    if ($user) {
        $user_notifs = array_filter($notifications, function($n) use ($user) {
            return $n['userId'] === $user;
        });
        usort($user_notifs, function($a, $b) {
            return $b['timestamp'] - $a['timestamp'];
        });
        echo json_encode(array_values($user_notifs));
    } else {
        echo json_encode([]);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $notifications = json_decode(file_get_contents($data_file), true);
    if (!is_array($notifications)) $notifications = [];
    
    if (isset($input['action'])) {
        if ($input['action'] === 'add') {
            $new_notif = [
                'id' => uniqid('notif_'),
                'userId' => $input['userId'],
                'message' => $input['message'],
                'type' => isset($input['type']) ? $input['type'] : 'info',
                'taskId' => isset($input['taskId']) ? $input['taskId'] : null,
                'timestamp' => time(),
                'isRead' => false
            ];
            $notifications[] = $new_notif;
        } elseif ($input['action'] === 'mark_read') {
            $notifId = $input['notifId'];
            foreach ($notifications as &$n) {
                if ($n['id'] === $notifId) {
                    $n['isRead'] = true;
                    break;
                }
            }
        } elseif ($input['action'] === 'mark_all_read') {
            $userId = $input['userId'];
            foreach ($notifications as &$n) {
                if ($n['userId'] === $userId) {
                    $n['isRead'] = true;
                }
            }
        }
    }
    
    $notifications = cleanOldNotifications($notifications);
    file_put_contents($data_file, json_encode(array_values($notifications)));
    echo json_encode(["success" => true]);
}
?>
