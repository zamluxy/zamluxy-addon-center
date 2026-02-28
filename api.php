// api.php
<?php
require_once 'config.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');

$action = $_GET['action'] ?? '';

// Get all items with filter
if ($action === 'get_items') {
    $category = $_GET['category'] ?? '';
    $search = $_GET['search'] ?? '';
    
    $sql = "SELECT * FROM items WHERE 1=1";
    
    if ($category && $category !== 'all') {
        $sql .= " AND category = '" . $conn->real_escape_string($category) . "'";
    }
    
    if ($search) {
        $search = $conn->real_escape_string($search);
        $sql .= " AND name LIKE '%$search%'";
    }
    
    $sql .= " ORDER BY is_popular DESC, views DESC, created_at DESC";
    
    $result = $conn->query($sql);
    $items = [];
    
    while ($row = $result->fetch_assoc()) {
        $items[] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'category' => $row['category'],
            'image_url' => $row['image_url'],
            'download_url' => $row['download_url'],
            'is_popular' => (bool)$row['is_popular'],
            'views' => (int)$row['views']
        ];
    }
    
    echo json_encode(['success' => true, 'data' => $items]);
}

// Add new item (admin only)
elseif ($action === 'add_item') {
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    
    $name = $conn->real_escape_string($_POST['name']);
    $category = $conn->real_escape_string($_POST['category']);
    $image_url = $conn->real_escape_string($_POST['image_url']);
    $download_url = $conn->real_escape_string($_POST['download_url']);
    $is_popular = isset($_POST['is_popular']) ? 1 : 0;
    
    $sql = "INSERT INTO items (name, category, image_url, download_url, is_popular) 
            VALUES ('$name', '$category', '$image_url', '$download_url', '$is_popular')";
    
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'Item added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error adding item']);
    }
}

// Delete item (admin only)
elseif ($action === 'delete_item') {
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    
    $id = (int)$_POST['id'];
    $sql = "DELETE FROM items WHERE id = $id";
    
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'Item deleted']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error deleting item']);
    }
}

// Increment view count
elseif ($action === 'increment_view') {
    $id = (int)$_GET['id'];
    $sql = "UPDATE items SET views = views + 1 WHERE id = $id";
    $conn->query($sql);
    echo json_encode(['success' => true]);
}
?>