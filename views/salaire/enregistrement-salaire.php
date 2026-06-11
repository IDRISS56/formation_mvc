<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Saisie des salaires</title>
</head>
<body>
<center>
	<h1>Saisie des salaires</h1>
	<form action="" method="POST">
		<table>
			<tr>
			<td>ID</td>
			<td><input type="text" name="sai_id"></td>
		</tr>
		<tr>
			<td>Mois</td>
			<td><input type="text" name="sai_mois"></td>
		</tr>
		<tr>
			<td>Montant</td>
			<td><input type="number" min="0" name="sai_montant"></td>
		</tr>
		</table>
		<button name="btn_ajouter">Ajouter</button>
	</form>
</center>
</body>
</html>