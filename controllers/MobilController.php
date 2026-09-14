<?php
require_once __DIR__ . '/../models/MobilModel.php';

class MobilController
{
    private $model;

    public function __construct($db)
    {
        $this->model = new MobilModel($db);
    }

    public function index()
    {
        return $this->model->getAll();
    }

    public function find($id)
    {
        return $this->model->find($id);
    }

    public function tambah($nama)
    {
        $nama = trim($nama);
        if ($nama !== '') {
            $this->model->add($nama);
        }
    }

    public function ubah($id, $namaBaru)
    {
        $namaBaru = trim($namaBaru);
        if ($namaBaru !== '') {
            $this->model->update($id, $namaBaru);
        }
    }

    public function hapus($id)
    {
        $this->model->delete($id);
    }
}
