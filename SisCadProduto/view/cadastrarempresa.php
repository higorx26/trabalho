<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Empresa</title>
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

    <h1>Cadastrar Empresa</h1>

    <form method="POST" action="../control/cadastrarEmpresaControl.php">

        <label>Nome Fantasia:</label>
        <input type="text" name="nome_fantasia" required/>
        <br><br>

        <label>Razão Social:</label>
        <input type="text" name="razao_social" required/>
        <br><br>

        <label>CNPJ:</label>
        <input type="text" name="cnpj" required/>
        <br><br>

        <label>Inscrição Estadual:</label>
        <input type="text" name="inscricao_estadual"/>
        <br><br>

        <label>Ano de Abertura:</label>
        <input type="number" name="ano_abertura"/>
        <br><br>

        <label>Segmento da Empresa:</label>
        <input type="text" name="segmento"/>
        <br><br>

        <label>Porte da Empresa:</label>
        <input type="text" name="porte"/>
        <br><br>

        <input type="submit" value="Cadastrar" name="btnCadastrar"/>
        <input type="hidden" name="id"/>
    </form>

</body>
</html>