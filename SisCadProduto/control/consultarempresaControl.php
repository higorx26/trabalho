<?php
    require_once '../model/DTO/empresaDTO.php';
    require_once '../model/DAO/empresaDAO.php';
    require_once '../model/DAO/conexao.php';

    $empresaDTO = new empresaDTO();
    $empresaDAO = new empresaDAO($conexao);
    $empresaDAO->consultarEmpresa($empresaDTO);
?>