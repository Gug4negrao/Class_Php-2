<?php
class Quarto_CicloSI{
	private $materia;
	private $professor;
	private $fatec;
	private $qtd_alunos;
	private $periodo;
	
	#region Sets
	public function set_materia($materia){
		$this->materia = $materia;
	}
	
	public function set_professor($professor){
		$this->professor = $professor;
	}
	
	public function set_fatec($fatec){
		$this->fatec = $fatec;
	}
	
	public function set_qtd_alunos($qtd_alunos){
		$this->qtd_alunos = $qtd_alunos;
	}
	
	public function set_periodo($periodo){
		$this->periodo = $periodo;
	}
	#endregion
	
	#region Gets
	public function get_materia(){
		return $this->materia;
	}
	
	public function get_professor(){
		return $this->professor;
	}
	
	public function get_fatec(){
		return $this->fatec;
	}
	
	public function get_qtd_alunos(){
		return $this->qtd_alunos;
	}
	
	public function get_periodo(){
		return $this->periodo;
	}
	#endregion
}
?>