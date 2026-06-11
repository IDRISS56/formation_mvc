<?php 
class salairemodel
{
	public $id;
	public $mois;
	public $montant;

	public $con;


	public function __construct(){
		$this->con = new PDO("mysql:host=localhost;dbname=dg","root","");
	}


	public function AjouterSalaire(){
		$req = $this->con->prepare("INSERT INTO salaire VALUES(null,:mois,:montant)");
		$req->bindParam(":mois",$this->mois);
		$req->bindParam(":montant",$this->montant);
		$sol = $req->execute();
		return $sol;
	}

}

 ?>