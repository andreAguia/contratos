<?php

/**
 * Cadastro de Status
 *
 * By Alat
 */
# Reservado para o servidor logado
$idUsuario = null;

# Configuração
include "_config.php";

# Permissão de Acesso
$acesso = Verifica::acesso($idUsuario, [1, 9]);

if ($acesso) {
    # Inicia a classe de estatística
    $estatistica = new EstatisticaContrato();

    # log
    if (get('i', false)) {
        # Grava no log a atividade
        $atividade = "Acessou área de estatistica.";
        $data = date("Y-m-d H:i:s");
        $intra->registraLog($idUsuario, $data, $atividade, null, null, 7);
    }

    # Verifica a fase do programa
    $fase = get('fase');

    # Pega os parâmetros
    $ano = post('ano', get_session('ano', date("Y")));

    # Joga os parâmetros par as sessions
    set_session('ano', $ano);

    # Começa uma nova página
    $page = new Page();
    $page->iniciaPagina();

    # Cabeçalho da Página
    AreaServidor::cabecalho();
    br();

    # Limita o tamanho da tela
    $grid = new Grid();
    $grid->abreColuna(12);

    # Cria um menu
    $menu1 = new MenuBar();

    # Voltar
    $botaoVoltar = new Link("Voltar", "cadastroContrato.php");
    $botaoVoltar->set_class('button');
    $botaoVoltar->set_title('Voltar a página anterior');
    $botaoVoltar->set_accessKey('V');
    $menu1->add_link($botaoVoltar, "left");
    $menu1->show();

    $grid->fechaColuna();
    $grid->fechaGrid();

    $grid = new Grid("center");
    $grid->abreColuna(8);

    ################################################################
    switch ($fase) {
        case "":
            br(8);
            aguarde();
            br();

            # Limita a tela
            $grid1 = new Grid("center");
            $grid1->abreColuna(5);
            p("Aguarde...", "center");
            $grid1->fechaColuna();
            $grid1->fechaGrid();

            loadPage('?fase=listar');
            break;

        ################################################################

        case "listar":

            # Formulário de Pesquisa
            $form = new Form('?');

            # Cria um array com os anos possíveis
            $anoInicial = 1999;
            $anoAtual = date('Y');
            $anoExercicio = arrayPreenche($anoInicial, $anoAtual + 2, "d");

            $controle = new Input('ano', 'combo', 'Ano Exercício:', 1);
            $controle->set_size(8);
            $controle->set_title('Filtra por Ano exercício');
            $controle->set_array($anoExercicio);
            $controle->set_valor(date("Y"));
            $controle->set_valor($ano);
            $controle->set_onChange('formPadrao.submit();');
            $controle->set_linha(1);
            $controle->set_col(2);
            $controle->set_autofocus(true);
            $form->add_item($controle);

            $form->show();

            # Monta o array
            $array1 = [
                ["Contratos Vigentes",
                    "São os contratos ATIVOS na data atual",
                    $estatistica->get_numContratosVigentes(),
                    formataMoeda($estatistica->get_valorTotalContratosVigentes()),
                    ["contratosVigentes", null],
                ],
                ["Contratos Com Aditivos",
                    "São contratos ATIVOS com algum aditivo",
                    $estatistica->get_numContratosComAditivos(),
                    formataMoeda($estatistica->get_valorTotalContratosComAditivos()),
                    ["contratosComAditivo", null]
                ],
                ["Contratos Próximos do Vencimento",
                    "São os contratos Com até 180 dias (6 meses) para terminar",
                    $estatistica->get_numContratosProximoVencimento(),
                    "--",
                    ["contratosProximosVencimentos", null]
                ],
            ];

            # Tabela 1
            $tabela = new Tabela();
            $tabela->set_titulo("Estatísticas dos Contratos");
            $tabela->set_subtitulo("Independente do Ano");
            $tabela->set_conteudo($array1);
            $tabela->set_label(["Indicador Solicitado", "Descrição", "Quantidade", "Valor", "Ver"]);
            $tabela->set_width([25, 35, 15, 15, 10]);
            $tabela->set_align(["left", "left"]);

            $tabela->set_classe([null, null, null, null, "EstatisticaContrato"]);
            $tabela->set_metodo([null, null, null, null, "verLista"]);

            $tabela->show();

            $array2 = [
                ["Contratos Celebrados",
                    "São contratos ATIVOS ou INATIVOS iniciados em {$ano}",
                    $estatistica->get_numContratosCelebradosPorAno($ano),
                    formataMoeda($estatistica->get_valorTotalContratosCelebradosPorAno($ano)),
                    ["contratosCelebrados", $ano],
                ],
                ["Contratos Encerrados",
                    "São contratos INATIVOS encerrados em {$ano}",
                    $estatistica->get_numContratosEncerradosPorAno($ano),
                    formataMoeda($estatistica->get_valorTotalContratosEncerradosPorAno($ano)),
                    ["contratosEncerrados", $ano]
                ],
                ["Contratos Renovados",
                    "São os contratos renovados / prorrogados em {$ano}",
                    $estatistica->get_numContratosRenovadosPorAno($ano),
                    "--",
                    ["contratosRenovados", $ano]
                ],
            ];

            # Tabela 2
            $tabela = new Tabela();
            $tabela->set_titulo("Estatísticas dos Contratos");
            $tabela->set_subtitulo("Ano: {$ano}");
            $tabela->set_conteudo($array2);
            $tabela->set_label(["Indicador Solicitado", "Descrição", "Quantidade", "Valor", "Ver"]);
            $tabela->set_width([25, 35, 15, 15, 10]);
            $tabela->set_align(["left", "left"]);

            $tabela->set_classe([null, null, null, null, "EstatisticaContrato"]);
            $tabela->set_metodo([null, null, null, null, "verLista"]);

            $tabela->show();
            break;

        ################################################################
    }

    $grid->fechaColuna();
    $grid->fechaGrid();

    $page->terminaPagina();
} else {
    loadPage("../../areaServidor/sistema/login.php");
}
