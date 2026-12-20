<?php
class contaBancaria{
    public string $titular;
    private float $saldo = 0;

    
    // metodo getSaldo | coloquei getSaldo antes so por querer mesmo
    public function getSaldo(): float{
        return $this->saldo;
    }

    // metodo depositar
    public function depositar(float $valor): void{
        if($valor <= 0){
            throw new InvalidArgumentException("Valor Invalido");
        }
        $this->saldo += $valor;
    }

    // metodo sacar
    public function sacar(float $valorSaque):void{
        if($valorSaque <= 0 || $valorSaque > $saldo){ // talvez eu precise usar o $this->saldo 
            throw new InvalidArgumentException("valor Invalido");   
        }
        $this->saldo -= $valorSaque;     
    }
}