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

    # Limita o tamanho da tela
    $grid = new Grid();
    $grid->abreColuna(12);
    br();

    # Pega os parâmetros
    $ano = get('ano');

    ######
    # Pega os dados
    $select = "SELECT idContrato,
                      idContrato,
                      objeto,
                      idContrato,
                      idContrato,
                      idContrato
                 FROM tbcontrato 
                WHERE YEAR(dtInicial) = {$ano}
             ORDER BY dtInicial";

    $resumo = $contratos->select($select);

    # Monta o Relatório
    $relatorio = new Tabela();
    $relatorio->set_titulo("Contratos Celebrados em {$ano}");
    $relatorio->set_subtitulo("Ordenados Pela Data de Início");
    #$relatorio->set_cabecalhoGerencia("Setor de Contratos");

    $relatorio->set_conteudo($resumo);
    $relatorio->set_label(["Contrato", "Status", "Objeto", "Data Inicial", "Vigência", "Valor"]);

    $relatorio->set_width([10, 15, 15, 15, 15, 15]);
    $relatorio->set_align(["center", "center", "left"]);
    #$relatorio->set_bordaInterna(true);
    $relatorio->set_colunaSomatorio(5);

    $relatorio->set_classe(["Contrato", "Contrato", null, "Contrato", "Contrato", "Contrato"]);
    $relatorio->set_metodo(["getNumero", "getStatus", null, "getDtInicial", "getVigencia", "getValorTotal"]);
    $relatorio->set_funcaoSomatorio("formataMoeda");
    #$relatorio->set_funcao([null, null, null, null, null, "formataMoeda"]);

    $relatorio->show();

    $grid->fechaColuna();
    $grid->fechaGrid();

    $page->terminaPagina();
}