<?php

    require_once '../model/DTO/empresaDTO.php';
    require_once '../model/DAO/empresaDAO.php';
    require_once '../model/DAO/conexao.php';

    if (!empty($_POST['idAlterar'])) {

        $id = $_POST['idAlterar'];

        
        $empresaDAO = new empresaDAO($conexao);
        $empresaDAO->consultarId($id);

        $empresaDTO = new empresaDTO();
        $empresaDTO->__setCnpj($_POST['cnpj']);
        $empresaDTO->__setRazaoSocial($_POST['razaoSocial']);
        $empresaDTO->__setNomeFantasia($_POST['nomeFantasia']);
        $empresaDTO->__setEndereco($_POST['endereco']);
        $empresaDTO->__setTelefone($_POST['telefone']);
        $empresaDTO->__setEmail($_POST['email']);

        $empresaDAO->alterarEmpresa($empresaDTO, $id);
    }

    header("Location: ../view/consultarEmpresa.php");
?>