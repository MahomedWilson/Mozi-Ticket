<?php
require 'config.php';
$data = json_decode(file_get_contents('php://input'), true);
if (!$data['nome'] || !$data['email'] || !$data['evento']) {
    http_response_code(400);
    echo json_encode(['erro' => 'Dados incompletos']);
    exit;
}
$orders = [];
if (file_exists('data/orders.json')) {
    $orders = json_decode(file_get_contents('data/orders.json'), true);
}
$order = [
    'id' => uniqid(),
    'nome' => $data['nome'],
    'email' => $data['email'],
    'evento' => $data['evento'],
    'status' => 'pendente'
];
$orders[] = $order;
file_put_contents('data/orders.json', json_encode($orders));
echo json_encode(['sucesso' => true, 'pedido' => $order]);
?>