<?php

/**
 * Sistema GRH
 * 
 * Relatório
 *   
 * By Alat
 */
# Servidor logado 
$idUsuario = null;

# Configuração
include ("../grhSistema/_config.php");

# Permissão de Acesso
$acesso = Verifica::acesso($idUsuario, [1, 2, 12]);

if ($acesso) {
    # Conecta ao Banco de Dados
    $servidor = new Pessoal();

    # Começa uma nova página
    $page = new Page();
    $page->iniciaPagina();

    # Pega os parâmetros dos relatórios
    $parametroAno = post('parametroAno', date("Y"));

    ######

    $select = "SELECT DISTINCT tbservidor.idFuncional, 
                      tbpessoa.nome,
                      processo,
                      dtPublicacao
                 FROM tbaverbacao LEFT JOIN tbservidor USING (idServidor)
                                  JOIN tbpessoa USING (idpessoa)
                WHERE tbservidor.situacao = 1
                  AND idPerfil = 1
                  AND year(dtPublicacao) = {$parametroAno}
             ORDER BY nome";

    $result = $servidor->select($select);

    $relatorio = new Relatorio();

    $relatorio->set_titulo('Relatório de Servidores Com Processo de Averbação');
    $relatorio->set_subtitulo($parametroAno);
    $relatorio->set_label(['IdFuncional', 'Nome', 'Processo', "Publicação"]);
    $relatorio->set_align(["center", "left"]);
    $relatorio->set_funcao([null, null, null, "date_to_php"]);
//    $relatorio->set_classe([null, null, null, null, null, null, "Aposentadoria", "Aposentadoria", "Aposentadoria", "Averbacao", "Averbacao", null, "Aposentadoria", "Aposentadoria", "Aposentadoria", "Aposentadoria", "Aposentadoria"]);
//    $relatorio->set_metodo([null, null, null, null, null, null, "get_dtIngressoParaTempoPublico", "get_tempoTotalAntes31_12_21", "get_tempoTotal", "get_tempoAverbadoPublico", "get_tempoAverbadoPrivado", null, "get_data10anosPublicos", "get_data20anosPublicos", "get_data25anosPublicos", "get_data30anosPublicos", "get_data35anosPublicos"]);
    $relatorio->set_conteudo($result);

//    # Cria um array com os anos possíveis
    $anoInicial = 1999;
    $anoAtual = date('Y');
    $anoExercicio = arrayPreenche($anoInicial, $anoAtual, "d");

    $relatorio->set_formCampos(array(
        array('nome' => 'parametroAno',
            'label' => 'Ano:',
            'tipo' => 'combo',
            'array' => $anoExercicio,
            'size' => 10,
            'padrao' => $parametroAno,
            'title' => 'Ano',
            'onChange' => 'formPadrao.submit();',
            'col' => 2,
            'linha' => 1)
    ));
    $relatorio->show();

    $page->terminaPagina();
}