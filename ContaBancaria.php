<?php
session_start();
class ContaBancaria{
    private $saldo;

    public function __construct(){
        $this->saldo = isset($_SESSION['saldo']) ? $_SESSION['saldo']:  0;
    }
    public function setSaldo($saldo){
        $this->saldo = $saldo;
        $_SESSION['saldo'] = $this->saldo;
    }
    public function getSaldo(){
        return $this->saldo;

    }
    public function depositar($quantia) {
        if ($quantia > 0) {
            $this->setSaldo($this->getSaldo() + $quantia);
            echo "Depósito de R$ $quantia realizado com sucesso.<br>";
        } else {
            echo "Valor de depósito inválido.<br>";
        }
    }
    public function sacar($quantia){
        if($quantia > 0 && $quantia <= $this->getSaldo()){
            $this->setSaldo($this->getSaldo() - $quantia);

        }else{
            echo "Saldo insuficiente para saque. <br>";
        }
    }

}


?>