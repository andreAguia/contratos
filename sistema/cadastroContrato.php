<?php

/**
 * Cadastro de Campus
 *
 * By Alat
 */
# Reservado para o servidor logado
$idUsuario = null;

# Configuração
include "_config.php";

# Permissão de Acesso
$acesso = Verifica::acesso($idUsuario, [1, 9, 10]);

if ($acesso) {
    # Conecta ao Banco de Dados
    $intra = new Intra();
    $contratos = new Contratos();
    $contrato = new Contrato();
    $pessoal = new Pessoal();

    # Informa se estamos em manutenção
    if ($intra->get_variavel('manutencao')) {
        label('Em Manutenção');
    }

    # Faz o backup de hora em hora
    # Verifica se o backup automático está habilitado
    if ($intra->get_variavel("backupAutomatico")) {

        # Verifica as horas
        $horaBackup = $intra->get_variavel("backupHora");
        $horaAtual = date("H");

        # Compara se são diferentes
        if ($horaAtual <> $horaBackup) {
            # Realiza backup
            $processo = new Processo();
            $processo->run("php /var/www/html/areaServidor/sistema/backup.php 1 $idUsuario");
        }
    }

    # Verifica a fase do programa
    $fase = get('fase');

    # pega o id (se tiver)
    $id = soNumeros(get('id'));

    # zera as session de outras rotinas
    set_session('sessionContrato', $id);
    set_session('parametroMembro');
    set_session('parametroTipo');
    set_session('sessionParametro');
    set_session('parametroAnoPgto');
    set_session('parametroNaturezaPgto');
    set_session('origem');

    # Pega os parâmetros
    $parametroAno = post('parametroAno', get_session('parametroAno'));
    $parametroStatus = post('parametroStatus', get_session('parametroStatus', 1));
    $parametroModalidade = post('parametroModalidade', get_session('parametroModalidade'));
    $parametroNatureza = post('parametroNatureza', get_session('parametroNatureza'));
    $parametroSiafe = post('parametroSiafe', get_session('parametroSiafe'));
    $parametroEmpresa = post('parametroEmpresa', get_session('parametroEmpresa'));
    $parametroObjeto = post('parametroObjeto', get_session('parametroObjeto'));
    $inclusaoEmpresa = post('inclusaoEmpresa', get_session('inclusaoEmpresa'));
    $parametroLei = post('parametroLei', get_session('parametroLei'));
    $parametroMarcador = post('parametroMarcador', get_session('parametroMarcador'));

    $parametroSetorRequisitante = post('parametroSetorRequisitante', get_session('parametroSetorRequisitante'));    // Texto
    $parametroRequisitante = post('parametroRequisitante', get_session('parametroRequisitante', "*"));                   // Combo
    # Joga os parâmetros par as sessions
    set_session('parametroAno', $parametroAno);
    set_session('parametroStatus', $parametroStatus);
    set_session('parametroModalidade', $parametroModalidade);
    set_session('parametroNatureza', $parametroNatureza);
    set_session('parametroSiafe', $parametroSiafe);
    set_session('parametroEmpresa', $parametroEmpresa);
    set_session('parametroObjeto', $parametroObjeto);
    set_session('inclusaoEmpresa', $inclusaoEmpresa);
    set_session('parametroLei', $parametroLei);
    set_session('parametroMarcador', $parametroMarcador);

    set_session('parametroSetorRequisitante', $parametroSetorRequisitante); // Texto
    set_session('parametroRequisitante', $parametroRequisitante);           // Combo
    ################################################################
    # Começa uma nova página
    $page = new Page();
    # Rotina que aparece o número de arquivos selecionados para upload
    if ($fase == "uploadContrato" OR $fase == "uploadPublicacao") {
        $page->set_ready('$("form input").change(function(){
                          $("form p").text(this.files.length + " arquivo(s) selecionado");
                          });');
    }

    # Rotina que esconde o numero do pregão quando a modalidade é outra
    if ($fase == "editar") {
        # Rotina em Jscript
        $jscript = '// Pega os valores da modalidade
                var modalidade = $("#idModalidade").val();

                // Exibe ou não o número do pregão a partir do valor da modalidade quando o form é carregado
                if(modalidade == 2){
                    $("#numPregao").show();
                    $("#labelnumPregao").show();
                }else{
                    $("#numPregao").hide();
                    $("#labelnumPregao").hide();
                }
                
                // Exibe ou não a natureza da despesa a partir do valor da modalidade quando o form é carregado
                if(modalidade == 6){
                    $("#natDespesa").hide();
                    $("#labelnatDespesa").hide();                    
                }else{
                    $("#natDespesa").show();
                    $("#labelnatDespesa").show();
                    
                }
                
                // Exibe ou não o do número do pregão quando se muda o valor da modalidade
                $("#idModalidade").change(function(){
                    var modalidade = $("#idModalidade").val();
                    if(modalidade == 2){
                        $("#numPregao").show();
                        $("#labelnumPregao").show();
                    }else{
                        $("#numPregao").hide();
                        $("#labelnumPregao").hide();
                    }
                    
                    // Exibe ou não a natureza da despesa quando se muda o valor da modalidade
                    if(modalidade == 6){
                        $("#natDespesa").hide();
                        $("#labelnatDespesa").hide();                    
                    }else{
                        $("#natDespesa").show();
                        $("#labelnatDespesa").show();
                    }
                });';

        $page->set_ready($jscript);
    }
    $page->iniciaPagina();

    ################################################################
    # Cabeçalho da Página
    AreaServidor::cabecalho();

    if ($fase == "listar") {
        p(SISTEMA, 'grhTitulo');
        p("Versão: " . VERSAO, "versao");
        br();

        # Pega a hora
        $time_start = microtime(true);
    }

    # Abre um novo objeto Modelo
    $objeto = new Modelo();

    ################################################################
    # Nome do Modelo
    $objeto->set_nome('Contratos');

    if (!empty($parametroAno)) {
        $objeto->set_subtitulo($parametroAno);
    }

    # Botão de voltar da lista
    $objeto->set_voltarLista('cadastroContrato.php');

    # select do edita
    $objeto->set_selectEdita("SELECT numero,
                                     idModalidade,
                                     numPregao,
                                     siafe,
                                     idStatus,
                                     natDespesa,
                                     dtProposta,
                                     dtAssinatura,
                                     maoDeObra,
                                     idLei,
                                     localExecucao,
                                     idEmpresa,
                                     objeto,                                     
                                     processoSei,
                                     processo,
                                     processoPrestacao,
                                     valor,
                                     garantia,
                                     dtPublicacao,
                                     pgPublicacao,
                                     dtInicial,
                                     prazo,
                                     tipoPrazo,
                                     rubrica,
                                     valorPorAno,
                                     dtPncp,
                                     linkPncp,
                                     idPncp,
                                     obs
                                FROM tbcontrato
                              WHERE idContrato = {$id}");

    # Caminhos
    $objeto->set_linkEditar("?fase=editar");
    $objeto->set_botaoEditar(false);
    $objeto->set_linkGravar('?fase=gravar');

    # Diferencia o botão de voltar para as rotinas de editar ou incluir
    if (empty($id)) {
        $objeto->set_voltarForm("?");
    } else {
        $objeto->set_voltarForm("cadastroAditivo.php");
    }

    $objeto->set_linkListar("cadastroAditivo.php");

    $objeto->set_label(["Contrato", "Objeto", "Empresa", "Processo", "Duração & Vigência", "Situação", "Acessar"]);
    $objeto->set_classe(["Contrato", "Contrato", "Empresa", "Contrato", "Contrato", "Situacao"]);
    $objeto->set_metodo(["exibeNumeroContrato", "exibeObjetoEMarcador", "exibeEmpresaCnpj", "exibeProcessoERequisitante", "exibeTempoEVigencia", "getSituacaoAtualEAlerta"]);
    $objeto->set_width([10, 20, 22, 18, 10, 20]);
    $objeto->set_align(["center", "left", "left", "left", "center", "left"]);
    $objeto->set_exibeTempoPesquisa(false);

    # Classe do banco de dados
    $objeto->set_classBd('Contratos');

    # Nome da tabela
    $objeto->set_tabela('tbcontrato');

    # Nome do campo id
    $objeto->set_idCampo('idContrato');

    # Tipo de label do formulário
    $objeto->set_formLabelTipo(1);

    # Dados da combo status
    $status = $contratos->select('SELECT idStatus,
                                        status
                                   FROM tbstatus
                               ORDER BY status');

    array_unshift($status, array(null, null));

    # Dados da combo tipo
    $tipo = array(
        array(null, null),
        array(1, "Dias"),
        array(2, "Meses"),
    );

    # Dados da combo modalidade
    $modalidade = $contratos->select('SELECT idModalidade, modalidade, tipo
                                        FROM tbmodalidade
                                    ORDER BY tipo,modalidade');

    array_unshift($modalidade, array(null, null));

    # Dados da combo empresa
    $empresa = $contratos->select('SELECT idEmpresa,
                                         razaoSocial
                                    FROM tbempresa
                              ORDER BY razaoSocial');

    array_unshift($empresa, array(null, null));

    # Dados da combo lei
    $lei = $contratos->select('SELECT idLei,
                                      lei
                                 FROM tblei
                             ORDER BY dtPublicacao DESC');

    array_unshift($lei, array(null, null));

    # Dados da Natureza da Despesa (array está no config)
    $arrayNatureza = $contrato->getArrayNatureza();
    array_unshift($arrayNatureza, array(null, null));

    # Campos para o formulario
    $objeto->set_campos(array(
        array(
            'linha' => 1,
            'nome' => 'numero',
            'label' => 'Número:',
            'tipo' => 'texto',
            'required' => true,
            'unique' => true,
            'autofocus' => true,
            'col' => 3,
            'size' => 10,
            'padrao' => $contrato->getNovoNumeroContrato(),
        ),
        array(
            'linha' => 1,
            'nome' => 'idModalidade',
            'label' => 'Modalidade:',
            'tipo' => 'combo',
            'required' => true,
            'optgroup' => true,
            'array' => $modalidade,
            'col' => 3,
            'size' => 15,
        ),
        array(
            'linha' => 1,
            'nome' => 'numPregao',
            'label' => 'Num.Pregão:',
            'tipo' => 'texto',
            'col' => 2,
            'size' => 9,
        ),
        array(
            'linha' => 1,
            'nome' => 'siafe',
            'label' => 'Siafe:',
            'tipo' => 'texto',
            'col' => 2,
            'size' => 15,
        ),
        array(
            'linha' => 1,
            'nome' => 'idStatus',
            'label' => 'Status:',
            'tipo' => 'combo',
            'array' => $status,
            'required' => true,
            'col' => 2,
            'size' => 30,
            'padrao' => 1
        ),
        array(
            'linha' => 2,
            'nome' => 'natDespesa',
            'label' => 'Natureza da Despesa:',
            'tipo' => 'combo',
            'array' => $arrayNatureza,
            'col' => 3,
            'size' => 30,
        ),
        array(
            'linha' => 2,
            'nome' => 'dtProposta',
            'label' => 'Proposta:',
            'tipo' => 'date',
            'col' => 3,
            'size' => 15,
        ),
        array(
            'linha' => 2,
            'nome' => 'dtAssinatura',
            'label' => 'Assinatura:',
            'tipo' => 'date',
            'col' => 3,
            'size' => 15,
        ),
        array(
            'linha' => 2,
            'nome' => 'idLei',
            'label' => 'Lei:',
            'tipo' => 'combo',
            'array' => $lei,
            'required' => true,
            'col' => 3,
            'size' => 200,
        ),
        array(
            'linha' => 3,
            'nome' => 'maoDeObra',
            'label' => 'Mão de Obra Alocada:',
            'tipo' => 'simnao',
            'title' => 'Informa se o contrato tem ou não mão de obra alocada na UENF.',
            'col' => 2,
            'size' => 5,
            'padrao' => 0
        ),
        array(
            'linha' => 3,
            'nome' => 'localExecucao',
            'label' => 'Local de Execução:',
            'tipo' => 'texto',
            'col' => 10,
            'size' => 250,
        ),
        array(
            'linha' => 4,
            'nome' => 'idEmpresa',
            'label' => 'Empresa:',
            'tipo' => 'combo',
            'array' => $empresa,
            'required' => true,
            'col' => 12,
            'size' => 200,
            'padrao' => $inclusaoEmpresa,
        ),
        array(
            'linha' => 5,
            'nome' => 'objeto',
            'label' => 'Objeto:',
            'tipo' => 'textarea',
            'size' => array(80, 3),
            'col' => 12,
        ),
        array(
            'linha' => 6,
            'nome' => 'processoSei',
            'label' => 'Processo Sei:',
            'tipo' => 'sei',
            'col' => 4,
            'size' => 50,
        ),
        array(
            'linha' => 6,
            'nome' => 'processo',
            'label' => 'Processo Físico:',
            'tipo' => 'processo',
            'col' => 4,
            'size' => 50,
        ),
        array(
            'linha' => 6,
            'nome' => 'processoPrestacao',
            'label' => 'Processo de Prestação de Contas:',
            'tipo' => 'processo',
            'col' => 4,
            'size' => 50,
        ),
        array(
            'linha' => 7,
            'nome' => 'valor',
            'label' => 'Valor:',
            'tipo' => 'moeda',
            'col' => 3,
            'size' => 15,
        ),
        array(
            'linha' => 7,
            'nome' => 'garantia',
            'label' => 'Garantia: (se houver)',
            'tipo' => 'percentagem',
            'col' => 2,
            'size' => 5,
        ),
        array(
            'linha' => 7,
            'nome' => 'dtPublicacao',
            'label' => 'Publicação:',
            'tipo' => 'date',
            'col' => 3,
            'size' => 15,
        ),
        array(
            'linha' => 7,
            'nome' => 'pgPublicacao',
            'label' => 'Pag:',
            'tipo' => 'texto',
            'col' => 2,
            'size' => 10,
        ),
        array(
            'linha' => 8,
            'nome' => 'dtInicial',
            'label' => 'Data Inicial:',
            'tipo' => 'date',
            'col' => 3,
            'size' => 15,
        ),
        array(
            'linha' => 8,
            'nome' => 'prazo',
            'label' => 'Prazo:',
            'tipo' => 'numero',
            'col' => 2,
            'size' => 15,
        ),
        array(
            'linha' => 8,
            'nome' => 'tipoPrazo',
            'label' => 'Tipo:',
            'tipo' => 'combo',
            'array' => $tipo,
            'col' => 2,
            'size' => 15,
        ),
        array(
            'linha' => 8,
            'nome' => 'rubrica',
            'label' => 'Rubrica:',
            'tipo' => 'texto',
            'col' => 3,
            'size' => 20,
        ),
        array(
            'linha' => 9,
            'nome' => 'valorPorAno',
            'label' => 'Valor por Ano:',
            'tipo' => 'moeda',
            'col' => 3,
            'size' => 15,
        ),
        array(
            'linha' => 10,
            'nome' => 'dtPncp',
            'label' => 'Publicação no PNCP:',
            'tipo' => 'date',
            'col' => 3,
            'size' => 15,
            'fieldset' => 'PNCP',
        ),
        array(
            'linha' => 11,
            'nome' => 'linkPncp',
            'label' => 'Link:',
            'tipo' => 'texto',
            'col' => 9,
            'size' => 256,
        ),
        array(
            'linha' => 12,
            'nome' => 'idPncp',
            'label' => 'Id:',
            'tipo' => 'texto',
            'col' => 9,
            'size' => 256,
        ),
        array(
            'linha' => 13,
            'nome' => 'obs',
            'label' => 'Observação:',
            'tipo' => 'textarea',
            'size' => array(80, 3),
            'fieldset' => 'fecha',
        ),
    ));

    # Retira os botões de voltar e incluir da rotina de editar
    $objeto->set_botaoVoltarLista(false);
    $objeto->set_botaoIncluir(false);

    # idUsuário para o Log
    $objeto->set_idUsuario($idUsuario);

    # Botão de Upload
    if (Verifica::acesso($idUsuario, [1, 9])) {
        if (!empty($id)) {

            /*
             * Upload Contrato
             */
            $pasta = PASTA_CONTRATOS_PUBLICACAO;
            $nome = "Publicação";
            $tabela = "tbcontrato";
            $extensoes = ["pdf"];

            # Botão de Upload Publicação
            $botao1 = new Button("Upload {$nome}");
            $botao1->set_url("cadastroContratoPublicacaoUpload.php?fase=upload&id={$id}");
            $botao1->set_title("Faz o Upload da {$nome}");
            $botao1->set_target("_blank");

            /*
             * Upload Contrato
             */
            $pasta = PASTA_CONTRATOS;
            $nome = "Contrato";
            $tabela = "tbcontrato";
            $extensoes = ["pdf"];

            # Botão de Upload Contratos
            $botao2 = new Button("Upload {$nome}");
            $botao2->set_url("cadastroContratoUpload.php?fase=upload&id={$id}");
            $botao2->set_title("Faz o Upload da {$nome}");
            $botao2->set_target("_blank");

            $objeto->set_botaoEditarExtra([$botao1, $botao2]);
        }
    }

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
            # Zera a session da inclusão de contrato
            set_session('inclusaoEmpresa');

            # Limita o tamanho da tela
            $grid = new Grid();
            $grid->abreColuna(12);

            /*
             * Menu
             */

            $menu1 = new MenuBar();

            # Voltar
            $botaoVoltar = new Link("Voltar", "../../areaServidor/sistema/areaServidor.php");
            $botaoVoltar->set_class('button');
            $botaoVoltar->set_title('Voltar a página anterior');
            $botaoVoltar->set_accessKey('V');
            $menu1->add_link($botaoVoltar, "left");

            if (Verifica::acesso($idUsuario, [1, 9])) {

                # Setor Requisitante
                if (Verifica::acesso($idUsuario, 1)) {
                    $botao = new Button("Setor Requisitante", "setorRequisitante.php?i=true");
                    $botao->set_class("button secondary");
                    $menu1->add_link($botao, "right");
                }
                
                # Empresas
                $botao = new Button("Empresas", "cadastroEmpresa.php?i=true");
                $botao->set_title("Cadastro de Empresas");
                $botao->set_class("button secondary");
                $menu1->add_link($botao, "right");

                # Comissões
                $botao = new Button("Comissões", "cadastroMembros.php?i=true");
                $botao->set_title("Cadastro de Comissões");
                $botao->set_class("button secondary");
                $menu1->add_link($botao, "right");
                
                # Treinamentos
                $botao = new Button("Treinamentos", "cadastroTreinamento.php?i=true");
                $botao->set_title("Cadastro de Treinamentos dos Membros da Comissão");
                $botao->set_class("button secondary");
                $menu1->add_link($botao, "right");                

                # Modalidade
                $botao = new Button("Modalidade", "cadastroModalidade.php?i=true");
                $botao->set_title("Cadastro de Modalidade");
                $botao->set_class("button secondary");
                $menu1->add_link($botao, "right");

                # Status
                $botao = new Button("Status", "cadastroStatus.php?i=true");
                $botao->set_title("Cadastro de Status");
                $botao->set_class("button secondary");
                $menu1->add_link($botao, "right");

                # Natureza
                $botao = new Button("Natureza do Saldo", "cadastroNatureza.php?i=true");
                $botao->set_title("Cadastro de Natureza");
                $botao->set_class("button secondary");
                $menu1->add_link($botao, "right");

                # Lei
                $botao = new Button("Lei", "cadastroLei.php?i=true");
                $botao->set_title("Cadastro de Leis");
                $botao->set_class("button secondary");
                $menu1->add_link($botao, "right");

                # Marcadores
                $botao = new Button("Marcadores", "cadastroMarcador.php?i=true");
                $botao->set_title("Cadastro de Marcadores");
                $botao->set_class("button secondary");
                $menu1->add_link($botao, "right");

                # Estatística
                $botao = new Button("Estatística", "estatistica.php");
                $botao->set_title("Estatística");
                $botao->set_class("button secondary");
                #$menu1->add_link($botao, "right");
                
                # Checklist
                $botao = new Button("Checklist", "cadastroChecklist.php");
                $botao->set_title("Modelos de Checklist");
                $botao->set_class("button secondary");
                #$menu2->add_link($botao, "right");
            }

            # Relatórios
            $imagem = new Imagem(PASTA_FIGURAS . 'print.png', null, 15, 15);
            $botaoRel = new Button();
            $botaoRel->set_title("Área de Relatório");
            $botaoRel->set_url("relatorios.php");
            $botaoRel->set_imagem($imagem);
            $menu1->add_link($botaoRel, "right");

            if (Verifica::acesso($idUsuario, [1, 9])) {

                # Incluir
                $botaoInserir = new Button("Incluir Contrato", "?fase=incluir");
                $botaoInserir->set_title("Incluir");
                $menu1->add_link($botaoInserir, "right");
            }

            $menu1->show();

            # Formulário de Pesquisa
            $form = new Form('?');

            # Siafe / Objeto / Situacao
            $controle = new Input('parametroSiafe', 'texto', 'Número / Siafe / Objeto / Situação / Empresa:', 1);
            $controle->set_size(50);
            $controle->set_title('Siafe');
            $controle->set_valor($parametroSiafe);
            $controle->set_onChange('formPadrao.submit();');
            $controle->set_linha(1);
            $controle->set_col(3);
            $controle->set_autofocus(true);
            $form->add_item($controle);

            /*
             * Setor Requisitante
             */

            $result = $pessoal->select('(SELECT idlotacao, concat(IFnull(tblotacao.DIR,"")," - ",IFnull(tblotacao.GER,"")," - ",IFnull(tblotacao.nome,"")) lotacao
                                              FROM tblotacao
                                             WHERE ativo) UNION (SELECT distinct DIR, DIR
                                              FROM tblotacao
                                             WHERE ativo)
                                          ORDER BY 2');
            array_unshift($result, array('*', 'Todos'));

            $controle = new Input('parametroRequisitante', 'combo', 'Setor Requisitante / Participantes:', 1);
            $controle->set_size(30);
            $controle->set_title('Filtra por Lotação');
            $controle->set_array($result);
            $controle->set_valor($parametroRequisitante);
            $controle->set_onChange('formPadrao.submit();');
            $controle->set_linha(1);
            $controle->set_col(3);
            $form->add_item($controle);

            /*
             * Status
             */

            # Pega os dados
            $comboStatus = $contratos->select('SELECT idStatus, status
                                               FROM tbstatus
                                           ORDER BY idStatus');

            array_unshift($comboStatus, array("*", "Todos"));

            # Status
            $controle = new Input('parametroStatus', 'combo', 'Status:', 1);
            $controle->set_size(20);
            $controle->set_title('Status do contrato');
            $controle->set_valor($parametroStatus);
            $controle->set_onChange('formPadrao.submit();');
            $controle->set_linha(1);
            $controle->set_col(3);
            $controle->set_array($comboStatus);
            $form->add_item($controle);

            /*
             * Ano do Contrato
             */

            # Pega os dados
//            $comboAno = $contratos->select('SELECT DISTINCT YEAR(dtAssinatura), YEAR(dtAssinatura)
//                                                  FROM tbcontrato
//                                                 WHERE dtAssinatura IS NOT NULL
//                                              ORDER BY YEAR(dtAssinatura) DESC');

            $comboAno = range(date("Y"), 2013);
            array_unshift($comboAno, array(null, "Todos"));

            # Ano
            $controle = new Input('parametroAno', 'combo', 'Ano:', 1);
            $controle->set_size(20);
            $controle->set_title('Ano da assinatura do contrato');
            $controle->set_valor($parametroAno);
            $controle->set_onChange('formPadrao.submit();');
            $controle->set_linha(1);
            $controle->set_col(3);
            $controle->set_array($comboAno);
            $form->add_item($controle);

            /*
             * Modalidade
             */

            # Pega os dados
            $comboModalidade = $contratos->select('SELECT idModalidade, modalidade, tipo
                                               FROM tbmodalidade
                                           ORDER BY tipo, modalidade');

            array_unshift($comboModalidade, array(null, "Todos"));

            # Modalidade
            $controle = new Input('parametroModalidade', 'combo', 'Modalidade:', 1);
            $controle->set_size(20);
            $controle->set_title('Modalidade do contrato');
            $controle->set_valor($parametroModalidade);
            $controle->set_onChange('formPadrao.submit();');
            $controle->set_linha(2);
            $controle->set_optgroup(true);
            $controle->set_col(3);
            $controle->set_array($comboModalidade);
            $form->add_item($controle);

            /*
             * Natureza
             */

            # Pega os dados
            $comboNatureza = $contrato->getArrayNatureza();
            array_unshift($comboNatureza, array(null, "Todos"));

            # Natureza
            $controle = new Input('parametroNatureza', 'combo', 'Natureza da Despesa:', 1);
            $controle->set_size(20);
            $controle->set_title('Natureza da Despesa');
            $controle->set_valor($parametroNatureza);
            $controle->set_onChange('formPadrao.submit();');
            $controle->set_linha(2);
            $controle->set_col(3);
            $controle->set_array($comboNatureza);
            $form->add_item($controle);

            /*
             * Lei
             */

            $comboLei = $contratos->select('SELECT idLei,
                                      lei
                                 FROM tblei
                             ORDER BY dtPublicacao DESC');

            array_unshift($comboLei, array(null, "Todos"));

            # Lei
            $controle = new Input('parametroLei', 'combo', 'Lei:', 1);
            $controle->set_size(20);
            $controle->set_title('Lei do contrato');
            $controle->set_valor($parametroLei);
            $controle->set_onChange('formPadrao.submit();');
            $controle->set_array($comboLei);
            $controle->set_linha(2);
            $controle->set_col(3);
            $form->add_item($controle);

            # Objeto ou Situação
            $controle = new Input('parametroObjeto', 'texto', 'Objeto e/ou Situação:', 1);
            $controle->set_size(50);
            $controle->set_title('Objeto do contrato');
            $controle->set_valor($parametroObjeto);
            $controle->set_onChange('formPadrao.submit();');
            $controle->set_linha(2);
            $controle->set_col(3);
            #$form->add_item($controle);


            /*
             * Empresa
             */

            # Pega os dados
            $comboEmpresa = $contratos->select('SELECT idEmpresa, razaoSocial
                                               FROM tbempresa
                                           ORDER BY razaoSocial');

            array_unshift($comboEmpresa, array(null, "Todas"));

            # Empresa
            $controle = new Input('parametroEmpresa', 'combo', 'Empresa:', 1);
            $controle->set_size(20);
            $controle->set_title('Empresa contratada');
            $controle->set_valor($parametroEmpresa);
            $controle->set_onChange('formPadrao.submit();');
            $controle->set_linha(2);
            $controle->set_col(6);
            $controle->set_array($comboEmpresa);
            #$form->add_item($controle);

            /*
             * Marcador
             */

            # Pega os dados
            $comboMarcador = $contratos->select('SELECT idMarcador, 
                                                        marcador
                                                   FROM tbmarcador
                                               ORDER BY marcador');

            array_unshift($comboMarcador, array("*", "Todos"));

            # Marcador
            $controle = new Input('parametroMarcador', 'combo', 'Marcador:', 1);
            $controle->set_size(20);
            $controle->set_title('Marcador');
            $controle->set_valor($parametroMarcador);
            $controle->set_onChange('formPadrao.submit();');
            $controle->set_linha(2);
            $controle->set_col(3);
            $controle->set_array($comboMarcador);
            $form->add_item($controle);

            $form->show();

            # Botão 
            $botao = new BotaoGrafico();
            $botao->set_label('');
            $botao->set_title('Acessar Contrato');
            $botao->set_url("?fase=editaContrato&id={$id}");
            $botao->set_imagem(PASTA_FIGURAS_GERAIS . "olho.png", 20, 20);

            # Coloca o objeto link na tabela
            $objeto->set_link(array("", "", "", "", "", "", $botao));

            # select da lista
            $select = "SELECT idContrato,
                      idContrato,
                      idEmpresa,
                      idContrato,
                      idContrato,
                      idContrato,
                      idContrato
                 FROM tbcontrato DD JOIN tbmodalidade USING (idModalidade)
                                 JOIN tbstatus USING (idStatus)
                                 JOIN tbempresa USING (idEmpresa)
                WHERE true";

//                if (!empty($parametroEmpresa)) {
//                    $select .= " AND idEmpresa = {$parametroEmpresa}";
//                }
            # Setor Requisitante e Setores Participantes
            if ($parametroRequisitante <> "*") {
                # Verifica se o que veio é numérico
                if (is_numeric($parametroRequisitante)) {
                    $select .= " AND (setorRequisitante = {$parametroRequisitante}";
                    $select .= " OR setorParticipante1 = {$parametroRequisitante}";
                    $select .= " OR setorParticipante2 = {$parametroRequisitante}";
                    $select .= " OR setorParticipante3 = {$parametroRequisitante}";
                    $select .= " OR setorParticipante4 = {$parametroRequisitante})";
                } else { # senão é uma diretoria genérica
                    $select .= " AND (setorRequisitante IN (SELECT idLotacao FROM uenf_grh.tblotacao WHERE tblotacao.DIR = '{$parametroRequisitante}')";
                    $select .= " OR setorParticipante1 IN (SELECT idLotacao FROM uenf_grh.tblotacao WHERE tblotacao.DIR = '{$parametroRequisitante}')";
                    $select .= " OR setorParticipante2 IN (SELECT idLotacao FROM uenf_grh.tblotacao WHERE tblotacao.DIR = '{$parametroRequisitante}')";
                    $select .= " OR setorParticipante3 IN (SELECT idLotacao FROM uenf_grh.tblotacao WHERE tblotacao.DIR = '{$parametroRequisitante}')";
                    $select .= " OR setorParticipante4 IN (SELECT idLotacao FROM uenf_grh.tblotacao WHERE tblotacao.DIR = '{$parametroRequisitante}'))";
                }
            }


            if (!empty($parametroAno)) {
                $select .= " AND (SUBSTRING(numero,-4) = {$parametroAno} OR YEAR(dtAssinatura) = {$parametroAno})";
            }

            if (!empty($parametroModalidade)) {
                $select .= " AND idModalidade = {$parametroModalidade}";
            }

            if (!empty($parametroNatureza)) {
                $select .= " AND natDespesa = {$parametroNatureza}";
            }

            if (!empty($parametroSiafe)) {

                if (strpos($parametroSiafe, ' ') !== false) {

                    # Separa as palavras
                    $palavras = explode(' ', $parametroSiafe);

                    # Percorre as palavras
                    foreach ($palavras as $item) {
                        $select .= " AND (";
                        $select .= "numero LIKE '%{$item}%' OR ";
                        $select .= "siafe LIKE '%{$item}%' OR ";
                        $select .= "requisitante LIKE '%{$item}%' OR ";
                        $select .= "objeto LIKE '%{$item}%' OR ";
                        $select .= "(SELECT situacao FROM tbsituacao WHERE tbsituacao.idContrato = DD.idContrato ORDER BY idSituacao desc LIMIT 1) LIKE '%{$item}%' OR ";
                        $select .= "tbempresa.razaoSocial  LIKE '%{$item}%'";
                        $select .= ")";
                    }
                } else {

                    $select .= " AND (";
                    $select .= "numero LIKE '%{$parametroSiafe}%' OR ";
                    $select .= "siafe LIKE '%{$parametroSiafe}%' OR ";
                    $select .= "requisitante LIKE '%{$parametroSiafe}%' OR ";
                    $select .= "objeto LIKE '%{$parametroSiafe}%' OR ";
                    $select .= "(SELECT situacao FROM tbsituacao WHERE tbsituacao.idContrato = DD.idContrato ORDER BY idSituacao desc LIMIT 1) LIKE '%{$parametroSiafe}%' OR ";
                    $select .= "tbempresa.razaoSocial  LIKE '%{$parametroSiafe}%'";
                    $select .= ")";
                    #$objeto->set_textoRessaltado($parametroSiafe);
                }
            }

            if (!empty($parametroMarcador) AND $parametroMarcador <> "*") {
                $select .= " AND (marcador1 = {$parametroMarcador} OR marcador2 = {$parametroMarcador} OR marcador3 = {$parametroMarcador}";
                $select .= " OR marcador4 = {$parametroMarcador} OR marcador5 = {$parametroMarcador} OR marcador6 = {$parametroMarcador})";
            }

            if (!empty($parametroStatus) AND $parametroStatus <> "*") {
                # A comparacao 'e um pouco diferente aqui para possibilitar
                # O valor padrao inicial ser 1 => Ativos
                $select .= " AND idStatus = {$parametroStatus}";
            }

            if (!empty($parametroLei)) {
                $select .= " AND idLei = {$parametroLei}";
            }

            /*
             * Rotina abaixo ordena seguindo os seguintes critérios:
             * 1 - pela data de término do último termo aditivo onde o prazo não é nulo
             *     quando tiver termo aditivo. 
             *     Caso não tenha termo pega a data de término do contrato.
             * 2 - pelo número do contrato
             */

            $select .= " ORDER BY (IFNULL(
                      (SELECT IF(tipoPrazo = 2,
                          SUBDATE(ADDDATE(dtInicial, INTERVAL prazo MONTH), INTERVAL 1 DAY),
                              ADDDATE(dtInicial, INTERVAL prazo-1 DAY)) as dtFinal
                         FROM tbaditivo
                        WHERE tbaditivo.idContrato = DD.idContrato
                          AND prazo IS NOT NULL 
                     ORDER BY dtAssinatura desc LIMIT 1),
                     IF(tipoPrazo = 2,SUBDATE(ADDDATE(dtInicial, INTERVAL prazo MONTH), INTERVAL 1 DAY),ADDDATE(dtInicial, INTERVAL prazo-1 DAY)))), numero";

            #echo $select;
            $objeto->set_selectLista($select);

            $objeto->listar();

            # Exibe o rodapé
            AreaServidor::rodape($idUsuario, false);

            # Calcula e exibe o tempo
            $time_end = microtime(true);
            $time = $time_end - $time_start;
            p(number_format($time, 4, '.', ',') . " segundos", "right", "f10");

            $grid->fechaColuna();
            $grid->fechaGrid();
            break;

        ################################################################

        case "editar":
        case "excluir":
            $objeto->$fase($id);
            break;

        ################################################################

        case "gravar":
            $objeto->gravar($id, "cadastroContratoExtra.php", "cadastroContratoPosGravacao.php");
            break;

        ################################################################

        case "incluir":

            # Limita o tamanho da tela
            $grid = new Grid();
            $grid->abreColuna(12);

            # Cria um menu
            $menu1 = new MenuBar();

            # Voltar
            $botaoVoltar = new Link("Voltar", "?");
            $botaoVoltar->set_class('button');
            $botaoVoltar->set_title('Voltar a página anterior');
            $botaoVoltar->set_accessKey('V');
            $menu1->add_link($botaoVoltar, "left");

            # Incluir
            $botaoInserir = new Button("Incluir Contrato", "?fase=incluir");
            $botaoInserir->set_title("Incluir");
            #$menu1->add_link($botaoInserir, "right");

            $menu1->show();

            # Formulário de Pesquisa
            $form = new Form('?fase=valida');

            # Titulo
            titulo("Inclusão de Contrato");
            br(2);

            $grid->fechaColuna();
            $grid->fechaGrid();

            # Limita o tamanho da tela
            $grid = new Grid("center");
            $grid->abreColuna(8);

            callout("Inicialmente informe a empresa contratada, caso seja uma empresa nova o cadastro deverá ser feito antes do cadastro do contrato !!");
            br();

            # Pega os dados
            $comboEmpresa = $contratos->select('SELECT idEmpresa, razaoSocial
                                               FROM tbempresa
                                           ORDER BY razaoSocial');

            array_unshift($comboEmpresa, array(null, null));
            array_unshift($comboEmpresa, array("nova", "Nova Empresa"));

            # Empresa
            $controle = new Input('inclusaoEmpresa', 'combo', 'Empresa:', 1);
            $controle->set_size(100);
            $controle->set_title('Empresa contratada');
            $controle->set_valor(null);
            $controle->set_linha(1);
            $controle->set_col(12);
            $controle->set_array($comboEmpresa);
            $controle->set_autofocus(true);
            $form->add_item($controle);

            # submit
            $controle = new Input('submit', 'submit');
            $controle->set_valor('Continua');
            $controle->set_linha(3);
            $controle->set_tabIndex(3);
            $controle->set_accessKey('E');
            $form->add_item($controle);

            $form->show();

            $grid->fechaColuna();
            $grid->fechaGrid();
            break;

        ################################################################

        case "valida":

            # Verifica se é nova
            if ($inclusaoEmpresa == "nova") {
                loadPage("cadastroEmpresa.php?fase=editar");
            }

            if (empty($inclusaoEmpresa)) {
                loadPage("?fase=incluir");
            }

            if (is_numeric($inclusaoEmpresa)) {
                loadPage("?fase=editar");
            }

            break;

        ################################################################

        case "editaContrato":
            /*
             * O sistema passa por aqui somente por causa da session no início desse código
             */

            loadPage("cadastroAditivo.php?i=true");
            break;

        ################################################################
    }

    $page->terminaPagina();
} else {
    loadPage("../../areaServidor/sistema/login.php");
}
