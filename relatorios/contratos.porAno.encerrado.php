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
                WHERE idStatus <> 1";

    # Verifica se tem ou não ano
    if (empty($ano)) {

        $select .= " ORDER BY year(dtInicial), numero";

        # Retorna o número de contratos encontrado
        $resumo = $contratos->select($select);
    } else {
        # Retira o que iniciaram depois
        $select .= " AND YEAR(dtInicial) <= {$ano}
                ORDER BY numero";

        # Pega os contratos
        $row = $contratos->select($select);

        # Percorre os contratos
        foreach ($row as $item) {

            # Pega a data de vigência deste contrato
            $dtVigência = $contrato->getVigencia($item[0]);

            # Verifica se é no ano pedido e incrementa o contador
            if (year($dtVigência) == $ano) {
                $resumo[] = $item;
            }
        }
    }

    # Monta o Relatório
    $relatorio = new Tabela();
    $relatorio->set_titulo("Contratos Encerrados em {$ano}");
    $relatorio->set_subtitulo("Ordenados pelo Número do Contrato");
    #s$relatorio->set_cabecalhoGerencia("Setor de Contratos");

    $relatorio->set_conteudo($resumo);
    $relatorio->set_label(["Contrato", "Status", "Objeto", "Data Inicial", "Vigência", "Valor"]);

    $relatorio->set_width([10, 15, 40, 10, 10, 15]);
    $relatorio->set_align(["center", "center", "left"]);
    #$relatorio->set_bordaInterna(true);
    $relatorio->set_colunaSomatorio(5);

    $relatorio->set_classe(["Contrato", "Contrato", null, "Contrato", "Contrato", "Contrato"]);
    $relatorio->set_metodo(["getNumero", "getStatus", null, "getDtInicial", "getVigencia", "getValorTotal"]);
    #$relatorio->set_funcao([null, null, null, null, null, "formataMoeda"]);
    $relatorio->set_funcaoSomatorio("formataMoeda");

    $relatorio->show();

    $grid->fechaColuna();
    $grid->fechaGrid();

    $page->terminaPagina();
}