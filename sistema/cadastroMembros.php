<?php

/**
 * Cadastro de Campus
 *  
 * By Alat
 */
# Reservado para o servidor logado
$idUsuario = null;

# Configuração
include ("_config.php");

# Permissão de Acesso
$acesso = Verifica::acesso($idUsuario, [1, 9]);

if ($acesso) {

    # Pega a hora
    $time_start = microtime(true);

    # Conecta ao Banco de Dados
    $contratos = new Contratos();

    # log
    if (get('i', false)) {
        # Grava no log a atividade
        $atividade = "Acessou a área que lista os servidores das comissões de fiscalização.";
        $data = date("Y-m-d H:i:s");
        $intra->registraLog($idUsuario, $data, $atividade, null, null, 7);
    }

    # Verifica a fase do programa
    $fase = get("fase");

    # pega o id (se tiver)
    $id = soNumeros(get("id"));

    # Pega o idContrato caso seja o link para abrir um contrato
    $idContrato = soNumeros(get("idContrato"));

    # Pega os parâmetros
    $parametroMembro = post("parametroMembro", get_session('parametroMembro'));
    $parametroTipo = post("parametroTipo", get_session('parametroTipo'));

    # Joga os parâmetros par as sessions
    set_session('parametroMembro', $parametroMembro);
    set_session('parametroTipo', $parametroTipo);

    # Começa uma nova página
    $page = new Page();
    $page->iniciaPagina();

    # Cabeçalho da Página
    AreaServidor::cabecalho();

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

            # Limita o tamanho da tela
            $grid = new Grid();
            $grid->abreColuna(12);

            # Cria um menu
            $menu = new MenuBar();

            # Botão voltar
            $linkBotao1 = new Link("Voltar", "cadastroContrato.php");
            $linkBotao1->set_class('button');
            $linkBotao1->set_title('Volta para a página anterior');
            $linkBotao1->set_accessKey('V');
            $menu->add_link($linkBotao1, "left");

            # Cadastro de Membros Externos
            $botao = new Button("Membros Externos", "cadastroMembrosExternos.php?i=true");
            $botao->set_title("Cadastro de Membros Externos");
            $menu->add_link($botao, "right");

            # Cadastro de Tipos de Membros de Comissao
            $linkBotao1 = new Link("Tipos de Membros", "cadastroTipoMembro.php");
            $linkBotao1->set_class('button');
            $linkBotao1->set_title('Cadastro dos tipos de membros de comissão');
            $menu->add_link($linkBotao1, "right");
            $menu->show();

            /*
             *  Formulário de Pesquisa
             */
            $form = new Form('?');
            /*
             * Membro
             */

            # Pega os dados
            $comboMembro = $contratos->select('SELECT DISTINCT idServidor, tbpessoa.nome
                                                  FROM uenf_contratos.tbcomissao LEFT JOIN uenf_grh.tbservidor USING (idServidor)
                                                                                      JOIN uenf_grh.tbpessoa USING (idPessoa)
                                           ORDER BY tbpessoa.nome');

            array_unshift($comboMembro, array(null, "Todas"));

            # Membro
            $controle = new Input('parametroMembro', 'texto', 'Membro:', 1);
            $controle->set_size(20);
            $controle->set_title('Pesquisa por Membro da Comissão');
            $controle->set_valor($parametroMembro);
            $controle->set_onChange('formPadrao.submit();');
            $controle->set_linha(1);
            $controle->set_col(5);
            #$controle->set_array($comboMembro);
            $controle->set_autofocus(true);
            $form->add_item($controle);

            # Dados da combo tipo
            $tipo = $contratos->select('SELECT idTipoMembro,
                                     tipo
                                FROM tbtipomembro
                            ORDER BY numOrdem');
            array_unshift($tipo, array(null, "Todos"));

            # Tipo de Membro
            $controle = new Input('parametroTipo', 'combo', 'Tipo:', 1);
            $controle->set_size(20);
            $controle->set_title('Pesquisa por Membro da Comissão');
            $controle->set_valor($parametroTipo);
            $controle->set_onChange('formPadrao.submit();');
            $controle->set_linha(1);
            $controle->set_col(3);
            $controle->set_array($tipo);
            $form->add_item($controle);

            $form->show();

            $select = "(SELECT uenf_grh.tbpessoa.nome,
                                idComissao,
                                idContrato,
                                idContrato,
                                idComissao
                           FROM tbcomissao JOIN uenf_grh.tbservidor USING(idServidor)
                                           JOIN uenf_grh.tbpessoa USING(idPessoa)
                                      LEFT JOIN tbcontrato USING (idContrato)     
                          WHERE TRUE";

            # Membro
            if (!is_null($parametroMembro)) {

                # Verifica se tem espaços
                if (strpos($parametroMembro, ' ') !== false) {
                    # Separa as palavras
                    $palavras = explode(' ', $parametroMembro);

                    # Percorre as palavras
                    foreach ($palavras as $item) {
                        $select .= ' AND (tbpessoa.nome LIKE "%' . $item . '%")';
                    }
                } else {
                    $select .= ' AND (';
                    $select .= 'tbpessoa.nome LIKE "%' . $parametroMembro . '%")';
                }
            }

            # Tipo            
            if (!empty($parametroTipo)) {
                $select .= " AND idTipoMembro = {$parametroTipo}";
            }

            $select .= " ) UNION 
                    (SELECT tbmembroexterno.nome,
                            idComissao,
                            idContrato,
                            idContrato,
                            idComissao
                       FROM tbcomissao JOIN tbmembroexterno USING (idMembroExterno)
                                  LEFT JOIN tbcontrato USING (idContrato)
                       WHERE TRUE";
            
            # Membro e objeto
            if (!empty($parametroMembro)) {
                $select .= " AND tbmembroexterno.nome like '%{$parametroMembro}%'";
            }

            # Tipo            
            if (!empty($parametroTipo)) {
                $select .= " AND idTipoMembro = {$parametroTipo}";
            }

            $select .= ") ORDER BY 1";

            $row = $contratos->select($select);

            # Monta a tabela
            $tabela = new Tabela();
            $tabela->set_titulo("Membros de Comissão de Fiscalização");
            $tabela->set_label(["Servidor", "Tipo", "Contrato", "Objeto", "Designação"]);
            $tabela->set_align(["left", "center", "center", "left", "left"]);
            $tabela->set_width([20, 10, 10, 40, 20]);
            $tabela->set_funcaoDepoisClasse([null, "ressaltaSaiu"]);
            $tabela->set_classe([null, "Comissao", "Contrato", "Contrato", "Comissao"]);
            $tabela->set_metodo([null, "exibe_membroTipo", "exibeNumeroContratoEStatus", "exibeObjeto", "getDadosDesignacao"]);
            $tabela->set_conteudo($row);
            $tabela->set_rowspan([0, 5]);
            $tabela->set_grupoCorColuna(0);
            $tabela->show();

            # Calcula e exibe o tempo
            $time_end = microtime(true);
            $time = $time_end - $time_start;
            p(number_format($time, 4, '.', ',') . " segundos", "right", "f10");

            break;

        ################################################################

        case "editaContrato":
            /*
             * O sistema passa por aqui para gerar a sessao de volta
             */

            # Gera a origem
            set_session("origem","cadastroMembros.php");
            
            # idContrato
            set_session('sessionContrato', $idContrato);
            
            loadPage("cadastroAditivo.php?i=true");
            break;

        ################################################################
    }

    $page->terminaPagina();
} else {
    loadPage("../../areaServidor/sistema/login.php");
}    