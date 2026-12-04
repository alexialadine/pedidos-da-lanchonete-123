<?php

interface Desconto
{
    public function calcular(float $subtotal): float;

    public function getNome(): string;
}
