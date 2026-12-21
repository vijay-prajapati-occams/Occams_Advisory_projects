<?php
/**
 * generate-sitemap-here.php
 * Drop this file INSIDE the folder that contains your pages
 * (e.g., /public_html/digital-marketing-agency/) and open it in the browser.
 * It will scan this folder recursively and write sitemap-digital-marketing.xml
 * right here with proper <lastmod>, priorities and changefreq.
 */

// --- Config ---
$includeExtensions   = ['php','html','htm']; // add more if needed
$removeExtensionsInUrl = false;              // true if your site hides .php/.html
$extensionsToStrip   = ['php','html','htm'];
$changefreq          = 'weekly';

// --- Resolve physical root (this folder) ---
$rootDir = __DIR__;

// --- Build base URL from current request ---
$scheme = 'https';
if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO'])) {
  $scheme = $_SERVER['HTTP_X_FORWARDED_PROTO'];
} elseif (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
  $scheme = 'https';
} else {
  $scheme = 'http';
}
$host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
$dirUrl = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/'), '/\\') . '/';

$baseUrl = $scheme . '://' . $host . $dirUrl;

// --- Scan files ---
$rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($rootDir, FilesystemIterator::SKIP_DOTS));
$entries = [];
foreach ($rii as $fileInfo) {
  if (!$fileInfo->isFile()) continue;
  $ext = strtolower(pathinfo($fileInfo->getFilename(), PATHINFO_EXTENSION));
  if (!in_array($ext, $includeExtensions, true)) continue;
  $name = $fileInfo->getFilename();
  if ($name[0] === '.' || preg_match('~\.(bak|tmp|swp)$~i', $name)) continue;

  $fullPath = $fileInfo->getPathname();
  // relative path from the folder where this script lives
  $relPath  = ltrim(str_replace($rootDir, '', $fullPath), DIRECTORY_SEPARATOR);
  $relWeb   = str_replace(DIRECTORY_SEPARATOR, '/', $relPath);

  // Map index.* to directory URL
  if (preg_match('~(?:^|/)(index)\.(php|html|htm)$~i', $relWeb)) {
    $dir = preg_replace('~/index\.(php|html|htm)$~i', '/', $relWeb);
    $loc = $baseUrl . ltrim($dir, '/');
  } else {
    if ($removeExtensionsInUrl) {
      $loc = preg_replace('~\.(' . implode('|',$extensionsToStrip) . ')$~i', '', $relWeb);
      $loc = $baseUrl . ltrim($loc, '/');
    } else {
      $loc = $baseUrl . ltrim($relWeb, '/');
    }
  }

  // Normalize accidental slashes
  $loc = preg_replace('~(?<!:)//+~', '/', $loc);
  $loc = preg_replace('~^https:/~', 'https://', $loc);
  $loc = preg_replace('~^http:/~', 'http://', $loc);

  $lastmod = date('c', filemtime($fullPath));
  $pathForDepth = trim($relWeb, '/');
  $depth = ($pathForDepth === '') ? 0 : substr_count($pathForDepth, '/');

  $entries[$loc] = [
    'loc' => $loc,
    'lastmod' => $lastmod,
    'depth' => $depth,
  ];
}

// --- Build XML ---
ksort($entries);
$out  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
$out .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($entries as $e) {
  $priority = '0.5';
  if ($e['depth'] === 0)      $priority = '1.0';
  elseif ($e['depth'] === 1)  $priority = '0.8';
  elseif ($e['depth'] === 2)  $priority = '0.6';

  $out .= "  <url>\n";
  $out .= "    <loc>" . htmlspecialchars($e['loc'], ENT_QUOTES | ENT_XML1) . "</loc>\n";
  if (!empty($e['lastmod'])) {
    $out .= "    <lastmod>{$e['lastmod']}</lastmod>\n";
  }
  $out .= "    <changefreq>{$changefreq}</changefreq>\n";
  $out .= "    <priority>{$priority}</priority>\n";
  $out .= "  </url>\n";
}
$out .= "</urlset>\n";

$outFile = $rootDir . DIRECTORY_SEPARATOR . 'sitemap-digital-marketing.xml';
file_put_contents($outFile, $out);

header('Content-Type: text/plain; charset=utf-8');
echo "Wrote " . count($entries) . " URLs to " . $outFile . PHP_EOL;
echo "First 10:\n";
$i=0; foreach ($entries as $loc => $_) { echo " - {$loc}\n"; if(++$i>=10) break; }
