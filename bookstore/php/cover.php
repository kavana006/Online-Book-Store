<?php
/**
 * cover.php — BookVault Book Cover Generator
 * Generates a clean SVG book cover for each book based on its category.
 */

if (session_status() === PHP_SESSION_NONE) session_start();

$book_id  = isset($_GET['id']) ? (int)$_GET['id'] : 1;
$xml_path = __DIR__ . '/../xml/books.xml';

$title    = 'Book';
$author   = 'Author';
$category = '';

if (file_exists($xml_path)) {
    $xml = @simplexml_load_file($xml_path);
    if ($xml) {
        foreach ($xml->book as $book) {
            if ((int)$book->id === $book_id) {
                $title    = (string)$book->title;
                $author   = (string)$book->author;
                $category = (string)$book->category;
                break;
            }
        }
    }
}

// Category themes — all using soft/light colors
$themes = [
    'English Story Books'              => ['bg1'=>'#4f7ef8','bg2'=>'#3b6ef0','badge'=>'#e0e7ff','badgeText'=>'#3b6ef0','icon'=>'book'],
    'Motivational and Positive Thinking'=> ['bg1'=>'#06b6d4','bg2'=>'#0891b2','badge'=>'#e0f7ff','badgeText'=>'#0e7490','icon'=>'star'],
    'Engineering Books'                => ['bg1'=>'#6366f1','bg2'=>'#4f46e5','badge'=>'#e0e7ff','badgeText'=>'#4338ca','icon'=>'gear'],
    'Programming and Technology'       => ['bg1'=>'#10b981','bg2'=>'#059669','badge'=>'#d1fae5','badgeText'=>'#065f46','icon'=>'code'],
    "Children's Books"                 => ['bg1'=>'#f472b6','bg2'=>'#ec4899','badge'=>'#fce7f3','badgeText'=>'#9d174d','icon'=>'star'],
];

$t = $themes[$category] ?? ['bg1'=>'#8b5cf6','bg2'=>'#7c3aed','badge'=>'#ede9fe','badgeText'=>'#5b21b6','icon'=>'book'];

// Escape for SVG
function e($s) { return htmlspecialchars((string)$s, ENT_XML1|ENT_QUOTES,'UTF-8'); }

// Wrap title to max 16 chars per line, max 3 lines
function wrapText($text, $maxLen=16) {
    $words = explode(' ', $text);
    $lines = []; $line = '';
    foreach ($words as $w) {
        if ($line === '') { $line = $w; }
        elseif (strlen($line.' '.$w) <= $maxLen) { $line .= ' '.$w; }
        else { $lines[] = $line; $line = $w; }
    }
    if ($line !== '') $lines[] = $line;
    return array_slice($lines, 0, 3);
}

$lines      = wrapText($title);
$lineCount  = count($lines);
$authorShort = strlen($author) > 24 ? substr($author,0,24).'…' : $author;

// Category short label
$labels = [
    'English Story Books'               => 'STORIES',
    'Motivational and Positive Thinking'=> 'MOTIVATIONAL',
    'Engineering Books'                 => 'ENGINEERING',
    'Programming and Technology'        => 'PROGRAMMING',
    "Children's Books"                  => "CHILDREN'S",
];
$label = $labels[$category] ?? 'BOOK';

// SVG icons as path data
$icons = [
    'book' => '<rect x="70" y="72" width="60" height="76" rx="4" fill="rgba(255,255,255,0.25)"/><rect x="70" y="72" width="8" height="76" fill="rgba(0,0,0,0.15)"/><line x1="84" y1="88" x2="118" y2="88" stroke="rgba(255,255,255,0.5)" stroke-width="2"/><line x1="84" y1="98" x2="118" y2="98" stroke="rgba(255,255,255,0.4)" stroke-width="2"/><line x1="84" y1="108" x2="118" y2="108" stroke="rgba(255,255,255,0.4)" stroke-width="2"/><line x1="84" y1="118" x2="104" y2="118" stroke="rgba(255,255,255,0.3)" stroke-width="2"/>',
    'star' => '<polygon points="100,68 111,93 139,93 117,109 125,134 100,118 75,134 83,109 61,93 89,93" fill="rgba(255,255,255,0.85)" stroke="rgba(255,255,255,0.4)" stroke-width="1"/>',
    'gear' => '<circle cx="100" cy="100" r="20" fill="none" stroke="rgba(255,255,255,0.7)" stroke-width="6"/><circle cx="100" cy="100" r="8" fill="rgba(255,255,255,0.5)"/><rect x="94" y="68" width="12" height="14" rx="3" fill="rgba(255,255,255,0.6)"/><rect x="94" y="118" width="12" height="14" rx="3" fill="rgba(255,255,255,0.6)"/><rect x="68" y="94" width="14" height="12" rx="3" fill="rgba(255,255,255,0.6)"/><rect x="118" y="94" width="14" height="12" rx="3" fill="rgba(255,255,255,0.6)"/>',
    'code' => '<rect x="58" y="76" width="84" height="54" rx="6" fill="rgba(0,0,0,0.25)"/><text x="68" y="97" font-family="monospace" font-size="11" fill="rgba(255,255,255,0.9)">&lt;/&gt;</text><text x="68" y="112" font-family="monospace" font-size="9" fill="rgba(255,255,255,0.6)">function()</text><text x="68" y="124" font-family="monospace" font-size="9" fill="rgba(255,255,255,0.5)">{ return; }</text>',
];

$iconSvg = $icons[$t['icon']] ?? $icons['book'];
$titleY  = 170 - ($lineCount - 1) * 11;

header('Content-Type: image/svg+xml');
header('Cache-Control: public, max-age=86400');
?>
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 280" width="200" height="280">
  <defs>
    <linearGradient id="g<?= $book_id ?>" x1="0" y1="0" x2="0.3" y2="1">
      <stop offset="0%" stop-color="<?= e($t['bg1']) ?>"/>
      <stop offset="100%" stop-color="<?= e($t['bg2']) ?>"/>
    </linearGradient>
    <linearGradient id="sh<?= $book_id ?>" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0%" stop-color="rgba(255,255,255,0.15)"/>
      <stop offset="60%" stop-color="rgba(255,255,255,0)"/>
    </linearGradient>
  </defs>

  <!-- Background -->
  <rect width="200" height="280" rx="6" fill="url(#g<?= $book_id ?>)"/>

  <!-- Subtle circle decoration top-right -->
  <circle cx="175" cy="35" r="55" fill="rgba(255,255,255,0.07)"/>
  <circle cx="175" cy="35" r="35" fill="rgba(255,255,255,0.07)"/>

  <!-- Spine shadow -->
  <rect width="12" height="280" rx="6" fill="rgba(0,0,0,0.18)"/>

  <!-- Icon -->
  <?= $iconSvg ?>

  <!-- Divider line -->
  <line x1="24" y1="152" x2="176" y2="152" stroke="rgba(255,255,255,0.35)" stroke-width="1"/>

  <!-- Title lines -->
  <?php foreach ($lines as $i => $line): ?>
  <text x="100" y="<?= $titleY + $i * 22 ?>"
        font-family="Georgia, serif"
        font-size="<?= strlen($line) > 13 ? '13' : '15' ?>"
        font-weight="bold"
        fill="#ffffff"
        text-anchor="middle"><?= e($line) ?></text>
  <?php endforeach; ?>

  <!-- Author -->
  <text x="100" y="<?= $titleY + $lineCount * 22 + 10 ?>"
        font-family="Arial, sans-serif"
        font-size="10"
        fill="rgba(255,255,255,0.75)"
        text-anchor="middle">— <?= e($authorShort) ?></text>

  <!-- Category badge at top -->
  <rect x="14" y="14" width="<?= min(strlen($label)*6.5+16, 170) ?>" height="20" rx="10" fill="<?= e($t['badge']) ?>"/>
  <text x="22" y="27"
        font-family="Arial, sans-serif"
        font-size="8"
        font-weight="bold"
        fill="<?= e($t['badgeText']) ?>"
        letter-spacing="0.8"><?= e($label) ?></text>

  <!-- Bottom bar -->
  <rect x="0" y="255" width="200" height="25" rx="0" fill="rgba(0,0,0,0.20)"/>
  <rect x="0" y="274" width="200" height="6" rx="0" fill="rgba(0,0,0,0.15)"/>
  <text x="100" y="270"
        font-family="Arial, sans-serif"
        font-size="7.5"
        fill="rgba(255,255,255,0.7)"
        text-anchor="middle"
        letter-spacing="2">BOOKVAULT</text>

  <!-- Shine overlay -->
  <rect width="200" height="140" rx="6" fill="url(#sh<?= $book_id ?>)"/>
</svg>
