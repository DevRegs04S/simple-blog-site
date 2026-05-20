<?php
if(isset($_FILES['file'])){
    $name = time() . "_" . $_FILES['file']['name'];
    $tmp = $_FILES['file']['tmp_name'];

    move_uploaded_file($tmp, "../uploads/" . $name);

    // 🔥 IMPORTANT: correct URL for browser
    echo json_encode([
        "location" => "/one/uploads/" . $name
    ]);
}
?>