<?php

class SemDesconto implements Desconto
{
    public function calcular(float $subtotal): float
    {
        return 0.0;
    }

    public function getNome(): string
    {
        return "Sem desconto";
    }
}
