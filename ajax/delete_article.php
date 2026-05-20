<?php
include __DIR__ . '/../config/Database.php';
include __DIR__ . '/../classes/Article.php';

session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    echo "Access Denied";
    exit;
}

$db = (new Database())->connect();
$article = new Article($db);

$article->id = $_POST['id'];
if($article->delete()){
    echo "Deleted";
}else{
    echo "Error";
}
?>