<?php
// !!! TODO 1: обробка GET запиту

$items = [];

if (isset($_GET['search']) && !empty($_GET['search'])) {

    $search = $_GET['search'];

    $apiKey = "226155659841b310f196d5bb85444b3825f38089"; // мій ключ з serper.dev

    $data = json_encode([
        "q" => $search,
        "hl" => "uk"
    ]);

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, "https://google.serper.dev/search");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);

    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "X-API-KEY: $apiKey",
        "Content-Type: application/json"
    ]);

    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

    $response = curl_exec($ch);

    curl_close($ch);

    $result = json_decode($response, true);

    if (isset($result['organic'])) {
        $items = $result['organic'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Практична №2, студента Когута М., 528гр</title>
</head>

<body>

<h1>Практична №2, студента Когута М., 528гр.<h1>
<h2>My Browser</h2>

<form method="GET" action="/index.php">
<label for="search">Search:</label>
<input type="text" id="search" name="search" value=""><br><br>
<input type="submit" value="Submit">
</form>

<?php
// !!! TODO 2: код відображення відповіді

if (!empty($items)) {

    foreach ($items as $item) {

        echo "<p>";
        echo "<a href='".$item['link']."' target='_blank'>".$item['title']."</a><br>";
        echo $item['snippet'];
        echo "</p>";

    }
}
?>

</body>
</html>