<?php

class DescontoPercentual implements Desconto
{
    private float $percentual;

    public function __construct(float $percentual)
    {
        $this->percentual = $percentual;
    }

    public function calcular(float $subtotal): float
    {
        return $subtotal * ($this->percentual / 100);
    }

    public function getNome(): string
    {
        return "Desconto de {$this->percentual}%";
    }
}
