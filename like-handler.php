<?php

header('Content-Type: application/json');

$id = (int)$_POST['id'];
if (!$id) {
    return json_encode(['success' => false, 'message' => 'Неккоректный ID ресурса']);
}

$resource = $modx->getObject('modResource', $id);
if (!$resource) {
    return json_encode(['success' => false, 'message' => 'Ресурс не найден']);
}

if (!isset($_SESSION['liked_resources'])) {
    $_SESSION['liked_resources'] = [];
}

$likedArr = $_SESSION['liked_resources'];
$isLiked = in_array($id, $likedArr);
$currentLikes = (int)$resource->getTVValue('likes_count');
if ($isLiked) {
    $likedArr = array_diff($likedArr, [$id]);
    $currentLikes = ($currentLikes > 0) ? $currentLikes - 1 : 0;
    $status = 'unliked';
} else {
    $likedArr[] = $id;
    $currentLikes++;
    $status = 'liked';
}

$_SESSION['liked_resources'] = $likedArr;

$resource->SetTVValue('likes_count', $currentLikes);
if (!$resource->save()) {
    return json_encode(['success' => false, 'message' => 'Ошибка при сохранении']);
}

return json_encode([
    'success' => true,
    'count' => $currentLikes,
    'status' => $status,
]);
