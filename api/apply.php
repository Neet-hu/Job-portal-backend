<?php
include 'config.php';

$user = getUserFromToken();
if(!$user) { echo json_encode(["status"=>false,"error"=>"Unauthorized"]); exit; }

if($_SERVER['REQUEST_METHOD']=='POST'){
    $job_id = $_POST['job_id'];
    if(!isset($_FILES['resume'])){
        echo json_encode(["status"=>false,"error"=>"No file uploaded"]);
        exit;
    }
    $file = $_FILES['resume'];
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = time().'_'.$user['id'].'.'.$ext;
    $target = '../uploads/'.$filename;
    if(move_uploaded_file($file['tmp_name'],$target)){
        $conn->query("INSERT INTO applications(job_id,user_id,resume_path) VALUES($job_id,".$user['id'].",'$filename')");
        echo json_encode(["status"=>true,"message"=>"Applied successfully"]);
    }else{
        echo json_encode(["status"=>false,"error"=>"File upload failed"]);
    }
}
