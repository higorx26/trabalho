<?php
include_once '../model/DAO/empresaDAO.php';
include_once '../model/DAO/conexao.php';

$empresaDAO = new empresaDAO($conexao);
$edita = $empresaDAO->consultarId($_GET['id']);

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar Empresa</title>
    <link rel="stylesheet" type="text/css" href="../css/estilo.css">
</head>
<body>
    <nav>
        <ul>
            <li><a href="../index.php">Home</a></li>
            <li><a href="../view/cadastrarEmpresa.php">Cadastrar Empresa</a></li>
            <li><a href="../view/consultarEmpresa.php">Consultar Empresas</a></li>
        </ul>
    </nav>

    <h1>Alterar Empresa</h1>

    <form method="POST" action="../control/alterarEmpresaControl.php">

        <input type="hidden" name="idAlterar" value="<?= $_GET['id']; ?>" />

        <label>Nome Fantasia:</label>
        <input type="text" name="nome_fantasia" value="<?= $edita->__getNomeFantasia() ?>"/>
        <br><br>

        <label>Razão Social:</label>
        <input type="text" name="razao_social" value="<?= $edita->__getRazaoSocial() ?>"/>
        <br><br>

        <label>CNPJ:</label>
        <input type="text" name="cnpj" value="<?= $edita->__getCnpj() ?>"/>
        <br><br>

        <label>Inscrição Estadual:</label>
        <input type="text" name="inscricao_estadual" value="<?= $edita->__getInscricaoEstadual() ?>"/>
        <br><br>

        <label>Ano de Abertura:</label>
        <input type="number" name="ano_abertura" value="<?= $edita->__getAnoAbertura() ?>"/>
        <br><br>

        <label>Segmento:</label>
        <input type="text" name="segmento" value="<?= $edita->__getSegmento() ?>"/>
        <br><br>

        <label>Porte da Empresa:</label>
        <input type="text" name="porte" value="<?= $edita->__getPorte() ?>"/>
        <br><br>

        <input type="submit" value="Alterar" name="btnAlterar"/>
    </form>

</body>
</html>