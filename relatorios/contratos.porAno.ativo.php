<?php

/**
 * Relatório
 *    
 * By Alat
 */
# Inicia as variáveis que receberão as sessions
$idUsuario = null;

# Configuração
include ("../sistema/_config.php");

# Permissão de Acesso
$acesso = Verifica::acesso($idUsuario, [1, 9]);

if ($acesso) {

    # Conecta ao Banco de Dados
    $contratos = new Contratos();

    # Começa uma nova página
    $page = new Page();
    $page->iniciaPagina();

    # Pega os parâmetros
    $ano = get_session('ano');

    ######
    # Pega os dados
    $select = "SELECT idContrato,
                      idContrato,
                      objeto,
                      idContrato,
                      idContrato,
                      idContrato
                 FROM tbcontrato 
                WHERE idStatus = 1";

    # Coloca o ano no filtro
    if (!empty($ano)) {
        $select .= " AND (SUBSTRING(numero,-4) = {$ano} OR YEAR(dtInicial) = {$ano})";
    }


    $select .= " ORDER BY year(dtInicial), numero";

    $resumo = $contratos->select($select);

    # Monta o Relatório
    $relatorio = new Tabela();
    $relatorio->set_titulo("Contratos Ativos Por Ano de Início");
    $relatorio->set_subtitulo($ano);
    #$relatorio->set_cabecalhoGerencia("Setor de Contratos");

    $relatorio->set_conteudo($resumo);
    $relatorio->set_label(["Contrato", "Status", "Objeto", "Data Inicial", "Vigência", "Valor"]);

    $relatorio->set_width([10, 15, 15, 15, 15, 15]);
    $relatorio->set_align(["center", "center", "left"]);
    #$relatorio->set_bordaInterna(true);
    $relatorio->set_colunaSomatorio(5);

    $relatorio->set_classe(["Contrato", "Contrato", null, "Contrato", "Contrato", "Contrato"]);
    $relatorio->set_metodo(["getNumero", "getStatus", null, "getDtInicial", "getVigencia", "getValorTotal"]);
    #$relatorio->set_funcao([null, null, null, null, null, "formataMoeda"]);

    $relatorio->show();

    $page->terminaPagina();
}