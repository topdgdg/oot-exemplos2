<?php

class Funcionarios {

    public function __construct($nome, $salario) {
        $this->setNome($nome);
        $this->setSalario($salario);
    }

    public function getNome() {
        return $this->nome;
    }

    public function setNome($nome) {
        $this->nome = $nome;
    }

    public function getSalario() {
        return $this->salario;
    }

    public function setSalario($salario) {
        if ($salario >= 0) {
            $this->salario = $salario;
        } else {
            echo "Erro: salário não pode ser negativo.\n";
        }
    }

    public function calcularBonus() {
        return 0; 
    }
}
class Gerente implements Funcionario {
    public function calcularBonus($valor) {
        return $this->salario = $valor * 0.20;
    }

    public function mostrarBonus() {
        if($valor > 0) {
            echo $this->nome . "O seu salario atual com bonus fica" . $this->salario;
        } else {
            echo "Não é aceito valores negativos";
        }
    }
}

class Desenvolvidor implements Funcionario {
    public function calcularBonus($valor) {
        return $this->salario = $valor * 0.10;
    }

    public function mostrarBonus() {
        if($valor > 0) {
            echo $this->nome . "O seu salario atual com bonus fica" . $this->salario;
        } else {
            echo "Não é aceito valores negativos";
        }
    }

}

$ger = new Gerente();
$ger->calcularBonus(3000);
$ger->mostrarBonus();