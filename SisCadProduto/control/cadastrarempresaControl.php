<?php
    require_once '../model/DTO/empresaDTO.php';
    require_once '../model/DAO/empresaDAO.php';
    require_once '../model/DAO/conexao.php';
    
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        if(isset($_POST['btnCadastrar'])){
            
            $empresaDTO = new empresaDTO();
            $empresaDTO->__setCnpj($_POST['cnpj']);
            $empresaDTO->__setRazaoSocial($_POST['razaoSocial']);
            $empresaDTO->__setNomeFantasia($_POST['nomeFantasia']);
            $empresaDTO->__setEndereco($_POST['endereco']);
            $empresaDTO->__setTelefone($_POST['telefone']);
            $empresaDTO->__setEmail($_POST['email']);
        
            $empresaDAO = new empresaDAO($conexao);
            $empresaDAO->cadastrarEmpresa($empresaDTO);
        }

        header("Location: ../view/consultarEmpresa.php");
    }
?>