<?php
// ------------------------------
// GET USER INPUT
// ------------------------------
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$bbox = "";

// ------------------------------
// IF USER ENTERED A LOCATION
// ------------------------------
if (!empty($search)) {
    // Use Nominatim to convert location to bounding box
    $nominatim_url = "https://nominatim.openstreetmap.org/search?format=json&q=" . urlencode($search);

    // add user agent for Nominatim compliance
    $opts = [
        "http" => [
            "header" => "User-Agent: VetFinder/1.0 (your-email@example.com)\r\n"
        ]
    ];
    $context = stream_context_create($opts);

    $geo_response = @file_get_contents($nominatim_url, false, $context);
    $geo_data = json_decode($geo_response, true);

    if (!empty($geo_data[0]['boundingbox'])) {
        // boundingbox returns [south, north, west, east]
        $south = $geo_data[0]['boundingbox'][0];
        $north = $geo_data[0]['boundingbox'][1];
        $west  = $geo_data[0]['boundingbox'][2];
        $east  = $geo_data[0]['boundingbox'][3];
        $bbox = "$south,$west,$north,$east";
    }
}

// Default to Bacolod bounding box if no search or failed
if (empty($bbox)) {
    $bbox = "9.9,122.8,10.9,123.1"; // Bacolod area
}

// ------------------------------
// OVERPASS API QUERY
// ------------------------------
$overpass_url = "https://overpass-api.de/api/interpreter?data=[out:json];node[\"amenity\"=\"veterinary\"]($bbox);out;";

// add user agent also
$opts2 = [
    "http" => [
        "header" => "User-Agent: VetFinder/1.0 (your-email@example.com)\r\n"
    ]
];
$context2 = stream_context_create($opts2);

$response = @file_get_contents($overpass_url, false, $context2);
$data = json_decode($response, true);
$clinics = isset($data['elements']) ? $data['elements'] : [];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Vet Clinic Finder (Philippines)</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7f6; margin: 0; padding: 20px; }
        h1 { color: #333; text-align:center;}
        form { margin-bottom: 20px; text-align:center;}
        input[type="text"] { padding: 8px; width: 250px; }
        input[type="submit"] { padding: 8px 15px; background: #0077cc; color: #fff; border: none; cursor: pointer; border-radius: 5px; }
        input[type="submit"]:hover { background: #005fa3; }
        ul { list-style-type: none; padding-left: 0; max-width:600px; margin:0 auto;}
        li { background: #fff; margin-bottom: 10px; padding: 10px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        a { color: #0077cc; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .note { color: #555; font-size: 0.9em; text-align:center; margin-bottom:20px;}
    </style>
</head>
<body>
    <h1>🐾 Veterinary Clinics (Philippines)</h1>
    <!-- self action keeps user on this same file -->
    <form method="get" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
        <input type="text" name="search" placeholder="Enter city or postal code" value="<?php echo htmlspecialchars($search); ?>">
        <input type="submit" value="Search">
    </form>

    <p class="note">
        Showing vet clinics for: 
        <?php echo !empty($search) ? htmlspecialchars($search) : 'Default (Bacolod)'; ?><br>
        (Bounding box: <?php echo htmlspecialchars($bbox); ?>)
    </p>

    <?php if (!empty($clinics)): ?>
        <ul>
            <?php foreach ($clinics as $clinic): 
                $name = isset($clinic['tags']['name']) ? $clinic['tags']['name'] : 'Unnamed Clinic';
                $lat = $clinic['lat'];
                $lon = $clinic['lon'];
                $address = '';
                if (isset($clinic['tags']['addr:street'])) {
                    $address .= $clinic['tags']['addr:street'] . ', ';
                }
                if (isset($clinic['tags']['addr:city'])) {
                    $address .= $clinic['tags']['addr:city'];
                }
            ?>
                <li>
                    <strong><?php echo htmlspecialchars($name); ?></strong><br>
                    <?php echo htmlspecialchars($address); ?><br>
                    <a href="https://www.openstreetmap.org/?mlat=<?php echo $lat; ?>&mlon=<?php echo $lon; ?>&zoom=18" target="_blank">View on Map</a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p style="text-align:center;">No veterinary clinics found in this area. Try a nearby city or larger area.</p>
    <?php endif; ?>

</body>
</html>
