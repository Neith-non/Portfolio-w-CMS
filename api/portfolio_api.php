<?php
    header("Content-Type: application/json");
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Methods: GET");

    include '../database.php';
    include '../class/Portfolio.php';

    $database = new Database();
    $db = $database->getConnection();

    if (!$db) {
        echo json_encode(["status" => "error", "message" => "Database connection failed"]);
        exit;
    }

    $portfolio = new Portfolio($db);
    $method = $_SERVER['REQUEST_METHOD'];

    if ($method === 'GET') {
        $data = [
            "status" => "success",
            "personal" => $portfolio->getPersonalInfo(),
            "contacts" => $portfolio->getContacts(),
            "skills" => $portfolio->getSkillsByCategory(),
            "projects" => $portfolio->getProjects()
        ];
        echo json_encode($data);
    } else {
        echo json_encode(["status" => "error", "message" => "Invalid request method"]);
    }
?>