<?php
class CartModel
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    public function getAll()
    {
        return $_SESSION['cart'];
    }

    public function add($id, $nama)
    {
        foreach ($_SESSION['cart'] as $item) {
            if ($item['id'] == $id) {
                return false;
            }
        }
        $_SESSION['cart'][] = [
            'id'   => $id,
            'nama' => $nama,
        ];
        return true;
    }

    public function remove($index)
    {
        if (isset($_SESSION['cart'][$index])) {
            unset($_SESSION['cart'][$index]);
            $_SESSION['cart'] = array_values($_SESSION['cart']);
            return true;
        }
        return false;
    }

    public function clear()
    {
        $_SESSION['cart'] = [];
    }
}

