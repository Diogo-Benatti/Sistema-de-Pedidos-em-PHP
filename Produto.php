<?php

declare(strict_types=1);

    public class Produto{
        public function __construct(
            private string $nomeprod,
            private float $preco, 
        ){}
        public function setProduto(string $nomeprod): void{
            $this->nomeprod = $nomeprod;
        }
        public function setPreco(float $preco): void{
            $this->preco = $preco;
        }
        public function getProduto(): string{
            return $this->nomeprod;
        }
        public function getPreco(): float{
            return $this->preco;
        }
    }