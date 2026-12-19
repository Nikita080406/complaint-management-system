<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once "db.php";

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    // READ: Fetch all complaints
    case 'GET':
        $sql = "SELECT * FROM complaints ORDER BY created_at DESC";
        $result = $conn->query($sql);
        $complaints = [];
        while ($row = $result->fetch_assoc()) {
            $complaints[] = $row;
        }
        echo json_encode($complaints);
        break;

    // CREATE: Submit a new complaint
    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        if (empty($data['student_name']) || empty($data['category']) || empty($data['title']) || empty($data['description'])) {
            http_response_code(400);
            echo json_encode(["error" => "All fields are required."]);
            exit();
        }

        $stmt = $conn->prepare("INSERT INTO complaints (student_name, category, title, description) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $data['student_name'], $data['category'], $data['title'], $data['description']);

        if ($stmt->execute()) {
            http_response_code(201);
            echo json_encode(["message" => "Complaint submitted successfully", "id" => $stmt->insert_id]);
        } else {
            http_response_code(500);
            echo json_encode(["error" => "Failed to submit complaint."]);
        }
        $stmt->close();
        break;

    // UPDATE: Change complaint status
    case 'PUT':
        $data = json_decode(file_get_contents("php://input"), true);
        if (empty($data['id']) || empty($data['status'])) {
            http_response_code(400);
            echo json_encode(["error" => "ID and status are required."]);
            exit();
        }

        $allowed = ['Pending', 'In Progress', 'Resolved'];
        if (!in_array($data['status'], $allowed)) {
            http_response_code(400);
            echo json_encode(["error" => "Invalid status value."]);
            exit();
        }

        $stmt = $conn->prepare("UPDATE complaints SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $data['status'], $data['id']);

        if ($stmt->execute()) {
            echo json_encode(["message" => "Status updated successfully"]);
        } else {
            http_response_code(500);
            echo json_encode(["error" => "Failed to update status."]);
        }
        $stmt->close();
        break;

    // DELETE: Remove a complaint
    case 'DELETE':
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(["error" => "Valid ID is required."]);
            exit();
        }

        $stmt = $conn->prepare("DELETE FROM complaints WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            echo json_encode(["message" => "Complaint deleted successfully"]);
        } else {
            http_response_code(500);
            echo json_encode(["error" => "Failed to delete complaint."]);
        }
        $stmt->close();
        break;

    default:
        http_response_code(405);
        echo json_encode(["error" => "Method not allowed"]);
        break;
}

$conn->close();
?>