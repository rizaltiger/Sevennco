<?php
header('Content-Type: application/json');

$data_file = '../data/agenda.json';

if (!file_exists('../data')) {
    mkdir('../data', 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (file_exists($data_file)) {
        echo file_get_contents($data_file);
    } else {
        echo json_encode([]);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    if (isset($data['action'])) {
        $current_tasks = [];
        if (file_exists($data_file)) {
            $file_content = file_get_contents($data_file);
            $parsed = json_decode($file_content, true);
            if (is_array($parsed)) {
                $current_tasks = $parsed;
            }
        }

        if ($data['action'] === 'save_task') {
            $task = $data['task'];
            $found = false;
            foreach ($current_tasks as &$t) {
                if ($t['id'] === $task['id']) {
                    $t = $task;
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                $current_tasks[] = $task;
            }
            file_put_contents($data_file, json_encode($current_tasks));
            echo json_encode(["success" => true, "tasks" => $current_tasks]);
        } elseif ($data['action'] === 'delete_task') {
            $taskId = $data['taskId'];
            $current_tasks = array_values(array_filter($current_tasks, function($t) use ($taskId) {
                return $t['id'] !== $taskId;
            }));
            file_put_contents($data_file, json_encode($current_tasks));
            echo json_encode(["success" => true, "tasks" => $current_tasks]);
        }
    } else {
        // Fallback for full array overwrite
        file_put_contents($data_file, $json);
        echo json_encode(["success" => true]);
    }
}
?>
