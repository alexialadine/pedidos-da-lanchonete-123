<?php

class SistemaPedidos
{
    private array $pedidos = [];
    private int $proximoNumero = 1;
    private Notificador $notificador;

    public function __construct(Notificador $notificador)
    {
        $this->notificador = $notificador;
    }

    public function criarPedido(Cliente $cliente): Pedido
    {
        $pedido = new Pedido($this->proximoNumero, $cliente);
        $this->proximoNumero++;
        $this->pedidos[$pedido->getNumero()] = $pedido;
        $this->notificador->enviar($pedido, "Pedido criado.");
        return $pedido;
    }

    public function finalizarPedido(int $numeroPedido, Desconto $desconto): void
    {
        $pedido = $this->buscarPedido($numeroPedido);
        $pedido->definirDesconto($desconto);
        $pedido->confirmar();

        $total = number_format($pedido->calcularTotal(), 2, ',', '.');
        $this->notificador->enviar($pedido, "Confirmado! Total: R\$ {$total}");
    }

    public function avancarParaPreparo(int $numeroPedido): void
    {
        $pedido = $this->buscarPedido($numeroPedido);
        $pedido->iniciarPreparo();
        $this->notificador->enviar($pedido, "Pedido foi para a cozinha.");
    }

    public function avancarParaPronto(int $numeroPedido): void
    {
        $pedido = $this->buscarPedido($numeroPedido);
        $pedido->marcarPronto();
        $this->notificador->enviar($pedido, "Pedido pronto para retirada.");
    }

    public function finalizarEntrega(int $numeroPedido): void
    {
        $pedido = $this->buscarPedido($numeroPedido);
        $pedido->entregar();
        $this->notificador->enviar($pedido, "Pedido entregue ao cliente.");
    }

    public function cancelarPedido(int $numeroPedido): void
    {
        $pedido = $this->buscarPedido($numeroPedido);
        $pedido->cancelar();
        $this->notificador->enviar($pedido, "Pedido cancelado.");
    }

    public function buscarPedido(int $numeroPedido): Pedido
    {
        if (!isset($this->pedidos[$numeroPedido])) {
            throw new Exception("Pedido #{$numeroPedido} não encontrado.");
        }
        return $this->pedidos[$numeroPedido];
    }
}
