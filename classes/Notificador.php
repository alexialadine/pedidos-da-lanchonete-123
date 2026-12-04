<?php

class Notificador
{
    public function enviar(Pedido $pedido, string $mensagem): void
    {
        $cliente = $pedido->getCliente()->getNome();
        $estado = $pedido->getEstado();
        echo "[AVISO] Pedido #{$pedido->getNumero()} ({$cliente}) | Estado: {$estado} - {$mensagem}\n";
    }
}
