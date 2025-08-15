<?php

//Interface: Dispositivos eleltronicos
//Define um "contrato" com os metodos 
interface DispositivoEletrico {
    public function ligar();
    public function desligar();
}

class Liquidificador implements DispositivoEletrico{
    public function ligar() {
        echo "O liquidificador está ligado! \n";
    }
    public function desligar() {
        echo "O liquidificador está ligado! \n";
    }
}

class Microndas implements DispositivoEletrico {
    public function ligar() {
        echo "O microndas está ligado! \n";
    }
    public function desligar() {
        echo "O microndas está ligado! \n";
    }
}

$liqui = new Liquidificador();
$liqui->ligar();
$liqui->desligar();

$micro = new Microndas();
$micro->ligar();
$micro->desligar();