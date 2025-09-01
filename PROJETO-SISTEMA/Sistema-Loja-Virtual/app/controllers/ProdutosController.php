<?php
// /app/controllers/ProdutosController.php

require_once BASE_PATH . '/app/models/Produto.php';

class ProdutosController {
    private $db;
    private $produtoModel;

    public function __construct($db) {
        $this->db = $db;
        $this->produtoModel = new Produto($this->db);
    }

    public function index() {
        // 1. O Controller pede ao Model para buscar todos os produtos
        $produtos = $this->produtoModel->all();

        // 2. O Controller carrega a View, passando os dados dos produtos para ela
        require_once BASE_PATH . '/app/views/produtos/listar.php';
    }
}
?>