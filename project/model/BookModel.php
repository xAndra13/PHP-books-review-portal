<?php

    require_once "database.php";

    class BookModel 
    {
        private $db;

        public function __construct() 
        {
            $this->db = Database::getInstance()->getConnection();
        }

        //search book by title or author
        public function search($term) 
        {
            $stmt = $this->db->prepare("
                SELECT book_id, title, author, cover_image
                FROM books 
                WHERE title LIKE :term OR author LIKE :term
            ");
            $stmt->execute([':term' => "%$term%"]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }

?>