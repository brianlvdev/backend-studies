<?php
declare(strict_types=1);
class produto{
    public string $nome;
    public float $preco;

    public function __construct(string $nome, float $valorInicial){
        $this->nome = $nome;
        $this->preco = $valorInicial;
    }
    public function aplicarDesconto(float $percentual):void{
        $this->preco -= $this->preco * ($percentual/100);
    }
}
$p1 = new Produto("Teclado", 200);
$p2 = new Produto("Mouse", 100);
$p3 = $p1;
$p1->aplicarDesconto(10);
$p2->aplicarDesconto(20);

echo $p1->preco.PHP_EOL;
echo $p2->preco.PHP_EOL;
echo $p3->preco.PHP_EOL;
