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
                      idAditivo,
                      tbaditivo.objeto,
                      idContrato,
                      idContrato,
                      idContrato
                 FROM tbcontrato LEFT JOIN tbaditivo USING(idContrato)
                WHERE idStatus = 1";

    # Coloca o ano no filtro
        if (!empty($ano)) {
            $select .= " AND YEAR(tbaditivo.dtInicial) = {$ano}";
        }


    $select .= " ORDER BY numero";

    $resumo = $contratos->select($select);

    # Monta o Relatório
    $relatorio = new Tabela();
    $relatorio->set_titulo("Contratos Ativos Renovados Por Ano de Renovação");
    $relatorio->set_subtitulo($ano);
    #$relatorio->set_cabecalhoGerencia("Setor de Contratos");

    $relatorio->set_conteudo($resumo);
    $relatorio->set_label(["Contrato", "Status", "Objeto do Aditivo", "Data Inicial"]);

    $relatorio->set_width([10, 15, 15, 15]);
    $relatorio->set_align(["center", "center", "left"]);
    #$relatorio->set_bordaInterna(true);
    $relatorio->set_colunaSomatorio(5);

    $relatorio->set_classe(["Contrato", "Aditivo", null, "Aditivo"]);
    $relatorio->set_metodo(["getNumero", "exibeTipoNumerado", null, "getDtInicial"]);
    #$relatorio->set_funcao([null, null, null, null, null, "formataMoeda"]);

    $relatorio->show();

    $page->terminaPagina();
}