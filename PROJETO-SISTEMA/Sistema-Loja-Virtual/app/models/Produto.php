<?php
// /app/models/Produto.php

require_once 'BaseModel.php';

class Produto extends BaseModel {
    protected $table = 'produtos';

    public function __construct($db) {
        parent::__construct($db);
    }
}
?>