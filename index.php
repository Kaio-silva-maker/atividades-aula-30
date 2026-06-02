<?php
    require_once("Pessoa.php");
    require_once("PessoaDAO.php");

    $p = new Pessoa("Kaio", "987.654.321-00", "Kaka@example.com", 18);
    
    $inserePessoa = new PessoaDAO();
    $inserePessoa->create($p);

    $dao = new PessoaDAO();
    $lista = $dao->readAll();

    foreach ($lista as $pessoa) {
        echo $pessoa . "\n"; // usa
    }
