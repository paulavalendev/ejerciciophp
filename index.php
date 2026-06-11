<?php
#lizar una nueva sesión de Curl ch= curl handle
const API_URL = "https://whenisthenextmcufilm.com/api";
$ch = curl_init(API_URL );
//Idicar que queremos recibir resultado eticion y no mostrarlo
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
//Ejecutamos peticion y guardamos resultado
$result = curl_exec($ch);
//alternativa es usar file_get_contents
//$result = file_get_contents(API_RUL);

//ESO SI SOLO SE QUIERE get 

$data = json_decode($result, true);
curl_close($ch);
//var_dump($data);
?>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Next Marvel film"/>
  <title>Next MCU Film</title>
  <!-- Centered viewport -->
<link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.classless.min.css"
>
</head>
<main>

  <pre style="font-size: 9px; overflow: scroll; height: 250px">
    <?php var_dump($data); ?></pre>
  <section>
   
<img
  src="<?= htmlspecialchars($data['poster_url'], ENT_QUOTES) ?>"
  width="200"
  alt="<?= htmlspecialchars('Poster de ' . $data['title'], ENT_QUOTES) ?>"
  style="border-radius:16px"
/>

  </section>
<hgroup>
  <h2><?=  $data['title']; ?> se estrena en <?=  $data['days_until']; ?> días</h2>
  <p>Fecha de estreno: <?= htmlspecialchars($data['release_date'], ENT_QUOTES) ?></p>
  <p>La siguiente es: <?= htmlspecialchars($data['following_production']['title'], ENT_QUOTES) ?></p>
</hgroup>
</main>
  <style>
    :root{
      color-scheme: light-dark;
    }
    body{
      display: grid;
      place-content: center;
    }

    section{
      display: flex;
      justify-content: center;
      text-align: center;

    }

    hgroup{
      display: flex;
      flex-direction: column;
      justify-content: center;
      text-align: center;
    }
    img{
      margin:0 auto;
    }
  </style>