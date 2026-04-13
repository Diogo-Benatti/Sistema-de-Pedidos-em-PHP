<?php
declare(strict_types=1);

require_once 'Cliente.php';
require_once 'Produto.php';
require_once 'ItemPedido.php';
require_once 'Pedido.php';

$cliente = new Cliente('Maria Oliveira', 'maria@email.com');

$produto1 = new Produto('Notebook', 3500.00);
$produto2 = new Produto('Mouse', 89.90);
$produto3 = new Produto('Teclado', 199.90);

$pedido = new Pedido('PED-2026-001', date('Y-m-d'), $cliente);

$pedido->adicionarItem($produto1, 1);
$pedido->adicionarItem($produto2, 2);
$pedido->adicionarItem($produto3, 1);

echo "=== PEDIDO ===\n";
echo "Número: " . $pedido->getNumPedido() . "\n";
echo "Data: " . $pedido->getData() . "\n";
echo "Cliente: " . $pedido->getCliente()->getNome() . " (" . $pedido->getCliente()->getEmail() . ")\n\n";

echo "=== ITENS ===\n";
foreach ($pedido->getItens() as $item) {
    echo $item->getProduto()->getNome() . " - R$ " . number_format($item->getProduto()->getPreco(), 2, ',', '.')
        . " x " . $item->getQuantidade()
        . " = R$ " . number_format($item->getSubtotal(), 2, ',', '.') . "\n";
}

echo "\nTOTAL: R$ " . number_format($pedido->getTotal(), 2, ',', '.') . "\n";

$pedido->enviarConfirmacao($cliente);
echo "\n[Email enviado para " . $cliente->getEmail() . "]\n";