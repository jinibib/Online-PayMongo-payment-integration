<?php
$mysqli = new mysqli('localhost', 'root', '', 'online_store');
if ($mysqli->connect_error) {
    die('DB err');
}
$res = $mysqli->query('SELECT id,name,image FROM products');
while ($r = $res->fetch_assoc()) {
    echo $r['id'] . '|' . $r['name'] . '|' . $r['image'] . "\n";
}
