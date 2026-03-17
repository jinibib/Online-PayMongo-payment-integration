<?php
require_once __DIR__ . '/../models/Cart.php';
require_once __DIR__ . '/../models/Product.php';

class CartController {
    private $cart;
    private $productModel;

    public function __construct($conn) {
        $this->cart = new Cart();
        $this->productModel = new Product($conn);
    }

    public function add() {
        $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
        if ($product_id > 0) {
            $this->cart->add($product_id, $quantity);
        }
        header('Location: /cart');
        exit;
    }

    public function remove() {
        $product_id = isset($_GET['product_id']) ? (int)$_GET['product_id'] : 0;
        if ($product_id > 0) {
            $this->cart->remove($product_id);
        }
        header('Location: /cart');
        exit;
    }

    public function view($conn) {
        $cart_items = $this->cart->getCart();
        include __DIR__ . '/../views/cart/cart.php';
    }
}
