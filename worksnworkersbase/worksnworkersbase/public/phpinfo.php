<?php
// Check if GD extension is loaded
if (extension_loaded('gd')) {
    echo "<h2>✅ GD Extension is ENABLED</h2>";
    echo "<p>GD Version: " . gd_info()['GD Version'] . "</p>";
    
    // Show supported image formats
    $formats = [];
    if (imagetypes() & IMG_JPG) $formats[] = 'JPEG';
    if (imagetypes() & IMG_PNG) $formats[] = 'PNG';
    if (imagetypes() & IMG_GIF) $formats[] = 'GIF';
    if (imagetypes() & IMG_WEBP) $formats[] = 'WEBP';
    
    echo "<p>Supported formats: " . implode(', ', $formats) . "</p>";
} else {
    echo "<h2>❌ GD Extension is NOT ENABLED</h2>";
    echo "<p>Please enable GD extension in php.ini</p>";
}

// Show full PHP info (optional)
echo "<hr>";
echo "<h3>Full PHP Configuration:</h3>";
phpinfo();
?>