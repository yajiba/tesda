<?php
/**
 * PWA Icon Generator
 * This script generates properly sized PWA icons from dopi-logo.png
 * Run this once: php generate-icons.php
 * Or access via browser: http://your-domain.com/generate-icons.php
 */

$sourceImage = __DIR__ . '/assets/media/dopi-logo.png';
$outputDir = __DIR__ . '/assets/media/icons/';

// Create icons directory if it doesn't exist
if (!file_exists($outputDir)) {
    mkdir($outputDir, 0755, true);
}

// Check if source image exists
if (!file_exists($sourceImage)) {
    die("Source image not found: $sourceImage\n");
}

// Required icon sizes for PWA
$sizes = [
    192 => 'icon-192x192.png',
    512 => 'icon-512x512.png',
];

// Load the source image
$source = imagecreatefrompng($sourceImage);
if (!$source) {
    die("Failed to load source image. Make sure it's a valid PNG file.\n");
}

$sourceWidth = imagesx($source);
$sourceHeight = imagesy($source);

echo "Source image size: {$sourceWidth}x{$sourceHeight}\n";
echo "Generating PWA icons...\n\n";

foreach ($sizes as $size => $filename) {
    // Create a new image with the required size
    $icon = imagecreatetruecolor($size, $size);
    
    // Enable alpha blending and save alpha channel
    imagealphablending($icon, false);
    imagesavealpha($icon, true);
    
    // Fill with transparent background
    $transparent = imagecolorallocatealpha($icon, 0, 0, 0, 127);
    imagefill($icon, 0, 0, $transparent);
    
    // Calculate scaling to fit the image while maintaining aspect ratio
    $scale = min($size / $sourceWidth, $size / $sourceHeight);
    $newWidth = (int)($sourceWidth * $scale);
    $newHeight = (int)($sourceHeight * $scale);
    
    // Center the image
    $x = (int)(($size - $newWidth) / 2);
    $y = (int)(($size - $newHeight) / 2);
    
    // Resize and copy the source image
    imagecopyresampled(
        $icon,
        $source,
        $x, $y, 0, 0,
        $newWidth, $newHeight,
        $sourceWidth, $sourceHeight
    );
    
    // Save the icon
    $outputPath = $outputDir . $filename;
    if (imagepng($icon, $outputPath, 9)) {
        echo "✓ Created: $filename ({$size}x{$size})\n";
    } else {
        echo "✗ Failed to create: $filename\n";
    }
    
    imagedestroy($icon);
}

imagedestroy($source);

echo "\nIcons generated successfully!\n";
echo "Output directory: $outputDir\n";
echo "\nNext steps:\n";
echo "1. Update manifest.json to use the new icons\n";
echo "2. Clear browser cache and reload\n";

