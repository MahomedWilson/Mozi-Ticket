<?php
function generate_ticket($order) {
    $ticket_file = TICKETS_DIR . $order['id'] . '.pdf';
    if (!is_dir(TICKETS_DIR)) { mkdir(TICKETS_DIR, 0777, true); }
    $content = "Bilhete para " . $order['evento'] . "\nNome: " . $order['nome'];
    file_put_contents($ticket_file, $content);
    return $ticket_file;
}
?>