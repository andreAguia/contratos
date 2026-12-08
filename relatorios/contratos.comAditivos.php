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
    $contrato = new Contrato();
    $aditivo = new Aditivo();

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
                      idContrato,
                      idContrato
                 FROM tbcontrato 
                WHERE idStatus = 1
             ORDER BY year(dtInicial), numero";

    # Pega os contratos
    $row = $contratos->select($select);

    # Percorre os contratos
    foreach ($row as $item) {

        # Verifica se está pŕóxima de chegar (180 dias)
        if ($aditivo->temAditivo($item[0])) {
            $resumo[] = $item;
        }
    }

    # Monta o Relatório
    $relatorio = new Tabela();
    $relatorio->set_titulo("Contratos ATIVOS com Aditivo");
    #$relatorio->set_cabecalhoGerencia("Setor de Contratos");

    $relatorio->set_conteudo($resumo);
    $relatorio->set_label(["Contrato", "Status", "Objeto", "Data Inicial", "Vigência", "Num. Aditivos", "Valor"]);

    $relatorio->set_width([10, 15, 15, 15, 15, 15]);
    $relatorio->set_align(["center", "center", "left"]);
    #$relatorio->set_bordaInterna(true);
    $relatorio->set_colunaSomatorio(6);

    $relatorio->set_classe(["Contrato", "Contrato", null, "Contrato", "Contrato", "Aditivo", "Contrato"]);
    $relatorio->set_metodo(["getNumero", "getStatus", null, "getDtInicial", "getVigencia", "get_numAditivos", "getValorTotal"]);
    #$relatorio->set_funcao([null, null, null, null, null, "formataMoeda"]);
    $relatorio->set_funcaoSomatorio("formataMoeda");

    $relatorio->show();

    $grid->fechaColuna();
    $grid->fechaGrid();

    $page->terminaPagina();
}