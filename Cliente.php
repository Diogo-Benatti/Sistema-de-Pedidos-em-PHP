<?php
declare(strict_types=1);
final class Cliente
{
    private String $nome;
    private String $email;

    public function __construct (String $nome, String $email) {
        $this->nome = $nome;
        $this->email = $email;
    }

    public function getNome(): String {
        return $this->nome;
    }

    public function getEmail(): String {
        return $this->email;
    }

    public function setNome(String $nome): void {
        $this->nome = $nome;
    }

    public function setEmail(String $email): void {
        $this->email = $email;
    }

}