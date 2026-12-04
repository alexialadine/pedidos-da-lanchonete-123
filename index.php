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

function mostrarResumo(Pedido $pedido): void
{
    echo "\n--- RESUMO DO PEDIDO #{$pedido->getNumero()} ---\n";
    echo "Cliente: {$pedido->getCliente()->getNome()} ({$pedido->getCliente()->getTelefone()})\n";
    echo "Estado: {$pedido->getEstado()}\n";
    echo "Itens:\n";
    foreach ($pedido->getItens() as $item) {
        $sub = number_format($item->calcularSubtotal(), 2, ',', '.');
        echo "  {$item->getQuantidade()}x {$item->getProduto()->getNome()} = R\$ {$sub}\n";
    }
    echo "Subtotal: R\$ " . number_format($pedido->calcularSubtotal(), 2, ',', '.') . "\n";
    echo "Desconto ({$pedido->getDesconto()->getNome()}): -R\$ " . number_format($pedido->calcularValorDesconto(), 2, ',', '.') . "\n";
    echo "Total: R\$ " . number_format($pedido->calcularTotal(), 2, ',', '.') . "\n";
    echo "-----------------------------\n\n";
}

$notificador = new Notificador();
$sistema = new SistemaPedidos($notificador);

$cardapio = [
    1 => new Produto(1, 'X-Burguer', 25.00),
    2 => new Produto(2, 'Batata Frita', 12.00),
    3 => new Produto(3, 'Refrigerante', 7.00),
    4 => new Produto(4, 'Suco Natural', 10.00),
];

if (in_array('--demo', $argv, true)) {
    echo "=== DEMONSTRAÇÃO DO SISTEMA DE PEDIDOS ===\n\n";

    $cliente1 = new Cliente('Maria Silva', '(11) 99999-1111');
    $pedido1 = $sistema->criarPedido($cliente1);
    $pedido1->adicionarItem($cardapio[1], 2);
    $pedido1->adicionarItem($cardapio[3], 2);

    $sistema->finalizarPedido($pedido1->getNumero(), new DescontoPercentual(10));
    mostrarResumo($pedido1);

    $sistema->avancarParaPreparo($pedido1->getNumero());
    $sistema->avancarParaPronto($pedido1->getNumero());
    $sistema->finalizarEntrega($pedido1->getNumero());

    echo "\nTestando regra da máquina de estados (cancelar pedido já entregue):\n";
    try {
        $sistema->cancelarPedido($pedido1->getNumero());
    } catch (Exception $e) {
        echo "[BLOQUEADO] {$e->getMessage()}\n\n";
    }

    $cliente2 = new Cliente('João Souza', '(11) 98888-2222');
    $pedido2 = $sistema->criarPedido($cliente2);
    $pedido2->adicionarItem($cardapio[2], 1);
    $pedido2->adicionarItem($cardapio[4], 1);

    $sistema->finalizarPedido($pedido2->getNumero(), new DescontoFixo(5.00));
    mostrarResumo($pedido2);
    $sistema->cancelarPedido($pedido2->getNumero());
    exit(0);
}

echo "=== LANCHONETE NO TERMINAL ===\n";
$nome = readline("Nome do cliente: ");
$telefone = readline("Telefone: ");
$cliente = new Cliente($nome !== '' ? $nome : 'Cliente Balcão', $telefone !== '' ? $telefone : 'Sem telefone');
$pedido = $sistema->criarPedido($cliente);

while (true) {
    echo "\n1 - Adicionar item\n";
    echo "2 - Finalizar pedido (aplicar desconto)\n";
    echo "3 - Enviar para preparo\n";
    echo "4 - Marcar como pronto\n";
    echo "5 - Entregar pedido\n";
    echo "6 - Cancelar pedido\n";
    echo "7 - Ver resumo\n";
    echo "0 - Sair\n";

    $opcao = trim((string) readline("Escolha uma opção: "));

    try {
        if ($opcao === '1') {
            echo "\nCardápio:\n";
            foreach ($cardapio as $id => $prod) {
                echo "{$id} - {$prod->getNome()} (R\$ " . number_format($prod->getPreco(), 2, ',', '.') . ")\n";
            }
            $id = (int) readline("Código do produto: ");
            if (!isset($cardapio[$id])) {
                echo "Produto não encontrado.\n";
                continue;
            }
            $qtd = (int) readline("Quantidade: ");
            $pedido->adicionarItem($cardapio[$id], $qtd);
            echo "Item adicionado.\n";
        } elseif ($opcao === '2') {
            echo "Desconto: 1-Sem desconto | 2-10% | 3-R\$ 5,00 fixo\n";
            $desc = trim((string) readline("Tipo de desconto: "));
            $estrategia = new SemDesconto();
            if ($desc === '2') {
                $estrategia = new DescontoPercentual(10);
            } elseif ($desc === '3') {
                $estrategia = new DescontoFixo(5.00);
            }
            $sistema->finalizarPedido($pedido->getNumero(), $estrategia);
        } elseif ($opcao === '3') {
            $sistema->avancarParaPreparo($pedido->getNumero());
        } elseif ($opcao === '4') {
            $sistema->avancarParaPronto($pedido->getNumero());
        } elseif ($opcao === '5') {
            $sistema->finalizarEntrega($pedido->getNumero());
        } elseif ($opcao === '6') {
            $sistema->cancelarPedido($pedido->getNumero());
        } elseif ($opcao === '7') {
            mostrarResumo($pedido);
        } elseif ($opcao === '0') {
            echo "Saindo...\n";
            break;
        } else {
            echo "Opção inválida.\n";
        }
    } catch (Exception $e) {
        echo "[ERRO] {$e->getMessage()}\n";
    }
}
