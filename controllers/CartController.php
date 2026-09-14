<?php
require_once __DIR__ . '/../models/CartModel.php';

class CartController
{
    private $model;

    public function __construct()
    {
        $this->model = new CartModel();
    }

    public function index()
    {
        return $this->model->getAll();
    }

    public function tambah($id, $nama)
    {
        $this->model->add($id, $nama);
    }

    public function hapus($index)
    {
        $this->model->remove($index);
    }
}
