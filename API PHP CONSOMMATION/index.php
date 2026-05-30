<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>API Consommation</title>
</head>
<body>
	<form method="POST" action="traitement.php">
		<table>
			<td>
				Nom: <input type="text" name="txtno" placeholder="Saisir le nom">
			</td>
			<td>
				Post-nom: <input type="text" name="txtpo" placeholder="Saisir le nom">
			</td>
			<td>
				Prénom : <input type="text" name="txtpr" placeholder="Saisir le nom">
			</td>
			<td>
				Genre: 
				<select name="txtSe">
					<option>Masculin</option>
					<option>Féminin</option>
				</select>
			</td>
			<td>
				<input type="submit" name="btnEnreg" value="Enregistrer">
			</td>
		</table>
		
	</form>

</body>
</html>