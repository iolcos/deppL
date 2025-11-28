<?php

$apiKey = '';
$sourceFile = $argv[1];
$destFile = $argv[2];
$sourceLang = $argv[3];
$targetLang = $argv[4];

$array = include ($sourceFile);

$dest = fopen($destFile, "w") or die("Unable to open file!");
$data = "<?php \n return [";
fwrite($dest, $data);

foreach($array as $k => $a)
{
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://api-free.deepl.com/v2/translate');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(array(
        'text' => $a,
        'target_lang' => $targetLang,
        "source_lang" => $sourceLang
    )));
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Authorization: DeepL-Auth-Key ' . $apiKey
    ));

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        echo 'Erreur cURL : ' . curl_error($ch);
    } else {
        echo 'Réponse : ' . $response;
        $r = json_decode($response, true);
        $data = "'".str_replace("'", "\\'", $k)."' => '".str_replace("'", "\\'", $r["translations"][0]["text"])."',\n";
        fwrite($dest, $data);
    }
    curl_close($ch);
}
$data = "];";
fwrite($dest, $data);
fclose($dest);