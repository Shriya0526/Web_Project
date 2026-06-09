<?php
header('Content-Type: application/json');
$data = json_decode(file_get_contents('php://input'), true);
if (!$data || !isset($data['message'])) { echo json_encode(['success'=>false]); exit; }

$news = [
    'author' => htmlspecialchars($data['author'] ?? 'Community', ENT_QUOTES, 'UTF-8'),
    'message' => htmlspecialchars($data['message'] ?? '', ENT_QUOTES, 'UTF-8'),
    'date' => isset($data['date']) ? $data['date'] : date('Y-m-d H:i:s'),
    'image' => isset($data['image']) ? $data['image'] : null // Optional
];

$file = __DIR__ . '/news-latest.json';
$all_news = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
if (!is_array($all_news)) $all_news = [];
array_unshift($all_news, $news);
file_put_contents($file, json_encode($all_news, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo json_encode(['success'=>true]);
