<?php
require_once __DIR__ . '/../models/Order.php';

class OrderController {
    private $order;

    public function __construct($conn) {
        $this->order = new Order($conn);
    }

    public function success($order_id) {
        $order = $this->order->getOrderById($order_id);
        include __DIR__ . '/../views/orders/success.php';
    }

    public function cancel($order_id) {
        $order = $this->order->getOrderById($order_id);
        include __DIR__ . '/../views/orders/cancel.php';
    }
}
