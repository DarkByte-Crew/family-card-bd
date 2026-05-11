<?php
// Generates a default avatar SVG and saves it as PNG-like output
header('Content-Type: image/svg+xml');
header('Cache-Control: max-age=86400');
echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 120" width="120" height="120">
  <defs>
    <linearGradient id="g" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" style="stop-color:#6366f1"/>
      <stop offset="100%" style="stop-color:#8b5cf6"/>
    </linearGradient>
  </defs>
  <circle cx="60" cy="60" r="60" fill="url(#g)"/>
  <circle cx="60" cy="46" r="20" fill="rgba(255,255,255,0.9)"/>
  <ellipse cx="60" cy="100" rx="34" ry="26" fill="rgba(255,255,255,0.9)"/>
</svg>
