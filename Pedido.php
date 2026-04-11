<?php
declare(strict_types=1);


final class Pedido{
  
  private int $numpedido;
  private int $data;


public function__constructor(string $numpedido, int$data){
   this->numpedido = $numpedido;
   this->data = $data;
   }

public function setNumPedido(string $numpedido): void{
   this->numpedido = $numepedido;
}

public function getNumPedido(): int {
   return $this->numpedido;
}

public function setData(string $data): void{
   this->data = $data;
}

public function getData(): int {
   return $this->data;
}


}