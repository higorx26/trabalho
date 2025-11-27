<?php
    
    $dsn = "mysql:host=localhost;dbname=empresa";
    $usuario = "root";
    $senha = "";

    try{
        $conexao = new PDO($dsn , $usuario, $senha);
        
        echo "Conexão realizada com sucesso!";
    }catch (PDOException $erro){
        echo "Não foi possível se conectar com o banco de dados: " . $erro->getMessage();
    }

?>