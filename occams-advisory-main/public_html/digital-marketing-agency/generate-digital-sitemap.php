<?php
/**
 * generate-digital-sitemap.php
 *
 * Crawl https://www.occamsadvisory.com/digital-marketing-agency/
 * (same host + path prefix) and write an XML sitemap with all discovered pages.
 *
 * USAGE (CLI):
 *   php generate-digital-sitemap.php
 *   # creates ./sitemap-digital-marketing.xml
 *
 * USAGE (via web):
 *   Place this file on a PHP-enabled host and open it in the browser.
 *   It will run and write sitemap-digital-marketing.xml next to it.
 *
 * Notes:
 * - Respects only this origin & path prefix (no external domains or other sections).
 * - Depth-first crawl with a queue (BFS). Limit max pages to avoid runaway.
 * - Normalizes links, drops fragments, skips mailto/tel/javascript, and (by default) drops query strings.
 * - Adds <lastmod> from HTTP Last-Modified header when available.
 */

$startUrl = 'https://www.occamsadvisory.com/digital-marketing-agency/';
$parsed   = parse_url($startUrl);
$origin   = $parsed['scheme'].'://'.$parsed['host'];
$pathPrefix = '/digital-marketing-agency/';
$allowedPrefix = $origin.$pathPrefix;

$maxPages = 2000;  // safety limit
$timeout  = 15;    // seconds per request
$userAgent = 'OccamsSitemapBot/1.0 (+https://www.occamsadvisory.com/)';

// Helpers
function abs_url($href, $base) {
  // If already absolute
  if (preg_match('~^https?://~i', $href)) return $href;
  // Protocol-relative
  if (strpos($href, '//') === 0) {
    $p = parse_url($base);
    return $p['scheme'].':'.$href;
  }
  $p = parse_url($base);
  $scheme = $p['scheme']; $host = $p['host'];
  $port = isset($p['port']) ? ':'.$p['port'] : '';
  $path = isset($p['path']) ? $p['path'] : '/';
  // Root-relative
  if (strpos($href, '/') === 0) {
    return $scheme.'://'.$host.$port.$href;
  }
  // Resolve relative path
  $dir = preg_replace('~/[^/]*$~', '/', $path);
  $full = $dir.$href;
  // Normalize "../" and "./"
  $parts = [];
  foreach (explode('/', $full) as $seg) {
    if ($seg === '' || $seg === '.') continue;
    if ($seg === '..') { array_pop($parts); continue; }
    $parts[] = $seg;
  }
  return $scheme.'://'.$host.$port.'/'.implode('/', $parts);
}

function http_fetch($url, $timeout, $ua) {
  $ch = curl_init();
  curl_setopt_array($ch, [
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_MAXREDIRS => 5,
    CURLOPT_CONNECTTIMEOUT => $timeout,
    CURLOPT_TIMEOUT => $timeout,
    CURLOPT_USERAGENT => $ua,
    CURLOPT_HEADER => true,
  ]);
  $res = curl_exec($ch);
  if ($res === false) {
    $err = curl_error($ch);
    curl_close($ch);
    return [null, null, $err];
  }
  $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
  $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
  $headersRaw = substr($res, 0, $headerSize);
  $body = substr($res, $headerSize);
  curl_close($ch);
  // parse headers
  $headers = [];
  foreach (explode("\r\n", $headersRaw) as $line) {
    $pos = strpos($line, ':');
    if ($pos !== false) {
      $name = strtolower(trim(substr($line, 0, $pos)));
      $val  = trim(substr($line, $pos+1));
      $headers[$name] = $val;
    }
  }
  return [$status, ['headers'=>$headers,'body'=>$body], null];
}

// Crawl
$queue = new SplQueue();
$queue->enqueue($startUrl);
$seen = [];
$depth = [$startUrl => 0];
$found = []; // url => ['depth'=>int,'lastmod'=>string|null]

while (!$queue->isEmpty() && count($found) < $maxPages) {
  $url = $queue->dequeue();
  if (isset($seen[$url])) continue;
  $seen[$url] = true;

  // Enforce prefix
  if (strpos($url, $allowedPrefix) !== 0) continue;

  list($status, $resp, $err) = http_fetch($url, $timeout, $userAgent);
  if ($status === null || $status >= 400) {
    // skip on error
    continue;
  }
  $lastmod = null;
  if (!empty($resp['headers']['last-modified'])) {
    $ts = strtotime($resp['headers']['last-modified']);
    if ($ts) $lastmod = date('c', $ts);
  }

  // Save URL (strip query params by default to reduce dupes)
  $u = parse_url($url);
  $loc = $u['scheme'].'://'.$u['host'] . (isset($u['port'])?(':'.$u['port']):'') . ($u['path'] ?? '/');
  $d = $depth[$url] ?? 0;
  if (!isset($found[$loc])) {
    $found[$loc] = ['depth'=>$d, 'lastmod'=>$lastmod];
  } else {
    // prefer newer lastmod if available
    if ($lastmod && (!$found[$loc]['lastmod'] || strcmp($lastmod, $found[$loc]['lastmod'])>0)) {
      $found[$loc]['lastmod'] = $lastmod;
    }
  }

  // Extract links
  $html = $resp['body'];
  if (stripos($resp['headers']['content-type'] ?? '', 'text/html') === false) {
    continue;
  }
  libxml_use_internal_errors(true);
  $doc = new DOMDocument();
  if (!$doc->loadHTML($html)) continue;
  $xpath = new DOMXPath($doc);
  $nodes = $xpath->query('//a[@href]');
  foreach ($nodes as $a) {
    $href = $a->getAttribute('href');
    if ($href === '' ||
        stripos($href, 'mailto:') === 0 ||
        stripos($href, 'tel:') === 0 ||
        stripos($href, 'javascript:') === 0 ||
        stripos($href, '#') === 0) {
      continue;
    }
    $abs = abs_url($href, $url);
    // Only same origin + desired path prefix
    if (strpos($abs, $allowedPrefix) !== 0) continue;

    // normalize: strip fragment and query for crawling
    $p = parse_url($abs);
    $norm = $p['scheme'].'://'.$p['host'] . (isset($p['port'])?(':'.$p['port']):'') . ($p['path'] ?? '/');
    if (!isset($seen[$norm]) && !isset($depth[$norm])) {
      $depth[$norm] = ($d + 1);
      $queue->enqueue($norm);
    }
  }
}

// Build XML
ksort($found);
$xml  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
$xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

foreach ($found as $loc => $info) {
  $priority = '0.5';
  if ($info['depth'] === 0) $priority = '1.0';
  elseif ($info['depth'] === 1) $priority = '0.8';
  elseif ($info['depth'] === 2) $priority = '0.6';

  $xml .= "  <url>\n";
  $xml .= "    <loc>".htmlspecialchars($loc, ENT_QUOTES | ENT_XML1)."</loc>\n";
  if (!empty($info['lastmod'])) {
    $xml .= "    <lastmod>{$info['lastmod']}</lastmod>\n";
  }
  $xml .= "    <changefreq>weekly</changefreq>\n";
  $xml .= "    <priority>{$priority}</priority>\n";
  $xml .= "  </url>\n";
}
$xml .= "</urlset>\n";

$file = __DIR__ . '/sitemap-digital-marketing.xml';
file_put_contents($file, $xml);

// Output result
header('Content-Type: text/plain; charset=utf-8');
echo "Wrote ".count($found)." URLs to ".$file.PHP_EOL;
echo "Sample:\n";
$i=0;
foreach ($found as $loc => $_) {
  echo " - ".$loc.PHP_EOL;
  if (++$i>=10) break;
}
