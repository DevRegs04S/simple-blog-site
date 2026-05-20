<?php
include __DIR__ . '/../config/Database.php';
include __DIR__ . '/../classes/Article.php';

$db = (new Database())->connect();
$article = new Article($db);

$article->title = $_POST['title'];
$article->content = $_POST['content'];
$article->category_id = $_POST['category_id'];

if($article->create()){
    echo "success";
} else {
    echo "error";
}
?>