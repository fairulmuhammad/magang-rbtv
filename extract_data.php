<?php
// Script to extract info for thesis
$result = [];

// 2. MODELS
$result['models'] = [];
foreach (glob("app/Models/*.php") as $file) {
    $content = file_get_contents($file);
    $name = basename($file, '.php');
    
    // table name
    preg_match('/\$table\s*=\s*[\'"]([^\'"]+)[\'"]/', $content, $tableMatch);
    $table = $tableMatch[1] ?? 'default (lowercase plural)';
    
    // relationships
    $rels = [];
    preg_match_all('/function\s+([a-zA-Z0-9_]+)\(\).*?(hasMany|belongsTo|belongsToMany|hasOne)/s', $content, $relMatches, PREG_SET_ORDER);
    foreach ($relMatches as $m) {
        $rels[] = $m[1] . " (" . $m[2] . ")";
    }
    // Also try without return type matching if formatted differently
    preg_match_all('/public\s+function\s+([a-zA-Z0-9_]+)\(\)\s*(:\s*[a-zA-Z\\\]+)?\s*\{[^\}]*(hasMany|belongsTo|belongsToMany|hasOne)/s', $content, $relMatches2, PREG_SET_ORDER);
    foreach ($relMatches2 as $m) {
        $relStr = $m[1] . " (" . $m[3] . ")";
        if (!in_array($relStr, $rels)) $rels[] = $relStr;
    }
    
    $result['models'][] = [
        'name' => $name,
        'table' => $table,
        'relationships' => $rels
    ];
}

// 3. MIGRATIONS
$result['migrations'] = [];
$migrations = glob("database/migrations/*.php");
sort($migrations);
foreach ($migrations as $file) {
    $content = file_get_contents($file);
    $name = basename($file, '.php');
    
    preg_match('/Schema::(?:create|table)\([\'"]([^\'"]+)[\'"]/', $content, $tableMatch);
    $table = $tableMatch[1] ?? 'unknown';
    
    $cols = [];
    preg_match_all('/\$table->([a-zA-Z0-9_]+)\([\'"]([^\'"]+)[\'"]\)/', $content, $colMatches, PREG_SET_ORDER);
    foreach ($colMatches as $m) {
        $cols[] = $m[2] . " (" . $m[1] . ")";
    }
    
    $fks = [];
    preg_match_all('/\$table->foreign(?:Id)?\([\'"]([^\'"]+)[\'"]\)/', $content, $fkMatches, PREG_SET_ORDER);
    foreach ($fkMatches as $m) {
        $fks[] = $m[1];
    }
    
    $result['migrations'][] = [
        'file' => $name,
        'table' => $table,
        'columns' => $cols,
        'foreign_keys' => $fks
    ];
}

// 4. ROUTES
$result['routes'] = [];
$routes_web = file_exists('routes/web.php') ? file_get_contents('routes/web.php') : '';
$routes_api = file_exists('routes/api.php') ? file_get_contents('routes/api.php') : '';
$result['routes']['web.php'] = "Lines: " . count(explode("\n", $routes_web));
$result['routes']['api.php'] = "Lines: " . count(explode("\n", $routes_api));

// 5. CONTROLLERS
$result['controllers'] = [];
foreach (glob("app/Http/Controllers/*.php") as $file) {
    $content = file_get_contents($file);
    $name = basename($file, '.php');
    
    $methods = [];
    preg_match_all('/public\s+function\s+([a-zA-Z0-9_]+)\(/', $content, $methodMatches);
    if (!empty($methodMatches[1])) {
        $methods = $methodMatches[1];
    }
    
    $result['controllers'][] = [
        'name' => $name,
        'methods' => $methods
    ];
}

// 6. MIDDLEWARE
$result['middleware'] = [];
if (is_dir("app/Http/Middleware")) {
    foreach (glob("app/Http/Middleware/*.php") as $file) {
        $result['middleware'][] = basename($file, '.php');
    }
}

echo json_encode($result, JSON_PRETTY_PRINT);
?>
