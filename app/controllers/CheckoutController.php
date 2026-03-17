<?php
require_once __DIR__ . '/../models/Cart.php';
require_once __DIR__ . '/../models/Order.php';

class CheckoutController {
    private $cart;
    private $order;
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
        $this->cart = new Cart();
        $this->order = new Order($conn);
    }

    public function process() {
        $cart_items = $this->cart->getCart();
        if (!$cart_items) {
            die('Cart is empty.');
        }

        if (empty($_SESSION['user']['id'])) {
            header('Location: /login');
            exit;
        }

        $total = 0;
        foreach ($cart_items as $id => $qty) {
            $id = (int)$id;
            $qty = (int)$qty;
            $product = $this->conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
            if (!$product) continue;
            $total += $product['price'] * $qty;
        }

        $user_id = (int)$_SESSION['user']['id'];
        $order_id = $this->order->create($user_id, $total, $cart_items);

        $amount = (int)round($total * 100);
        $baseUrl = $this->getBaseUrl();
        $data = [
            'data' => [
                'attributes' => [
                    'line_items' => [[
                        'name' => "Order #$order_id",
                        'amount' => $amount,
                        'currency' => 'PHP',
                        'quantity' => 1
                    ]],
                    'payment_method_types' => ['gcash', 'card'],
                    'success_url' => "$baseUrl/orders/success/$order_id",
                    'cancel_url' => "$baseUrl/orders/cancel/$order_id"
                ]
            ]
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://api.paymongo.com/v1/checkout_sessions');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERPWD, PAYMONGO_SECRET . ':');
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        $response = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);

        if ($err) {
            die('API error: ' . $err);
        }

        $result = json_decode($response, true);
        if (isset($result['data']['attributes']['checkout_url'])) {
            header('Location: ' . $result['data']['attributes']['checkout_url']);
            exit;
        }

        echo '<pre>' . htmlspecialchars($response) . '</pre>';
    }

    private function getBaseUrl() {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'];
        return "$protocol://$host";
    }
}
