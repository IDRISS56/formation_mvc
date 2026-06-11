<?php
require "models/salaire.php";

class salaire
{

	public function enregistrement(){

		$salaire = new salairemodel();

		// bouton ajouter
		if(isset($_POST['btn_ajouter'])){
			//$salaire->id = $_POST['sai_id'];
			$salaire->mois = $_POST['sai_mois'];
			$salaire->montant = $_POST['sai_montant'];

			$res = $salaire->AjouterSalaire();
			if($res==true){
				echo "succes";
			}else{
				echo "echec";
			}
		}
   

    include "views/salaire/enregistrement-salaire.php";
	}



	public function liste(){

		$salaire = new salairemodel();

	
   

    include "views/salaire/liste-salaire.php";
	}
}

 ?>