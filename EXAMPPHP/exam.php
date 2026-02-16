<?php

$json_data = file_get_contents('dataset.json');
$data = json_decode($json_data, true);


$filtered_people = [];
foreach ($data as $person) {
    $city = $person['address']['city'];
    if ($city === 'Legazpi City' || $city === 'Naga City') {
        $filtered_people[] = $person;
    }
}


echo "=== PEOPLE LIVING IN LEGASPI CITY OR NAGA CITY ===\n\n";
echo "Total found: " . count($filtered_people) . "\n\n";

foreach ($filtered_people as $person) {
    echo "Name: " . $person['first_name'] . " " . $person['middle_name'] . " " . $person['last_name'] . "\n";
    echo "Company: " . $person['company'] . "\n";
    echo "Address: " . $person['address']['street'] . ", " . $person['address']['city'] . ", " . $person['address']['country'] . "\n";
    


    echo "\n" . str_repeat("-", 50) . "\n\n";
}
?>