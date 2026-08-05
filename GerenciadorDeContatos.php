<?php

class GerenciadorDeContatos{
private $contatos = [];

public function adicionarContato($nome, $email, $telefone){

$contato = new Contato($nome, $email, $telefone);
$this->contatos[] = $contato;

}
public function getContatos(){
return $this->contatos;

}
public function deletarContato($indice) {
if(isset($this->contatos[$indice])) {
    array_splice($this->contatos, $indice, 1);
}

}

public function atualizarContato($indice, $nome, $email, $telefone){

if(isset($this->contatos[$indice])){
$this->contatos[$indice] = new Contato($nome, $email, $telefone);
return true;

}

}

public function buscarContatos($termoBusca){
$resultado = [];
$termoBusca = strtolower($termoBusca);

foreach($this->contatos as $contato){
if(strpos(strtolower($contato->getNome()), $termoBusca) !== false ||
strpos(strtolower($contato->getEmail()), $termoBusca) !==false ||
strpos(strtolower($contato->getTelefone()), $termoBusca) !==false)
{
$resultado[] = $contato;
}
}
return $resultados;
}


public function contarContatos() {
        return count($this->contatos);
    }
}
