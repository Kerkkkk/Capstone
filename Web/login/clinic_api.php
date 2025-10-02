<?php
header('Content-Type: application/json');

// get search term
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$bbox = "";

// convert to lat/lon via Nominatim
if (!empty($search)) {
    $nominatim_url = "https://nominatim.openstreetmap.org/search?format=json&q=" . urlencode($search);
    $opts = [
        "http" => [
            "header" => "User-Agent: VetFinder/1.0 (your-email@example.com)\r\n"
        ]
    ];
    $context = stream_context_create($opts);

    $geo_response = @file_get_contents($nominatim_url, false, $context);
    $geo_data = json_decode($geo_response, true);

    if (!empty($geo_data)) {
        $lat = (float)$geo_data[0]['lat'];
        $lon = (float)$geo_data[0]['lon'];
        $delta = 0.2;
        $south = $lat - $delta;
        $north = $lat + $delta;
        $west  = $lon - $delta;
        $east  = $lon + $delta;
        $bbox = "$south,$west,$north,$east";
    }
}

// default Bacolod
if (empty($bbox)) {
    $bbox = "9.9,122.8,10.9,123.1";
}

// overpass query
$overpass_url = "https://overpass-api.de/api/interpreter?data=[out:json];(
  node[\"amenity\"=\"veterinary\"]($bbox);
  way[\"amenity\"=\"veterinary\"]($bbox);
  relation[\"amenity\"=\"veterinary\"]($bbox);
);out center;";

$opts2 = [
    "http" => [
        "header" => "User-Agent: VetFinder/1.0 (your-email@example.com)\r\n"
    ]
];
$context2 = stream_context_create($opts2);

$response = @file_get_contents($overpass_url, false, $context2);
$data = json_decode($response, true);

echo json_encode($data['elements']);
