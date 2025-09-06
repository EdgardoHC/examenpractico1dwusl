<?php
include_once 'config.php';
include_once 'Categories.php';

class DAOCategories {

    private $pdo;

    private function conectar() {
        $dsn = "mysql:host=".SERVER.";dbname=".BD.";charset=utf8mb4";
        try {
            $this->pdo = new PDO($dsn, USUARIO, PWD);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Conexión fallida: " . $e->getMessage());
        }
    }

    private function desconectar() {
        $this->pdo = null;
    }

    // Retorna un arreglo de objetos Categories
    public function getAll() {
        $this->conectar();
        $stmt = $this->pdo->query('SELECT * FROM Category');
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $categories = [];
        foreach ($result as $row) {
            $cat = new Categories();
            $cat->setCategoryID($row['categoryId']);
            $cat->setCategoryName($row['categoryName']);
            $cat->setDescription($row['description']);
            $categories[] = $cat;
        }
        $this->desconectar();
        return $categories;
    }
}
