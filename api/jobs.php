<?php
include 'config.php';

$user = getUserFromToken();
if(!$user){
    echo json_encode(["status"=>false,"error"=>"Unauthorized"]);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

if($method=='GET'){
    $jobs = $conn->query("SELECT * FROM jobs ORDER BY id DESC");
    $arr = [];
    while($row = $jobs->fetch_assoc()) $arr[] = $row;
    echo json_encode($arr);
}

if($method=='POST' && $user['role']=='admin'){
    $data = json_decode(file_get_contents("php://input"), true);
    $title = $conn->real_escape_string($data['title']);
    $desc = $conn->real_escape_string($data['description']);
    $location = $conn->real_escape_string($data['location']);
    $skills = $conn->real_escape_string($data['skills']);
    $conn->query("INSERT INTO jobs(title,description,location,skills,created_by) VALUES('$title','$desc','$location','$skills',".$user['id'].")");
    echo json_encode(["status"=>true,"message"=>"Job created"]);
}
