
<?php

include 'ContaBancaria.php';

class ContaCorrente extends ContaBancaria {

    private $limite;

    public function setLimite($limite) {
        $this->limite = $limite;
        $_SESSION['limite'] = $this->limite;
    }

    public function getLimite() {
        return $this->limite;
    }

    public function sacar($quantia) {

        $saldoDisponivel = $this->getSaldo() + $this->limite;

        if ($quantia > 0 && $quantia <= $saldoDisponivel) {

            if ($quantia > $this->getSaldo()) {

                $valorUsadoDoLimite = $quantia - $this->getSaldo();

                $this->setLimite($this->limite - $valorUsadoDoLimite);

                $this->setSaldo(0);

                echo "Saque de R$: $quantia realizado utilizando R$ $valorUsadoDoLimite do limite.<br>";

                echo "Limite restante: R$ " .
                number_format($this->limite, 2, ',', '.') . "<br>";

            } else {

                $this->setSaldo($this->getSaldo() - $quantia);

                echo "Saque de R$ $quantia realizado.<br>";

            }

        } else {

            echo "Saldo e limite insuficiente para saque.<br>";

        }
    }
}
?>
