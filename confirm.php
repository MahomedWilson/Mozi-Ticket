<?php
require 'config.php';
require 'generate_ticket.php';
require 'send_email.php';

$id = $_GET['id'] ?? '';
if (!$id) { die('ID inválido'); }

$orders = json_decode(file_get_contents('data/orders.json'), true);
foreach ($orders as &$order) {
    if ($order['id'] === $id) {
        $order['status'] = 'confirmado';
        $ticket_file = generate_ticket($order);
        send_email($order['email'], 'Seu bilhete MoziTicket', 'Segue o seu bilhete em anexo.',
         $ticket_file);
    }
}
file_put_contents('data/orders.json', json_encode($orders));
echo "Bilhete enviado com sucesso!";
?>