<?php
    require_once 'conexao.php';
    
    class empresaDAO {
        public $conexao;

        public function __construct($conexao){
           $this->conexao = $conexao;
        }

        public function cadastrarEmpresa($empresaDTO){
            try{
                $sql = 'INSERT INTO empresa (cnpj, razaoSocial, nomeFantasia, endereco, telefone, email)
                        VALUES (:cnpj, :razaoSocial, :nomeFantasia, :endereco, :telefone, :email)';
            
                $insert = $this->conexao->prepare($sql);

                $cnpj          = $empresaDTO->__getCnpj();
                $razaoSocial   = $empresaDTO->__getRazaoSocial();
                $nomeFantasia  = $empresaDTO->__getNomeFantasia();
                $endereco      = $empresaDTO->__getEndereco();
                $telefone      = $empresaDTO->__getTelefone();
                $email         = $empresaDTO->__getEmail();

                $insert->bindValue(":cnpj", $cnpj);
                $insert->bindValue(":razaoSocial", $razaoSocial);
                $insert->bindValue(":nomeFantasia", $nomeFantasia);
                $insert->bindValue(":endereco", $endereco);
                $insert->bindValue(":telefone", $telefone);
                $insert->bindValue(":email", $email);

                if($insert->execute()){
                    echo "Empresa cadastrada com sucesso!";
                }else{
                    echo "Erro ao cadastrar empresa!";
                }

            }catch (PDOException $erro){
            }
        }
        
        public function consultarEmpresa($empresaDTO){
            try{
                $sql = 'SELECT * FROM empresa';
                $consulta = $this->conexao->prepare($sql);

                if($consulta->execute()){
                    if($consulta->rowCount() > 0){
                        $listaEmpresas = $consulta->fetchAll();
                        $empresaDTO->__setListaEmpresas($listaEmpresas);
                    }
                }else{
                    echo "Erro ao consultar empresas!";
                }

            }catch(PDOException $erro){
            }
        }

        public function consultarId(int $id){
            include_once '../model/DTO/empresaDTO.php';
        
            $sql = 'SELECT * FROM empresa WHERE id = :id';
            $consultaId = $this->conexao->prepare($sql);
            $consultaId->bindValue(":id", $id);
            $consultaId->execute();
        
            return $consultaId->fetchObject("empresaDTO");
        }

        public function excluirEmpresa($id){
            try{
                $sql = 'DELETE FROM empresa WHERE id = :id';
                $delete = $this->conexao->prepare($sql);
                $delete->bindValue(":id", $id);
                $delete->execute();

           }catch(PDOException $erro){
           }
        }

        public function alterarEmpresa($empresaDTO, $id){
            try{
                $sql = 'UPDATE empresa 
                        SET cnpj=:cnpj, razaoSocial=:razaoSocial, nomeFantasia=:nomeFantasia,
                            endereco=:endereco, telefone=:telefone, email=:email
                        WHERE id=:id';

                $altera = $this->conexao->prepare($sql);

                $cnpj          = $empresaDTO->__getCnpj();
                $razaoSocial   = $empresaDTO->__getRazaoSocial();
                $nomeFantasia  = $empresaDTO->__getNomeFantasia();
                $endereco      = $empresaDTO->__getEndereco();
                $telefone      = $empresaDTO->__getTelefone();
                $email         = $empresaDTO->__getEmail();
                
                $altera->bindValue(":cnpj", $cnpj);
                $altera->bindValue(":razaoSocial", $razaoSocial);
                $altera->bindValue(":nomeFantasia", $nomeFantasia);
                $altera->bindValue(":endereco", $endereco);
                $altera->bindValue(":telefone", $telefone);
                $altera->bindValue(":email", $email);
                $altera->bindValue(":id", $id);

                $altera->execute();

            }catch(PDOException $erro){
            }
        }
    }
?>