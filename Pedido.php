<?php
declare(strict_types=1);

final class Pedido {
    private string $numPedido;
    private string $data;
    private Cliente $cliente;
    private array $itens = [];

    public function __construct(string $numPedido, string $data, Cliente $cliente) {
        $this->numPedido = $numPedido;
        $this->data = $data;
        $this->cliente = $cliente;
    }

    public function enviarConfirmacao(Cliente $cliente): void {
        mail($cliente->getEmail(), 'Pedido confirmado', 'Seu pedido ' . $this->numPedido);
    }

    public function adicionarItem(Produto $produto, int $quantidade): void {
        $this->itens[] = new ItemPedido($produto, $quantidade);
    }

    public function getTotal(): float {
        $total = 0;
        foreach ($this->itens as $item) {
            $total += $item->getSubtotal();
        }
        return $total;
    }

    public function getNumPedido(): string {
        return $this->numPedido;
    }

    public function getData(): string {
        return $this->data;
    }

    public function getCliente(): Cliente {
        return $this->cliente;
    }

    public function getItens(): array {
        return $this->itens;
    }
}