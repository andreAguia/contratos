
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

    public function get_numContratosAtivosPorAno($parametroAno = null) {

        /**
         * Informa o número de contratos ativos de um ano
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
                    WHERE idStatus = 1";

        # Coloca o ano no filtro
        if (!empty($parametroAno)) {
            $select .= " AND (SUBSTRING(numero,-4) = {$parametroAno} OR YEAR(dtInicial) = {$parametroAno})";
        }


        # Retorno
        return $contratos->count($select);
    }

    ##############################################################

    public function get_valorTotalContratosAtivosPorAno($parametroAno = null) {

        /**
         * Informa o valor total de contratos ativos de um ano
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
                    WHERE idStatus = 1";

        # Coloca o ano no filtro
        if (!empty($parametroAno)) {
            $select .= " AND (SUBSTRING(numero,-4) = {$parametroAno} OR YEAR(dtInicial) = {$parametroAno})";
        }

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

    public function verRelatorio($array) {

        /**
         * abre uma janela com o relatório
         * 
         * @param $array com o tipo de relatório e o ano
         *
         * @syntax $EstatisticaContrato->verContratosAtivosPorAno([$ano]);
         */
        if ($array[0] == "contratosAtivos") {
            $link = new Link(null, ",,/../../relatorios/contratos.porAno.ativo.php", "Ver a listagem");
            $link->set_imagem(PASTA_FIGURAS_GERAIS . "olho.png", 20, 20);
            $link->set_target("_blank");
            $link->show();
        } elseif($array[0] == "contratosEncerrados") {
            $link = new Link(null, ",,/../../relatorios/contratos.porAno.encerrado.php", "Ver a listagem");
            $link->set_imagem(PASTA_FIGURAS_GERAIS . "olho.png", 20, 20);
            $link->set_target("_blank");
            $link->show();
        } elseif($array[0] == "contratosRenovados") {
            $link = new Link(null, ",,/../../relatorios/contratos.porAno.renovado.php", "Ver a listagem");
            $link->set_imagem(PASTA_FIGURAS_GERAIS . "olho.png", 20, 20);
            $link->set_target("_blank");
            $link->show();
        }else{
            echo "---";
        }
    }

    ##############################################################
    ##############################################################

    public function get_numContratosEncerradosPorAno($parametroAno = null) {

        /**
         * Informa o número de contratos ativos de um ano
         *
         * @param $ano integer null O ano. Se for null todos os anos
         *
         * @syntax $EstatisticaContrato->get_numContratosAtivosPorAno([$ano]);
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
            $select .= " AND (SUBSTRING(numero,-4) <= {$parametroAno} OR YEAR(dtInicial) <= {$parametroAno})";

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
         * Informa o valor total de contratos ativos de um ano
         *
         * @param $ano integer null O ano. Se for null todos os anos
         *
         * @syntax $EstatisticaContrato->get_numContratosAtivosPorAno([$ano]);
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
            $select .= " AND (SUBSTRING(numero,-4) <= {$parametroAno} OR YEAR(dtInicial) <= {$parametroAno})";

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
                    WHERE idStatus = 1";

        # Coloca o ano no filtro
        if (!empty($parametroAno)) {
            $select .= " AND YEAR(tbaditivo.dtInicial) = {$parametroAno}";
        }

        # Retorno
        return $contratos->count($select);
    }

    ##############################################################
}
