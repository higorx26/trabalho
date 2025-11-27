<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultar Empresas</title>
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

    <h1>Consulta de Empresas</h1>

    <table>
        <tr>
            <th>Nome Fantasia</th>
            <th>Razão Social</th>
            <th>CNPJ</th>
            <th>Inscrição Estadual</th>
            <th>Ano de Abertura</th>
            <th>Segmento</th>
            <th>Porte</th>
        </tr>

        <?php
            require_once '../model/DTO/empresaDTO.php';
            require_once '../control/consultarEmpresaControl.php';
        
            $listaEmpresas = $empresaDTO->__getListaEmpresas();

            if ($listaEmpresas != null) {
                foreach($listaEmpresas as $empresa) : ?>
                    <tr>
                        <td><?= $empresa['nome_fantasia'] ?></td>
                        <td><?= $empresa['razao_social'] ?></td>
                        <td><?= $empresa['cnpj'] ?></td>
                        <td><?= $empresa['inscricao_estadual'] ?></td>
                        <td><?= $empresa['ano_abertura'] ?></td>
                        <td><?= $empresa['segmento'] ?></td>
                        <td><?= $empresa['porte'] ?></td>

                        <td>
                            <button>
                                <a href="../control/excluirEmpresaControl.php?id=<?= $empresa['id'] ?>">Excluir</a>
                            </button>
                        </td>

                        <td>
                            <button>
                                <a href="../view/alterarEmpresa.php?id=<?= $empresa['id'] ?>">Alterar</a>
                            </button>
                        </td>
                    </tr>
        <?php endforeach; } ?>
    </table>

</body>
</html>