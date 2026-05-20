<?php
session_start();

include 'config/Database.php';
include 'classes/Article.php';

$db = (new Database())->connect();
$article = new Article($db);

$result = $article->read();
?>

<!DOCTYPE html>
<html>
<head>
<title>Articles</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: url('assets/two.jpg') no-repeat center center fixed;
    background-size: cover;
}
.card{
    background: rgba(255,255,255,0.9);
}
</style>
</head>

<body class="container mt-4">

<h2>Articles</h2>
<a href="index.php" class="btn btn-info mb-3">Home</a>

<?php while($row = $result->fetch(PDO::FETCH_ASSOC)): ?>

<div class="card mb-3">
    <div class="card-body">

        <h4><?= htmlspecialchars($row['title']) ?></h4>
        <p><?= html_entity_decode($row['content']) ?></p>
        <small><?= htmlspecialchars($row['category']) ?></small>

        <hr>

<!-- 👍 LIKE -->
<button class="btn btn-primary likeBtn" data-id="<?= $row['id'] ?>">
    👍 Like (<span id="like-<?= $row['id'] ?>"><?= $row['likes'] ?? 0 ?></span>)
</button>

<!-- 💬 COMMENT -->
<div class="mt-2">
    <input type="text" class="form-control commentInput" placeholder="Write comment...">
    <button class="btn btn-success mt-1 commentBtn" data-id="<?= $row['id'] ?>">
        Comment
    </button>
</div>

<!-- COMMENTS -->
<div id="comments-<?= $row['id'] ?>" class="mt-2">
<?php
$comments = $article->getComments($row['id']);
while($c = $comments->fetch(PDO::FETCH_ASSOC)){
    echo "<p>💬 ".htmlspecialchars($c['comment'])."</p>";
}
?>
</div>

    </div>
</div>

<?php endwhile; ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function(){

    // LIKE
    $('.likeBtn').click(function(){
        let id = $(this).data('id');

        $.post('action.php', {
            action: 'like',
            id: id
        }, function(res){
            $('#like-count-' + id).text(res);
        });
    });

    // COMMENT
    $('.commentBtn').click(function(){
        let id = $(this).data('id');
        let input = $(this).siblings('.commentInput');
        let comment = input.val();

        if(comment === ''){
            alert("Empty comment!");
            return;
        }

        $.post('action.php', {
            action: 'comment',
            id: id,
            comment: comment
        }, function(res){
            $('#comments-' + id).append('<p>💬 '+ comment +'</p>');
            input.val('');
        });
    });

});




<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$('.likeBtn').click(function(){
    let id = $(this).data('id');

    $.post('action.php', {action:'like', id:id}, function(res){
        $('#like-' + id).text(res);
    });
});

$('.commentBtn').click(function(){
    let id = $(this).data('id');
    let input = $(this).siblings('.commentInput');
    let comment = input.val();

    if(comment == ''){
        alert("Empty comment!");
        return;
    }

    $.post('action.php', {
        action:'comment',
        id:id,
        comment:comment
    }, function(){
        $('#comments-' + id).prepend('<p>💬 '+comment+'</p>');
        input.val('');
    });
});
</script>
</script>

</body>
</html>