<?php
$mysqli = new mysqli('localhost', 'root', '', 'online_store');
if ($mysqli->connect_error) {
    die('DB error');
}
$mysqli->query("UPDATE products SET image='hoodie.jpeg' WHERE name='Basic Hoodie'");
$mysqli->query("UPDATE products SET image='sneaker.jpeg' WHERE name='Sneaker'");
$mysqli->query("UPDATE products SET image='backpack.jpeg' WHERE name='Backpack'");
echo 'done';
?>
