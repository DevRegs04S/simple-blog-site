<?php
include 'config/Database.php';
include 'classes/Article.php';

$db = (new Database())->connect();
$article = new Article($db);

if(isset($_POST['action'])){

    if($_POST['action'] == 'like'){
        $article->id = $_POST['id'];
        echo $article->like();
    }

    if($_POST['action'] == 'comment'){
        $article->id = $_POST['id'];
        $article->content = $_POST['comment']; 
        $article->addComment();
        echo "ok";
    }
}
?>