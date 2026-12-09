<?php
require_once "model/ModelBook.php";
class Home
{
    public function index()
    {
        $model = new ModelBook();
        $result = $model->getDuLieu();
        require_once "view/home/index.php";
    }
}
