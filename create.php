<?php
include 'config/Database.php';
include 'classes/Category.php';

session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

$db = (new Database())->connect();
$category = new Category($db);
$categories = $category->read();
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Article</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-4">

<h2>Add Article</h2>

<form id="form">
    <input type="text" name="title" placeholder="Title" class="form-control mb-2" required>

    <textarea name="content" id="editor" class="form-control mb-2"></textarea>

    <select name="category_id" class="form-control mb-2">
        <?php while($row = $categories->fetch(PDO::FETCH_ASSOC)): ?>
        <option value="<?= $row['id'] ?>"><?= $row['name'] ?></option>
        <?php endwhile; ?>
    </select>

    <button class="btn btn-success">Save</button>
</form>



<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>



<script src="https://cdn.tiny.cloud/1/cwvq3tzhohsosc70hgjyxjjs9qyuqpd2pscb1exindcl06hw/tinymce/6/tinymce.min.js"></script>

<script>
tinymce.init({
  selector: '#editor',
  height: 300,
  plugins: 'image link lists',
  toolbar: 'undo redo | bold italic | bullist numlist | link image',

  images_upload_url: 'ajax/upload.php',  // 🔥 ADD THIS
  automatic_uploads: true
});
</script>



<script>
$("#form").submit(function(e){
    e.preventDefault();

    console.log("FORM SUBMITTED"); // DEBUG

    tinymce.triggerSave(); 

    console.log($(this).serialize()); 

    $.post("ajax/add_article.php", $(this).serialize(), function(res){
        console.log(res); 
        window.location = "index.php";
    });
});
</script>



</body>
</html>

