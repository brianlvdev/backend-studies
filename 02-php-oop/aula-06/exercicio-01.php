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
    // metodo trasnferir
    public function transferir(contaBancaria $destino, float $valorTrasnferido): void{
        if($this->saldo < $valorTrasnferido || $valorTrasnferido < 0){
            throw new InvalidArgumentException("Valor invalido");
        }
        // $this é a conta de origem, estou esquecendo de algo?
        // nao precisa de condição, os metodos usados ja possuem suas proprias condições
        $this->sacar($valorTrasnferido);
        $destino->depositar($valorTrasnferido);

    }
}