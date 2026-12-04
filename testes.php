<?php

require_once __DIR__ . '/classes/Cliente.php';
require_once __DIR__ . '/classes/Produto.php';
require_once __DIR__ . '/classes/ItemPedido.php';
require_once __DIR__ . '/classes/Desconto.php';
require_once __DIR__ . '/classes/SemDesconto.php';
require_once __DIR__ . '/classes/DescontoPercentual.php';
require_once __DIR__ . '/classes/DescontoFixo.php';
require_once __DIR__ . '/classes/Notificador.php';
require_once __DIR__ . '/classes/Pedido.php';
require_once __DIR__ . '/classes/SistemaPedidos.php';

$passou = 0;
$total = 0;

function verificar(string $nomeTeste, bool $condicao): void
{
    global $passou, $total;
    $total++;
    if ($condicao) {
        $passou++;
        echo "[OK] {$nomeTeste}\n";
    } else {
        echo "[FALHOU] {$nomeTeste}\n";
    }
}

$cliente = new Cliente('Ana', '11999990000');
$lanche = new Produto(1, 'X-Burguer', 25.00);
$suco = new Produto(2, 'Suco', 10.00);

$pedido1 = new Pedido(1, $cliente);
$pedido1->adicionarItem($lanche, 2);
$pedido1->adicionarItem($suco, 1);
$pedido1->definirDesconto(new DescontoPercentual(10));

verificar('Calcula subtotal corretamente (60.00)', $pedido1->calcularSubtotal() === 60.0);
verificar('Calcula desconto de 10% (6.00)', $pedido1->calcularValorDesconto() === 6.0);
verificar('Calcula total com desconto (54.00)', $pedido1->calcularTotal() === 54.0);

$pedido1->confirmar();
$pedido1->iniciarPreparo();
$pedido1->marcarPronto();
$pedido1->entregar();
verificar('Avanca todos os estados ate Entregue', $pedido1->getEstado() === Pedido::ESTADO_ENTREGUE);

$bloqueouCancelamento = false;
try {
    $pedido1->cancelar();
} catch (Exception $e) {
    $bloqueouCancelamento = true;
}
verificar('Bloqueia cancelamento apos entrega', $bloqueouCancelamento);

$bloqueouItem = false;
try {
    $pedido1->adicionarItem($lanche, 1);
} catch (Exception $e) {
    $bloqueouItem = true;
}
verificar('Bloqueia adicionar item apos confirmar', $bloqueouItem);

echo "\nResultado: {$passou}/{$total} testes passaram.\n";
exit($passou === $total ? 0 : 1);
