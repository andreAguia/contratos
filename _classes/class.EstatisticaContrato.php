
<?php

class EstatisticaContrato {

    /**
     * Abriga as várias rotina referentes a estatística de Contrato
     *
     * @author André Águia (Alat) - alataguia@gmail.com
     */
    ##############################################################

    public function __construct() {
        /**
         * Inicia a Classe somente
         *
         * @param $idContrato integer null O id do concurso
         *
         * @syntax $concurso = new Concurso([$idConcurso]);
         */
    }

    ##############################################################
    ##############################################################

    public function verLista($array) {

        /**
         * Rotina que exibe um botão para a listagem de contratos
         * 
         * @param $array com o tipo de relatório e o ano
         *
         * @syntax $EstatisticaContrato->verLista([$array]);
         */
        if ($array[0] == "contratosVigentes") {
            $link = new Link(null, ",,/../../relatorios/contratos.vigentes.php", "Ver a listagem");
            $link->set_imagem(PASTA_FIGURAS_GERAIS . "olho.png", 20, 20);
            $link->set_target("_blank");
            $link->show();
        } elseif ($array[0] == "contratosCelebrados") {
            $link = new Link(null, ",,/../../relatorios/contratos.porAno.celebrados.php?ano=$array[1]", "Ver a listagem");
            $link->set_imagem(PASTA_FIGURAS_GERAIS . "olho.png", 20, 20);
            $link->set_target("_blank");
            $link->show();
        } elseif ($array[0] == "contratosEncerrados") {
            $link = new Link(null, ",,/../../relatorios/contratos.porAno.encerrado.php?ano=$array[1]", "Ver a listagem");
            $link->set_imagem(PASTA_FIGURAS_GERAIS . "olho.png", 20, 20);
            $link->set_target("_blank");
            $link->show();
        } elseif ($array[0] == "contratosRenovados") {
            $link = new Link(null, ",,/../../relatorios/contratos.porAno.renovado.php?ano=$array[1]", "Ver a listagem");
            $link->set_imagem(PASTA_FIGURAS_GERAIS . "olho.png", 20, 20);
            $link->set_target("_blank");
            $link->show();
        } elseif ($array[0] == "contratosComAditivo") {
            $link = new Link(null, ",,/../../relatorios/contratos.comAditivos.php", "Ver a listagem");
            $link->set_imagem(PASTA_FIGURAS_GERAIS . "olho.png", 20, 20);
            $link->set_target("_blank");
            $link->show();
        } elseif ($array[0] == "contratosProximosVencimentos") {
            $link = new Link(null, ",,/../../relatorios/contratos.proximoVencimento.php", "Ver a listagem");
            $link->set_imagem(PASTA_FIGURAS_GERAIS . "olho.png", 20, 20);
            $link->set_target("_blank");
            $link->show();
        } else {
            echo "---";
        }
    }

    ##############################################################

    /*
     * Contratos Vigentes
     * 
     * São os contratos ATIVOS na data atual
     */

    public function get_numContratosVigentes() {

        /**
         * Informa o número de contratos vigentes / ativos
         *
         * @syntax $EstatisticaContrato->get_numContratosVigentes();
         */
        # Conecta ao Banco de Dados
        $contratos = new Contratos();

        # Monta o Select
        $select = "SELECT idContrato                     
                     FROM tbcontrato
                    WHERE idStatus = 1";

        # Retorno
        return $contratos->count($select);
    }

    ##############################################################

    public function get_valorTotalContratosVigentes() {

        /**
         * Informa o número de contratos vigentes / ativos
         *
         * @syntax $EstatisticaContrato->get_numContratosVigentes();
         */
        # Conecta ao Banco de Dados
        $contratos = new Contratos();
        $contrato = new Contrato();

        # Inicia a variável somatorio
        $somatorio = 0;

        # Monta o Select
        $select = "SELECT idContrato                     
                     FROM tbcontrato
                    WHERE idStatus = 1";

        # Pega os contratos
        $row = $contratos->select($select);

        # Calcula o valor total
        foreach ($row as $item) {
            $somatorio += $contrato->getValorTotal($item[0]);
        }

        # Retorno
        return $somatorio;
    }

    ##############################################################
    ##############################################################

    /*
     * Contratos Celebrados
     * 
     * São contratos ATIVOS ou INATIVOS iniciados em um ano determinado
     * 
     */

    public function get_numContratosCelebradosPorAno($parametroAno = null) {

        /**
         * Informa o número de contratos celebrados em um ano determinado
         *
         * @param $ano integer null O ano. Se for null todos os anos
         *
         * @syntax $EstatisticaContrato->get_numContratosAtivosPorAno([$ano]);
         */
        # Conecta ao Banco de Dados
        $contratos = new Contratos();

        # Monta o Select
        $select = "SELECT idContrato                     
                     FROM tbcontrato
                    WHERE YEAR(dtInicial) = {$parametroAno}";

        # Retorno
        return $contratos->count($select);
    }

    ##############################################################

    public function get_valorTotalContratosCelebradosPorAno($parametroAno = null) {

        /**
         * Informa o valor total de contratos celebrados em um ano determinado
         *
         * @param $ano integer null O ano. Se for null todos os anos
         *
         * @syntax $EstatisticaContrato->get_numContratosAtivosPorAno([$ano]);
         */
        # Conecta ao Banco de Dados
        $contratos = new Contratos();
        $contrato = new Contrato();

        # Inicia a variável de retorno
        $retorno = 0;

        # Monta o Select
        $select = "SELECT idContrato                     
                     FROM tbcontrato
                    WHERE YEAR(dtInicial) = {$parametroAno}";

        # Pega os contratos
        $row = $contratos->select($select);

        # Calcula o valor total
        foreach ($row as $item) {
            $retorno += $contrato->getValorTotal($item[0]);
        }

        # Retorno
        return $retorno;
    }

    ##############################################################    
    ##############################################################

    /*
     * Contratos Encerrados
     * 
     * São contratos INATIVOS encerrados em um determinado ano
     * 
     */

    public function get_numContratosEncerradosPorAno($parametroAno = null) {

        /**
         * Informa o número de contratos encerrados em um determinado ano
         *
         * @param $ano integer null O ano. Se for null todos os anos
         *
         * @syntax $EstatisticaContrato->get_numContratosEncerradosPorAno([$ano]);
         */
        # Conecta ao Banco de Dados
        $contratos = new Contratos();
        $contrato = new Contrato();

        # Inicia a variável contador
        $contador = 0;

        # Monta o Select
        $select = "SELECT idContrato                     
                     FROM tbcontrato
                    WHERE idStatus <> 1";

        # Verifica se tem ou não ano
        if (empty($parametroAno)) {

            # Retorna o número de contratos encontrado
            return $contratos->count($select);
        } else {
            # Retira o que iniciaram depois
            $select .= " AND YEAR(dtInicial) <= {$parametroAno}";

            # Pega os contratos
            $row = $contratos->select($select);

            # Percorre os contratos
            foreach ($row as $item) {

                # Pega a data de vigência deste contrato
                $dtVigência = $contrato->getVigencia($item[0]);

                # Verifica se é no ano pedido e incrementa o contador
                if (year($dtVigência) == $parametroAno) {
                    $contador++;
                }
            }

            # Retorno
            return $contador;
        }
    }

    ##############################################################

    public function get_valorTotalContratosEncerradosPorAno($parametroAno = null) {

        /**
         * Informa o valor total de contratos encerrados em um determinado ano
         *
         * @param $ano integer null O ano. Se for null todos os anos
         *
         * @syntax $EstatisticaContrato->get_valorTotalContratosEncerradosPorAno([$ano]);
         */
        # Conecta ao Banco de Dados
        $contratos = new Contratos();
        $contrato = new Contrato();

        # Inicia a variável de soma
        $somatorio = 0;

        # Monta o Select
        $select = "SELECT idContrato                     
                     FROM tbcontrato
                    WHERE idStatus <> 1";

        # Verifica se tem ou não ano
        if (empty($parametroAno)) {
            # Pega os contratos
            $row = $contratos->select($select);

            # Calcula o valor total
            foreach ($row as $item) {
                $somatorio += $contrato->getValorTotal($item[0]);
            }

            # Retorno
            return $somatorio;
        } else {
            # Retira o que iniciaram depois
            $select .= " AND YEAR(dtInicial) <= {$parametroAno}";

            # Pega os contratos
            $row = $contratos->select($select);

            # Percorre os contratos
            foreach ($row as $item) {
                # Pega a data de vigência deste contrato
                $dtVigência = $contrato->getVigencia($item[0]);

                # Verifica se é no ano pedido e incrementa o contador
                if (year($dtVigência) == $parametroAno) {
                    $somatorio += $contrato->getValorTotal($item[0]);
                }
            }

            # Retorno
            return $somatorio;
        }
    }

    ##############################################################
    ##############################################################

    public function get_numContratosRenovadosPorAno($parametroAno = null) {

        /**
         * Informa o número de contratos renovados de um ano
         *
         * @param $ano integer null O ano. Se for null todos os anos
         *
         * @syntax $EstatisticaContrato->get_numContratosRenovadosPorAno([$ano]);
         */
        # Conecta ao Banco de Dados
        $contratos = new Contratos();
        $contrato = new Contrato();

        # Inicia a variável de retorno
        $retorno = 0;

        # Monta o Select
        $select = "SELECT idContrato                     
                     FROM tbcontrato LEFT JOIN tbaditivo USING(idContrato)
                    WHERE YEAR(tbaditivo.dtInicial) = {$parametroAno}                        
                    AND (
                          tbaditivo.objeto LIKE '%prorrogacao%'
                       OR tbaditivo.objeto LIKE '%prorrogacão%'
                       OR tbaditivo.objeto LIKE '%prorrogação%'
                       OR tbaditivo.objeto LIKE '%prorrogacão%'
                       )";

        # Retorno
        return $contratos->count($select);
    }

    ##############################################################
    ##############################################################

    /*
     * Contratos Próximos do Vencimento
     * 
     * São contratos ATIVOS com a data de vencimento (vigência) terminando em 90 e 180 dias
     * 
     */

    public function get_numContratosProximoVencimento() {

        /**
         * Informa o número de contratos próximos do vencimento
         *
         * @syntax $EstatisticaContrato->get_numContratosProximoVencimento();
         */
        # Conecta ao Banco de Dados
        $contratos = new Contratos();
        $contrato = new Contrato();

        # Inicia a variável contador
        $contador = 0;

        # Monta o Select
        $select = "SELECT idContrato                     
                     FROM tbcontrato
                    WHERE idStatus = 1";

        # Pega os contratos
        $row = $contratos->select($select);

        # Percorre os contratos
        foreach ($row as $item) {

            # Pega a data de vigência deste contrato
            $dtVigência = $contrato->getVigencia($item[0]);

            # Verifica se está pŕóxima de chegar (180 dias)
            if (estaProximaDeChegar($dtVigência, 180)) {
                $contador++;
            }
        }

        # Retorno
        return $contador;
    }

    ##############################################################
    ##############################################################

    /*
     * Contratos Com Aditivos
     * 
     * São contratos ATIVOS com algum aditivo
     * 
     */

    public function get_numContratosComAditivos() {

        /**
         * Informa o número de contratos celebrados em um ano determinado
         *
         * @param $ano integer null O ano. Se for null todos os anos
         *
         * @syntax $EstatisticaContrato->get_numContratosAtivosPorAno([$ano]);
         */
        # Conecta ao Banco de Dados
        $contratos = new Contratos();
        $aditivo = new Aditivo();

        # Inicia a variável contador
        $contador = 0;

        # Monta o Select
        $select = "SELECT idContrato                     
                     FROM tbcontrato
                    WHERE idStatus = 1";

        # Pega os contratos
        $row = $contratos->select($select);

        # Percorre os contratos
        foreach ($row as $item) {

            # Verifica se está pŕóxima de chegar (180 dias)
            if ($aditivo->temAditivo($item[0])) {
                $contador++;
            }
        }

        # Retorno
        return $contador;
    }

    ##############################################################
    
    public function get_valorTotalContratosComAditivos() {

        /**
         * Informa o número de contratos celebrados em um ano determinado
         *
         * @param $ano integer null O ano. Se for null todos os anos
         *
         * @syntax $EstatisticaContrato->get_numContratosAtivosPorAno([$ano]);
         */
        # Conecta ao Banco de Dados
        $contratos = new Contratos();
        $contrato = new Contrato();
        $aditivo = new Aditivo();

        # Inicia a variável contador
        $somatorio = 0;

        # Monta o Select
        $select = "SELECT idContrato                     
                     FROM tbcontrato
                    WHERE idStatus = 1";

        # Pega os contratos
        $row = $contratos->select($select);

        # Percorre os contratos
        foreach ($row as $item) {

            # Verifica se está pŕóxima de chegar (180 dias)
            if ($aditivo->temAditivo($item[0])) {
                $somatorio += $contrato->getValorTotal($item[0]);
            }
        }

        # Retorno
        return $somatorio;
    }

    ##############################################################
}
