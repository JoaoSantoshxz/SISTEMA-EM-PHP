<?php
// /config/database.php

class Database {
    private $host = 'localhost'; // Host do banco de dados
    private $db_name = 'loja_virtual'; // Nome do seu banco de dados
    private $username = 'root'; // Seu nome de usuário do MySQL
    private $password = ''; // Sua senha do MySQL
    public $conn;

    // Método para obter a conexão com o banco de dados
    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("set names utf8");
        } catch(PDOException $exception) {
            echo "Erro de conexão: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
?>