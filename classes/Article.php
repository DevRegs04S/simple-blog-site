<?php
class Article {
    private $conn;
    private $table = "articles";

    public $id, $title, $content, $category_id, $comment;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO $this->table (title, content, category_id)
                  VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$this->title, $this->content, $this->category_id]);
    }

    public function read() {
        $query = "SELECT a.*, c.name AS category 
                  FROM articles a
                  LEFT JOIN categories c ON a.category_id = c.id
                  ORDER BY a.created_at DESC";
        return $this->conn->query($query);
    }

    public function getSingle() {
        $query = "SELECT * FROM $this->table WHERE id=?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$this->id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update() {
        $query = "UPDATE $this->table 
                  SET title=?, content=?, category_id=? 
                  WHERE id=?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            $this->title,
            $this->content,
            $this->category_id,
            $this->id
        ]);
    }

    public function delete() {
        $stmt = $this->conn->prepare("DELETE FROM $this->table WHERE id=?");
        return $stmt->execute([$this->id]);
    }



    // 👍 LIKE ARTICLE
public function like(){
    $query = "UPDATE $this->table SET likes = likes + 1 WHERE id = ?";
    $stmt = $this->conn->prepare($query);
    $stmt->execute([$this->id]);

    // get updated likes
    $query = "SELECT likes FROM $this->table WHERE id = ?";
    $stmt = $this->conn->prepare($query);
    $stmt->execute([$this->id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    return $row['likes'];
}

// 💬 ADD COMMENT
public function addComment(){
    $query = "INSERT INTO comments (article_id, comment) VALUES (?, ?)";
    $stmt = $this->conn->prepare($query);
    return $stmt->execute([$this->id, $this->content]); 
}

// 📥 GET COMMENTS
public function getComments($article_id){
    $query = "SELECT * FROM comments WHERE article_id = ? ORDER BY id DESC";
    $stmt = $this->conn->prepare($query);
    $stmt->execute([$article_id]);
    return $stmt;
}
}
?>