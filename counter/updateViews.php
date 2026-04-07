<?php
$file = 'views.json';

// Get current views
$data = json_decode(file_get_contents($file), true);
$views = isset($data['views']) ? $data['views'] : 0;

// Increment views if requested
if(isset($_GET['increment']) && $_GET['increment'] == 1){
    $views++;
    $data['views'] = $views;
    file_put_contents($file, json_encode($data));
}

// Return current view count as JSON
header('Content-Type: application/json');
echo json_encode(['views' => $views]);
?>
