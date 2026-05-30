<?php 
	if ($_SERVER["REQUEST_METHOD"]==="POST") {
		// code...
		$no=htmlspecialchars($_POST['txtno']);
		$post=htmlspecialchars($_POST['txtpo']);
		$pr=htmlspecialchars($_POST['txtpr']);
		$se=htmlspecialchars($_POST['txtSe']);

		$donnesApi=[
			"nom"=>$no,
			"postn"=>$post,
			"pren"=>$pr,
			"sex"=>$se
		];
		$donneesJson=json_encode($donnesApi);
		$urlApi="https://localhost:7206/api/Client";
		$options=[
			'http' =>[
				'method' =>'POST',
				'header' =>'Content-Type:application/json\r\n'.
				'Content-Length: '.strlen($donneesJson). "\r\n",
				'content' =>$donneesJson,
				'ignore_errors'=>true
			]
		];
		$contexte=stream_context_create($options);
		$rep=file_get_contents($urlApi,false,$contexte);
		$codeHttp=0;
		if(isset($http_rep_header)){
			preg_match('{HTTP\/\S*\s(\d+)}', $http_rep_header,$matches);
			$codeHttp=intval($matches[1]);
		}

		if ($codeHttp>=200 && $codeHttp<300) {
			// code...
			die("Le client $no a été enregistré");
		}
		else{
			die("Echec enregistrement");
			
		}
	}
	else{
		echo("Accès interdit");
	}

 ?>