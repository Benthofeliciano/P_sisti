<!DOCTYPE html>
<html>
<head>
    <title>Test Simple</title>
</head>
<body>
    <h1>Test Réussi !</h1>
    <p>Si vous voyez ce message, Laravel fonctionne.</p>

    <h2>Test d'inclusion manuelle :</h2>
    <?php
    $topbarPath = resource_path('views/partials/topbar.blade.php');
    if (file_exists($topbarPath)) {
        echo "<p style='color: green;'>✅ topbar.blade.php existe à: " . $topbarPath . "</p>";
        echo "<p>Taille: " . filesize($topbarPath) . " octets</p>";
    } else {
        echo "<p style='color: red;'>❌ topbar.blade.php n'existe PAS à: " . $topbarPath . "</p>";
    }
    ?>
</body>
</html>
