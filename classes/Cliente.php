<?php

class Cliente
{
    private string $nome;
    private string $telefone;

    public function __construct(string $nome, string $telefone)
    {
        $this->nome = $nome;
        $this->telefone = $telefone;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getTelefone(): string
    {
        return $this->telefone;
    }
}
