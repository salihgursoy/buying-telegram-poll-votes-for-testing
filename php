<?php

$pollUrl = "https://example.com/poll/vote"; // poll vote endpoint
$optionId = 3; // option ID to vote for
$totalVotes = 15; // number of votes to send

for ($i = 0; $i < $totalVotes; $i++) {

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, $pollUrl);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
        "option_id" => $optionId
    ]));

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0");

    $response = curl_exec($ch);
    curl_close($ch);

    echo "Vote sent: " . ($i + 1) . PHP_EOL;

    sleep(1); // delay between requests
}

?>
