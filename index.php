<?php
	include_once 'Quarto_CicloSI.class.php';
	
	$SI = new Quarto_CicloSI;
	
	#region Atribuindo valores
	$SI->set_materia('Tópicos Especiais em Sistemas para Internet I');
	$SI->set_professor('Maurício');
	$SI->set_fatec('Rubens Lara - Baixada Santista');
	$SI->set_qtd_alunos(35);
	$SI->set_periodo('Matutino');
	#endregion
	
	#region Exibições
	echo nl2br("<b>Dados 4º Ciclo SI</b><br>");
	echo nl2br("Matéria Cursada: ".$SI->get_materia()."\n");
	echo nl2br("Professor: ".$SI->get_professor()."\n");
	echo nl2br("Fatec: ".$SI->get_fatec()."\n");
	echo nl2br("Quantidade de Alunos: ".$SI->get_qtd_alunos()."\n");
	echo nl2br("Período: ".$SI->get_periodo()."\n");
	#endregion
?>