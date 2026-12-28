<?php
declare(strict_types=1);
class Produto{
    // propriedades
    private string $nome;
    private float $preco = 0.0;
    private int $estoque = 0;

    // metodos
    public function __construct(string $etiqueta, float $valor, int $quantidade){
        if(trim($etiqueta) === ""){ //trim()+ alguma outra funcao de validacao de espaco
            throw new InvalidArgumentException("Valor Invalido");
        }else if($valor <= 0){ // <= 0 pq n vai querer add um item a 0 reais ne
            throw new InvalidArgumentException("Valor Invalido");
        }else if($quantidade < 0){
            throw new InvalidArgumentException("Valor Invalido");
        }

        $this->nome = $etiqueta;
        $this->preco = $valor;
        $this->estoque = $quantidade;

    }
    public function getNome():string{
        return $this->nome;
    }
    public function getPreco():float{
        return $this->preco;
    }
    public function getEstoque():int{
        return $this->estoque;
    }
    public function setPreco(float $newPreco):void{
        if($newPreco <= 0){
            throw new InvalidArgumentException("Valor Invalido");
        }
        //$this->preco += $newPreco;
        $this->preco = $newPreco;
    }
    public function adicionarEstoque(int $newQuantidade):void{
        if($newQuantidade <= 0 ){ // < proteje dde numeros negativos
            throw new InvalidArgumentException("Quantidade Invalida.");
        }
        $this->estoque += $newQuantidade;
    } // posteriormente colocar uma validacao s_numeric() em ambas
    public function removerEstoque(int $newQuantidade):void{
    if($newQuantidade > $this->estoque || $newQuantidade <= 0){ // > proteje caso tente remover mais do que o estoque atual
            throw new InvalidArgumentException("Quantidade Invalida.");
        }
        $this->estoque -= $newQuantidade;
    }
    // nao sei se é necessario passar algum argumento como parametro. 
    public function calcularValorTotal():float{

        return $this->preco * $this->estoque;
        // talvez erro de conversao de tipos?
    }   

}