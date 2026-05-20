<?php

include 'classes/Article.php';
include 'config/Database.php';

session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

$db = (new Database())->connect();
$article = new Article($db);
$result = $article->read();


?>


<!DOCTYPE html>
<html>
<head>
<title>The Chronicles</title>
<link rel="stylesheet" href="assets/css/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{
    background: url('assets/two.jpg') no-repeat center center fixed;
    background-size: cover;
}
td {
    word-break: break-word;
    max-width: 250px;
}
</style>
</head>

<body class="container mt-4">

<h2>The Chronicles</h2>

<a href="create.php" class="btn btn-primary mb-3">Add Article</a>

<table class="table table-bordered">
<tr>
<th>Title</th>
<th>Content</th>
<th>Category</th>
</tr>

<?php while($row = $result->fetch(PDO::FETCH_ASSOC)): ?>
<tr>
<td><?= $row['title'] ?></td>
<td><?= html_entity_decode($row['content']) ?></td>
<td><?= $row['category'] ?></td>
<td>
<a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning">Edit</a>
<button class="btn btn-danger delete" data-id="<?= $row['id'] ?>">Delete</button>


</td>
</tr>
<?php endwhile; ?>
 <a href="logout.php" class="btn btn-danger mb-3">Logout</a><br>
 <a href="articles.php" class="btn btn-info mb-3">View Articles</a>

</table>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="assets/js/script.js"></script>

</body>
</html>

<script>
$(document).on("click",".like",function(){
    let id = $(this).data("id");

    $.post("index.php", {
        action: "like",
        id: id
    }, function(){
        alert("You liked this article 👍");
    });
});

$(document).on("click",".comment-btn",function(){
    let id = $(this).data("id");
    let comment = $(this).prev(".comment-input").val();

    $.post("index.php", {
        action: "comment",
        id: id,
        comment: comment
    }, function(){
        alert("Comment added 💬");
    });
});
</script>