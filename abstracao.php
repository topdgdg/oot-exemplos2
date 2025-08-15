<?php

//Classe abstrata: Animal
//Define a estrutura básica de um animal, mas não pode ser intercalada
abstract class Animal {
    protected $nome;

    public function __construct($nome) {
        $this->nome = $nome;
    }

    public function comer() {
        echo "{$this->nome} está comendo. \n";
    }

    //Metodo abstrato: CLasses filhas são obrigadas a implementa-lo
    //O som que cada animal faz e unico
    abstract public function emitirSom();
}

class Cachorro extends Animal {
    public function emitirSom() {
         echo "O cachorro {$this->nome} está latindo! \n";
    }
}

class Gato extends Animal {
    public function emitirSom() {
         echo "O gato {$this->nome} está miando! \n";
    }
}

$cachorro = new Cachorro("rex");
$cachorro->comer(); //Metodo da classe abstrada
$cachorro->emitirSom(); //Metodo implementado na classe cachorro 
echo "\n";

$gato = new Gato("garfield");
$gato->comer(); //Metodo da classe abstrada
$gato->emitirSom(); //Metodo implementado na classe gato 
