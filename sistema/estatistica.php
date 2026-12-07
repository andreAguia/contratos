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

    # Pega os parâmetros
    $ano = post('ano', get_session('ano', '-- Todos --'));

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

    # Formulário de Pesquisa
    $form = new Form('?');

    # Cria um array com os anos possíveis
    $anoInicial = 1999;
    $anoAtual = date('Y');
    $anoExercicio = arrayPreenche($anoInicial, $anoAtual + 2, "d");
    array_unshift($anoExercicio, '-- Todos --');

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
    
    # Trata o ano
    if($ano == '-- Todos --'){
        $ano = null;
    }

    # Monta o array
    $array = [
        ["Contratos Vigentes (Ativos)",
            $estatistica->get_numContratosAtivosPorAno($ano),
            formataMoeda($estatistica->get_valorTotalContratosAtivosPorAno($ano)),
        ],
        ["Contratos Encerrados",
            $estatistica->get_numContratosEncerradosPorAno($ano),
            formataMoeda($estatistica->get_valorTotalContratosEncerradosPorAno($ano)),
        ],
    ];

    # Tabela
    $tabela = new Tabela();
    $tabela->set_titulo("Estatísticas dos Contratos");
    if (!empty($ano)) {
        $tabela->set_subtitulo($ano);
    }else{
        $tabela->set_subtitulo("Todos os Anos");
    }
    $tabela->set_conteudo($array);
    $tabela->set_label(["Indicador Solicitado", "Quantidade", "Valor"]);
    $tabela->set_width([60, 20, 20]);
    $tabela->set_align(["left", "center", "center"]);
    $tabela->show();

    $grid->fechaColuna();
    $grid->fechaGrid();

    $page->terminaPagina();
} else {
    loadPage("../../areaServidor/sistema/login.php");
}
