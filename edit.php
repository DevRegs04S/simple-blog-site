<?php
include 'config/Database.php';
include 'classes/Article.php';

session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    echo "Access Denied";
    exit;
}

$db = (new Database())->connect();
$article = new Article($db);

$article->id = $_GET['id'];
$data = $article->getSingle();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Article</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h2>Edit Article</h2>

<form method="POST" id="form">

    <input type="text" name="title" value="<?= $data['title'] ?>" class="form-control mb-2">

    <!-- ✅ IMPORTANT: name + id + existing content -->
    <textarea name="content" id="editor" class="form-control mb-2">
        <?= htmlspecialchars($data['content']) ?>
    </textarea>

    <button name="update" class="btn btn-success">Update</button>
    <a href="index.php" class="btn btn-secondary">Back</a>

</form>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- TinyMCE -->
<script src="https://cdn.tiny.cloud/1/cwvq3tzhohsosc70hgjyxjjs9qyuqpd2pscb1exindcl06hw/tinymce/6/tinymce.min.js"></script>

<script>
tinymce.init({
  selector: '#editor',
  height: 300,
  plugins: 'image link lists',
  toolbar: 'undo redo | bold italic | bullist numlist | link image',

  images_upload_url: 'ajax/upload.php',
  automatic_uploads: true
});

// ✅ VERY IMPORTANT for saving content
$("#form").submit(function(){
    tinymce.triggerSave();
});
</script>

</body>
</html>

<?php
if(isset($_POST['update'])){
    $article->title = $_POST['title'];
    $article->content = $_POST['content'];
    $article->category_id = 1;

    $article->update();
    header("Location:index.php");
}
?>