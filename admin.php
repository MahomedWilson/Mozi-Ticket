<?php
$orders = [];
if (file_exists('data/orders.json')) {
    $orders = json_decode(file_get_contents('data/orders.json'), true);
}
echo "<h1>Pedidos</h1><ul>";
foreach ($orders as $order) {
    echo "<li>{$order['nome']} - {$order['evento']} - {$order['status']}";
    if ($order['status'] === 'pendente') {
        echo " <a href='confirm.php?id={$order['id']}'>Confirmar</a>";
    }
    echo "</li>";
}
echo "</ul>";
?>