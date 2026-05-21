<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../config/database.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

// Parse the request URI
$request_uri = $_SERVER['REQUEST_URI'];
$base_path = '/api/items.php';
$path = parse_url($request_uri, PHP_URL_PATH);

// Extract ID from path like /api/items.php/5 or ?id=5
$id = null;
if (preg_match('#/api/items\.php/(\d+)#', $path, $matches)) {
    $id = (int)$matches[1];
} elseif (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
}

switch ($method) {
    case 'GET':
        if ($id) {
            // Get single item
            $stmt = $db->prepare("SELECT * FROM items WHERE id = ?");
            $stmt->execute([$id]);
            $item = $stmt->fetch();

            if ($item) {
                http_response_code(200);
                echo json_encode($item);
            } else {
                http_response_code(404);
                echo json_encode(["message" => "Item not found"]);
            }
        } else {
            // Get all items
            $stmt = $db->query("SELECT * FROM items ORDER BY created_at DESC");
            $items = $stmt->fetchAll();
            http_response_code(200);
            echo json_encode($items);
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"));

        if (!empty($data->name) && isset($data->price)) {
            $stmt = $db->prepare("INSERT INTO items (name, description, price) VALUES (?, ?, ?)");
            
            if ($stmt->execute([
                $data->name,
                $data->description ?? '',
                $data->price
            ])) {
                $id = $db->lastInsertId();
                $stmt = $db->prepare("SELECT * FROM items WHERE id = ?");
                $stmt->execute([$id]);
                $item = $stmt->fetch();

                http_response_code(201);
                echo json_encode(["message" => "Item created successfully", "item" => $item]);
            } else {
                http_response_code(500);
                echo json_encode(["message" => "Unable to create item"]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Name and price are required"]);
        }
        break;

    case 'PUT':
        if ($id) {
            $data = json_decode(file_get_contents("php://input"));

            $fields = [];
            $params = [];

            if (isset($data->name)) {
                $fields[] = "name = ?";
                $params[] = $data->name;
            }
            if (isset($data->description)) {
                $fields[] = "description = ?";
                $params[] = $data->description;
            }
            if (isset($data->price)) {
                $fields[] = "price = ?";
                $params[] = $data->price;
            }

            if (empty($fields)) {
                http_response_code(400);
                echo json_encode(["message" => "No fields to update"]);
                break;
            }

            $params[] = $id;
            $sql = "UPDATE items SET " . implode(", ", $fields) . " WHERE id = ?";
            $stmt = $db->prepare($sql);

            if ($stmt->execute($params)) {
                $stmt = $db->prepare("SELECT * FROM items WHERE id = ?");
                $stmt->execute([$id]);
                $item = $stmt->fetch();

                if ($item) {
                    http_response_code(200);
                    echo json_encode(["message" => "Item updated successfully", "item" => $item]);
                } else {
                    http_response_code(404);
                    echo json_encode(["message" => "Item not found"]);
                }
            } else {
                http_response_code(500);
                echo json_encode(["message" => "Unable to update item"]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "ID is required"]);
        }
        break;

    case 'DELETE':
        if ($id) {
            $stmt = $db->prepare("SELECT * FROM items WHERE id = ?");
            $stmt->execute([$id]);
            $item = $stmt->fetch();

            if ($item) {
                $stmt = $db->prepare("DELETE FROM items WHERE id = ?");
                if ($stmt->execute([$id])) {
                    http_response_code(200);
                    echo json_encode(["message" => "Item deleted successfully", "item" => $item]);
                } else {
                    http_response_code(500);
                    echo json_encode(["message" => "Unable to delete item"]);
                }
            } else {
                http_response_code(404);
                echo json_encode(["message" => "Item not found"]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "ID is required"]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(["message" => "Method not allowed"]);
        break;
}