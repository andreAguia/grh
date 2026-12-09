<?php

class Formacao {

    /**
     * Abriga as várias rotina do Cadastro de Formação Escolar do servidor
     * 
     * @author André Águia (Alat) - alataguia@gmail.com  
     */
    ###########################################################

    function get_dados($id) {

        /**
         * Fornece os todos os dados de um id
         */
        # Pega os dados
        $select = "SELECT *
                     FROM tbformacao
                    WHERE idFormacao = {$id}";

        $pessoal = new Pessoal();
        return $pessoal->select($select, false);
    }

    ###########################################################

    function exibeCurso($id) {

        /**
         * Fornece Detalhes do curso
         */
        # Verifica se tem id
        if (empty($id)) {
            return null;
        } else {
            # Pega os dados
            $dados = $this->get_dados($id);

            # Trata carga horária
            if (!empty($dados['horas'])) {
                $dados['horas'] .= " horas";
            }

            pLista(
                    $dados['habilitacao'],
                    $dados['instEnsino'],
                    $dados['anoTerm'],
                    $dados['horas']
            );
        }
    }

    ###########################################################

    function get_escolaridade($idServidor) {
        /**
         * Fornece a escolaridade de um servidor seja pelo cargo, 
         * seja pelo cadastro de formação. o que tiver maior escolaridade
         */
        # inicia as variáveis
        $idEscolaridade = 0;

        # Conecta ao banco de dados
        $pessoal = new Pessoal();

        # Pega o idPessoa desse servidor
        $idPessoa = $pessoal->get_idPessoa($idServidor);

        # Pega o id cargo do servidor
        $idCargo = $pessoal->get_idCargo($idServidor);

        # Pega o cargo específico
        if (!empty($idCargo)) {
            $idTipoCargo = $pessoal->get_idTipoCargo($idCargo);

            # Pega a escolaridade do cargo
            switch ($idTipoCargo) {

                # Professorea
                case 1:
                case 2:
                    $idEscolaridade = 11;
                    break;

                # Profissional de Nível Superior
                case 3:
                    $idEscolaridade = 8;
                    break;

                # Profissional de Nível Médio
                case 4:
                    $idEscolaridade = 6;
                    break;

                # Profissional de Nível Fundamental
                case 5:
                    $idEscolaridade = 4;
                    break;

                # Profissional de Nível Elementar
                case 6:
                    $idEscolaridade = 2;
                    break;

                default:
                    $idEscolaridade = 0;
                    break;
            }
        }

        # Pega a escolaridade da tabela formação
        $select = "SELECT idEscolaridade
                     FROM tbformacao 
                    WHERE idEscolaridade <> 12 
                      AND idPessoa = {$idPessoa} 
                 ORDER BY idEscolaridade desc LIMIT 1";

        $dados = $pessoal->select($select, false);

        if ($dados) {
            # Pega a maior escolaridade
            $maior = maiorValor([$idEscolaridade, $dados['idEscolaridade']]);

            # Retorna a maior escolaridade registrada
            return $maior;
        } else {
            return $idEscolaridade;
        }
    }

    ###########################################################

    public function exibeBotaoUpload($idFormacao) {
        /**
         * Exibe um botão de upload
         * 
         * @param $idFormacao integer null O id 
         * 
         * @syntax $formacao->exibeBotaoUpload($idFormacao);
         */
        # Verifica se tem id
        if (empty($idFormacao)) {
            return null;
        } else {
            # Exibe o botão
            $link = new Link(null, "?fase=upload&id={$idFormacao}", "Upload o certificado / diploma do curso");
            $link->set_imagem(PASTA_FIGURAS . "upload.png", 20, 20);
            #$link->set_target("_blank");
            $link->show();
        }
    }

    ###########################################################

    public function exibeCertificado($idFormacao) {
        /**
         * Exibe um link para exibir o pdf do certificado
         * 
         * @param $idFormacao integer null O id
         * 
         * @syntax $formacao->exibeCertificado($idFormacao);
         */
        # Verifica se tem id
        if (empty($idFormacao)) {
            return null;
        } else {

            # Monta o arquivo
            $arquivo = PASTA_CERTIFICADO . $idFormacao . ".pdf";

            # Verifica se ele existe
            if (file_exists($arquivo)) {

                # Monta o link
                $link = new Link(null, $arquivo, "Exibe o certificado / diploma do curso");
                $link->set_imagem(PASTA_FIGURAS . 'doc.png', 20, 20);
                $link->set_target("_blank");
                $link->show();
            } else {
                label("Sem<br/>Comprovação", "alert");
            }
        }
    }

    ###########################################################

    function exibeMarcador($id) {

        /**
         * Fornece Detalhes do curso
         */
        # Verifica se tem id
        if (empty($id)) {
            return null;
        } else {
            # Pega os dados
            $dados = $this->get_dados($id);

            # Pega o tema
            $tema = $dados["tema"];

            # Marcador 1
            if (!empty($dados['marcador1'])) {

                // Verifica se o marcador é o do Petec 518
                if ($dados['marcador1'] == 8) {
                    // Verifica se o tema está em branco
                    if (empty($tema)) {
                        p($this->get_marcador($dados['marcador1']), "pNota");
                        label("Falta o Tema", "alert");
                    } else {
                        p($this->get_marcador($dados['marcador1']) . " (" . $tema . ")", "pNota");
                    }
                } else {
                    p($this->get_marcador($dados['marcador1']), "pNota");
                }
            }

            # Marcador 2
            if (!empty($dados['marcador2'])) {

                // Verifica se o marcador é o do Petec 518
                if ($dados['marcador2'] == 8) {
                    // Verifica se o tema está em branco
                    if (empty($tema)) {
                        p($this->get_marcador($dados['marcador2']), "pNota");
                        label("Falta o Tema", "alert");
                    } else {
                        p($this->get_marcador($dados['marcador2']) . " (" . $tema . ")", "pNota");
                    }
                } else {
                    p($this->get_marcador($dados['marcador2']), "pNota");
                }
            }

            # Marcador 3
            if (!empty($dados['marcador3'])) {
                // Verifica se o marcador é o do Petec 518
                if ($dados['marcador3'] == 8) {
                    // Verifica se o tema está em branco
                    if (empty($tema)) {
                        p($this->get_marcador($dados['marcador3']), "pNota");
                        label("Falta o Tema", "alert");
                    } else {
                        p($this->get_marcador($dados['marcador3']) . " (" . $tema . ")", "pNota");
                    }
                } else {
                    p($this->get_marcador($dados['marcador3']), "pNota");
                }
            }

            # Marcador 4
            if (!empty($dados['marcador4'])) {
                // Verifica se o marcador é o do Petec 518
                if ($dados['marcador4'] == 8) {
                    // Verifica se o tema está em branco
                    if (empty($tema)) {
                        p($this->get_marcador($dados['marcador4']), "pNota");
                        label("Falta o Tema", "alert");
                    } else {
                        p($this->get_marcador($dados['marcador4']) . " (" . $tema . ")", "pNota");
                    }
                } else {
                    p($this->get_marcador($dados['marcador4']), "pNota");
                }
            }
        }
    }

    ###########################################################

    function get_arrayMarcadores($pesquisa = null) {
        /**
         * Fornece um array com os marcadores
         */
        $pessoal = new Pessoal();

        if (empty($pesquisa)) {
            $array = $pessoal->select("SELECT * FROM tbformacaomarcador");
        } else {
            $array = $pessoal->select("SELECT * FROM tbformacaomarcador WHERE marcador LIKE '%{$pesquisa}%'");
        }
        return $array;
    }

    ###########################################################

    function get_marcador($id = null) {
        /**
         * Informa o marcador de um idMarcador
         */
        $arrayMarcadores = $this->get_arrayMarcadores();

        foreach ($arrayMarcadores as $item) {
            if ($item[0] == $id) {
                return $item[1];
            }
        }
    }

    ###########################################################

    function exibeHora($idFormacao) {

        /**
         * Exibe a hora com minutos
         */
        # Verifica se tem id
        if (empty($idFormacao)) {
            return null;
        } else {
            # Pega os dados
            $dados = $this->get_dados($idFormacao);

            # Se não tiver a informação de hora
            if (empty($dados["minutos"]) AND empty($dados["horas"])) {
                return "---";
            } else {
                if (empty($dados["minutos"])) {
                    return "{$dados["horas"]} h";
                } else {
                    return "{$dados["horas"]} h e {$dados["minutos"]} m";
                }
            }
        }
    }

    ###########################################################

    function somatorioHoras($idServidor = null, $idMarcador = null) {
        /**
         * Informa o somatorio de horas de um marcador
         * Retorna na forma de array para ser usada na classe de tabelas
         */
        # Inicia as variaveis
        $horasInformadas = 0;
        $minutosInformados = 0;

        # Verifica se tem id
        if (empty($idServidor) OR empty($idMarcador)) {
            return 0;
        } else {
            # Passa o idservidor para idPessoa
            $pessoal = new Pessoal();
            $idPessoa = $pessoal->get_idPessoa($idServidor);

            # soma as horas
            $select = "SELECT SUM(horas)
                         FROM tbformacao
                        WHERE (marcador1 = {$idMarcador} OR marcador2 = {$idMarcador} OR marcador3 = {$idMarcador} OR marcador4 = {$idMarcador})  
                          AND idPessoa = {$idPessoa}";

            $result = $pessoal->select($select, false);

            # Pega a soma de horas
            if (empty($result[0])) {
                $horasInformadas = 0;
            } else {
                $horasInformadas = $result[0];
            }

            # soma os minutos
            $select2 = "SELECT SUM(minutos)
                         FROM tbformacao
                        WHERE (marcador1 = {$idMarcador} OR marcador2 = {$idMarcador} OR marcador3 = {$idMarcador} OR marcador4 = {$idMarcador})  
                          AND idPessoa = {$idPessoa}";

            $result2 = $pessoal->select($select2, false);

            # Verifica se os minutos passaram de 60
            if ($result2[0] >= 60) {
                $horasExcedentes = intval($result2[0] / 60);
                $horasInformadas += $horasExcedentes;
                $minutosInformados = $result2[0] - ($horasExcedentes * 60);
            } else {
                $minutosInformados = $result2[0];
            }

            # Retorno
            return [$horasInformadas, $minutosInformados];
        }
    }

    ###########################################################

    public function exibeObs($id) {

        /**
         * Exibe um botao que exibirá a observação (quando houver)
         */
        # Conecta ao Banco de Dados
        $pessoal = new Pessoal();

        # Monta o select
        $select = "SELECT obs
                     FROM tbformacao
                    WHERE idFormacao = {$id}";

        $row = $pessoal->select($select, false);

        # Pega a obs
        if (empty($row["obs"])) {
            echo "---";
        } else {
            toolTip("Obs", $row["obs"]);
        }
    }

    ###########################################################

    public function exibeSomatorioHorasMinutos($idServidor = null, $idMarcador = null) {

        # Verifica se veio os ids
        if (empty($idServidor)) {
            return null;
        }

        if (empty($idMarcador)) {
            return null;
        }

        $somatorio = $this->somatorioHoras($idServidor, $idMarcador);

        # Formata para exibição
        if (empty($somatorio[1])) {
            $retorno = "{$somatorio[0]} h";
        } else {
            $retorno = "{$somatorio[0]} h e {$somatorio[1]} m";
        }

        # Verifica o Tema caso seja Paetec 518
        if ($idMarcador == 8) {
            // Verifica se os certificados Tem Tema cadastrado
            if ($this->temPetec518STemaEmBranco($idServidor)) {
                $retorno .= "<br><span class='label alert'>Falta o Tema</span>";
            }

            // Verifica se só tem um tema
            if ($this->temPetec518So1Tema($idServidor)) {
                $retorno .= "<br><span class='label warning'>Só Tem Um Tema</span>";
            }
        }

        return $retorno;
    }

    ###########################################################

    function temPetec518STemaEmBranco($idServidor = null) {
        /**
         * Informa se o servidor tem algum certificado Petec 518 sem tema cadastrado
         */
        # Monta o Select
        $select = "SELECT tema
                     FROM tbformacao LEFT JOIN tbservidor USING (idPessoa)
                    WHERE idServidor = {$idServidor}
                      AND (tbformacao.marcador1 = 8 OR
                           tbformacao.marcador2 = 8 OR
                           tbformacao.marcador3 = 8 OR
                           tbformacao.marcador4 = 8)
                      AND tema IS NULL";

        $pessoal = new Pessoal();
        if (count($pessoal->select($select)) > 0) {
            return true;
        } else {
            return false;
        }
    }

    ###########################################################

    function temPetec518So1Tema($idServidor = null) {
        /**
         * Informa se o servidor tem apenas 1 tema
         */
        # Monta o Select
        $select = "SELECT DISTINCT tema
                     FROM tbformacao LEFT JOIN tbservidor USING (idPessoa)
                    WHERE idServidor = {$idServidor}
                      AND (tbformacao.marcador1 = 8 OR
                           tbformacao.marcador2 = 8 OR
                           tbformacao.marcador3 = 8 OR
                           tbformacao.marcador4 = 8)
                      AND tema IS NOT NULL";

        $pessoal = new Pessoal();
        $temas = $pessoal->select($select);
        $numTemas = $pessoal->count($select);
        
        # Verifica se Tem só um tema e descarta quando for IA e LGPD        
        if (in_array('IA E LGPD', array_column($temas, 'tema'))) {  
            return false;
        } else {
            if ($numTemas == 1) {
                return true;
            } else {
                return false;
            }
        }
    }

    ###########################################################

    function get_numCertificados($nome) {

        /**
         * Fornece o número de certificados do curso informado
         */
        # Pega os dados
        $select = "SELECT COUNT(*)
                     FROM tbformacao
                    WHERE habilitacao = '{$nome}'";

        $pessoal = new Pessoal();
        return $pessoal->select($select, false)[0];
    }

    ###########################################################
}
