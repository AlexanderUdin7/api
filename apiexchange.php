<?php

$json = file_get_contents('https://api.bnm.gov.my/public/exchange-rate', false, stream_context_create([
    "http" => [
        "method" => "GET",
        "header" => "Accept: application/vnd.BNM.API.v1+json"
    ]
]));

$data = json_decode($json, true);

$currencies = ['THB', 'VND', 'EGP'];

$rates = [];

if (isset($data['data'])) {
    foreach ($data['data'] as $item) {
        if (in_array($item['currency_code'], $currencies)) {
            $rates[$item['currency_code']] = $item['rate'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<title>Exchange Rate Dashboard</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f9f9f9;
        margin: 30px;
        text-align: center;
    }

</style>
</head>
<body>

    <h1 style="text-align:center;">Exchange Rate Dashboard</h1>

    <div>
        <?php foreach ($currencies as $code): ?>
            <?php if (isset($rates[$code])): ?>
            <div>
            <h2><?= htmlspecialchars($code) ?> Rates</h2>
            <div><span>Date:</span> <?=htmlspecialchars($rates[$code]['date']) ?></div>
            <div><span>Buying Rate:</span> <span><?=htmlspecialchars($rates[$code]['buying_rate']) ?></span></div>
            <div><span>Selling Rate:</span> <span><?=htmlspecialchars($rates[$code]['selling_rate']) ?></span></div>
            <div><span>Middle Rate:</span> <span><?=htmlspecialchars($rates[$code]['middle_rate']) ?></span></div>
            </div>
        <?php else: ?>
            <div>
                <h2><?= htmlspecialchars($code) ?> Rates</h2>
                <p>Data not available</p>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</div>
</body>
</html>
