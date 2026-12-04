<?php

class Pedido
{
    public const ESTADO_ABERTO = 'Aberto';
    public const ESTADO_CONFIRMADO = 'Confirmado';
    public const ESTADO_EM_PREPARO = 'Em Preparo';
    public const ESTADO_PRONTO = 'Pronto';
    public const ESTADO_ENTREGUE = 'Entregue';
    public const ESTADO_CANCELADO = 'Cancelado';

    private int $numero;
    private Cliente $cliente;
    private array $itens = [];
    private string $estado;
    private Desconto $desconto;

    public function __construct(int $numero, Cliente $cliente)
    {
        $this->numero = $numero;
        $this->cliente = $cliente;
        $this->estado = self::ESTADO_ABERTO;
        $this->desconto = new SemDesconto();
    }

    public function getNumero(): int
    {
        return $this->numero;
    }

    public function getCliente(): Cliente
    {
        return $this->cliente;
    }

    public function getItens(): array
    {
        return $this->itens;
    }

    public function getEstado(): string
    {
        return $this->estado;
    }

    public function getDesconto(): Desconto
    {
        return $this->desconto;
    }

    public function adicionarItem(Produto $produto, int $quantidade): void
    {
        if ($this->estado !== self::ESTADO_ABERTO) {
            throw new Exception("Só é possível adicionar itens quando o pedido está Aberto.");
        }

        $this->itens[] = new ItemPedido($produto, $quantidade);
    }

    public function definirDesconto(Desconto $desconto): void
    {
        if ($this->estado !== self::ESTADO_ABERTO) {
            throw new Exception("Não é possível alterar o desconto após confirmar o pedido.");
        }

        $this->desconto = $desconto;
    }

    public function calcularSubtotal(): float
    {
        $subtotal = 0.0;
        foreach ($this->itens as $item) {
            $subtotal += $item->calcularSubtotal();
        }
        return $subtotal;
    }

    public function calcularValorDesconto(): float
    {
        return $this->desconto->calcular($this->calcularSubtotal());
    }

    public function calcularTotal(): float
    {
        return $this->calcularSubtotal() - $this->calcularValorDesconto();
    }

    public function confirmar(): void
    {
        if ($this->estado !== self::ESTADO_ABERTO) {
            throw new Exception("O pedido precisa estar Aberto para ser confirmado.");
        }

        if (count($this->itens) === 0) {
            throw new Exception("Não é possível confirmar um pedido sem itens.");
        }

        $this->estado = self::ESTADO_CONFIRMADO;
    }

    public function iniciarPreparo(): void
    {
        if ($this->estado !== self::ESTADO_CONFIRMADO) {
            throw new Exception("O pedido precisa estar Confirmado para ir para o preparo.");
        }

        $this->estado = self::ESTADO_EM_PREPARO;
    }

    public function marcarPronto(): void
    {
        if ($this->estado !== self::ESTADO_EM_PREPARO) {
            throw new Exception("O pedido precisa estar Em Preparo para ficar Pronto.");
        }

        $this->estado = self::ESTADO_PRONTO;
    }

    public function entregar(): void
    {
        if ($this->estado !== self::ESTADO_PRONTO) {
            throw new Exception("O pedido precisa estar Pronto para ser Entregue.");
        }

        $this->estado = self::ESTADO_ENTREGUE;
    }

    public function cancelar(): void
    {
        if ($this->estado !== self::ESTADO_ABERTO && $this->estado !== self::ESTADO_CONFIRMADO) {
            throw new Exception("Não é possível cancelar um pedido no estado '{$this->estado}'.");
        }

        $this->estado = self::ESTADO_CANCELADO;
    }
}
