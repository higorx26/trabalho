<?php
require_once '../model/DAO/empresaDAO.php';

class empresaDTO {

    private $id;
    private $cnpj;
    private $inscricao_estadual;
    private $ano_abertura;
    private $nome_fantasia;
    private $razao_social;
    private $segmento;
    private $porte;

    public function __construct(){}

    public function __getId(){
        return $this->id;
    }
    public function __setId($id){
        $this->id = $id;
    }

    public function __getCnpj(){
        return $this->cnpj;
    }
    public function __setCnpj($cnpj){
        $this->cnpj = $cnpj;
    }

    public function __getInscricaoEstadual(){
        return $this->inscricao_estadual;
    }
    public function __setInscricaoEstadual($inscricao){
        $this->inscricao_estadual = $inscricao;
    }

    public function __getAnoAbertura(){
        return $this->ano_abertura;
    }
    public function __setAnoAbertura($ano){
        $this->ano_abertura = $ano;
    }

    public function __getNomeFantasia(){
        return $this->nome_fantasia;
    }
    public function __setNomeFantasia($nome){
        $this->nome_fantasia = $nome;
    }

    public function __getRazaoSocial(){
        return $this->razao_social;
    }
    public function __setRazaoSocial($razao){
        $this->razao_social = $razao;
    }

    public function __getSegmento(){
        return $this->segmento;
    }
    public function __setSegmento($segmento){
        $this->segmento = $segmento;
    }

    public function __getPorte(){
        return $this->porte;
    }
    public function __setPorte($porte){
        $this->porte = $porte;
    }

    public function __getById(int $id){
        $empresaDAO = new empresaDAO();
        $empresa = $empresaDAO->consultarId($id);

        var_dump($empresa);
    }
}
?>