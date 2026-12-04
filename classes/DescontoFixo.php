<?php

class DescontoFixo implements Desconto
{
    private float $valor;

    public function __construct(float $valor)
    {
        $this->valor = $valor;
    }

    public function calcular(float $subtotal): float
    {
        if ($subtotal < $this->valor) {
            return $subtotal;
        }
        return $this->valor;
    }

    public function getNome(): string
    {
        $valorFormatado = number_format($this->valor, 2, ',', '.');
        return "Desconto fixo de R\$ {$valorFormatado}";
    }
}
