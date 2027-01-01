<?php
/**
 * Dynamic Open Graph (OG) handler for social media crawlers
 * Serves optimized meta tags for WhatsApp, Facebook, LinkedIn, Twitter, Telegram, etc.
 */

header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: public, max-age=3600');

$type = isset($_GET['type']) ? trim($_GET['type']) : 'page';
$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';

$toolMeta = [
    // Flagship & Design Tools
    'qr-code-generator' => [
        'title' => 'Custom QR Code Studio - Free Online QR Generator',
        'desc' => 'Generate custom QR codes with brand colors, logo embedding, Wi-Fi presets, and high-resolution SVG/PNG downloads.'
    ],
    'invoice-generator' => [
        'title' => 'Free Invoice & Receipt Generator - Print & Save PDF',
        'desc' => 'Create and print executive invoices with logo upload, digital signature, multi-currency support, VAT/tax, and 1-click A4 PDF export.'
    ],
    'mobile-app-designer' => [
        'title' => 'Mobile App UI Designer - Visual App Mockup Studio',
        'desc' => 'Design sleek mobile app screens visually with iPhone and Android device mockups. Export 2x high-resolution PNG & JPEG mockups.'
    ],
    'photo-frame-maker' => [
        'title' => 'Photo Frame Maker - Add Beautiful Frames & Borders Online',
        'desc' => 'Add custom wood, gold, polaroid, neon, and gallery borders to your images. Instant preview & high-resolution PNG download.'
    ],
    'image-background-remover' => [
        'title' => 'Image Background Remover - Free Transparent PNG Maker',
        'desc' => 'Erase backgrounds from photos, products, and graphics. Click anywhere to sample the background color and export a clean transparent PNG.'
    ],
    'image-background-add' => [
        'title' => 'Image Background Add - Add Color, Gradients & Studio Backdrops',
        'desc' => 'Place any portrait, product, or subject onto beautiful solid colors, modern gradients, or professional studio backdrops.'
    ],
    'word-counter' => [
        'title' => 'Word Counter & Readability Analyzer - Free Character Counter',
        'desc' => 'Real-time text analysis with word count, character count, estimated reading/speaking time, and keyword frequency density.'
    ],
    'text-case-converter' => [
        'title' => 'Universal Text Case Converter - UPPERCASE, Title Case, camelCase',
        'desc' => 'Transform text instantly across 14+ casing formats including UPPERCASE, lowercase, Title Case, camelCase, snake_case, and URL slugs.'
    ],
    'headshot-generator' => [
        'title' => 'AI Headshot Generator - Professional Business Portraits',
        'desc' => 'Craft studio-quality business portraits for LinkedIn, executive resumes, and company profiles with professional lighting and framing.'
    ],
    'email-signature-generator' => [
        'title' => 'Free Email Signature Generator - Gmail & Outlook HTML Signatures',
        'desc' => 'Create modern, professional HTML email signatures with contact details, photo avatars, and social icons. 1-click copy.'
    ],
    'linkedin-profile-generator' => [
        'title' => 'LinkedIn Profile Generator - Headlines, Bio & Skills',
        'desc' => 'Generate high-converting LinkedIn headlines, About summaries, and bullet points to elevate your personal brand.'
    ],
    'pdf-to-docs' => [
        'title' => 'PDF To Docs Converter - Convert PDF to Word Document Online',
        'desc' => 'Extract and convert PDF content into editable Word documents. Private, secure, and operates entirely in your browser.'
    ],
    'docs-to-pdf' => [
        'title' => 'Docs To PDF Converter - Convert Documents to PDF Online',
        'desc' => 'Turn written text, notes, and documents into beautifully formatted PDF documents ready for printing and sharing.'
    ]
];

// Fallback logic for any tool or calculator
function humanizeSlug($s) {
    return ucwords(str_replace(['-', '_'], ' ', $s));
}

$siteName = 'Utility Tools BD';
$domain = 'https://utilitytools.bd';
$defaultImage = $domain . '/og-image.png';

$pageTitle = $siteName . ' - 140+ Free Online Calculators & Tools';
$pageDesc = 'Access 140+ free online calculators, design utilities, and productivity tools. Fast, accurate, and privacy-focused.';
$canonicalUrl = $domain . '/';

if ($type === 'tool' && !empty($slug)) {
    $canonicalUrl = $domain . '/tool/' . htmlspecialchars($slug, ENT_QUOTES, 'UTF-8');
    if (isset($toolMeta[$slug])) {
        $pageTitle = $toolMeta[$slug]['title'] . ' | ' . $siteName;
        $pageDesc = $toolMeta[$slug]['desc'];
    } else {
        $human = humanizeSlug($slug);
        $pageTitle = $human . ' - Free Online Tool | ' . $siteName;
        $pageDesc = "Use the free {$human} on Utility Tools BD. Fast, private, browser-based tool with instant results.";
    }
} elseif ($type === 'calculator' && !empty($slug)) {
    $canonicalUrl = $domain . '/calculator/' . htmlspecialchars($slug, ENT_QUOTES, 'UTF-8');
    $human = humanizeSlug($slug);
    $pageTitle = $human . ' - Free Online Calculator | ' . $siteName;
    $pageDesc = "Calculate with accuracy using the {$human} on Utility Tools BD. Free, instant, and mobile-friendly.";
}

// Read index.html template
$indexPath = __DIR__ . '/../index.html';
$html = file_exists($indexPath) ? file_get_contents($indexPath) : '';

if (empty($html)) {
    // Minimal fallback HTML
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title><?= htmlspecialchars($pageTitle) ?></title>
        <link rel="canonical" href="<?= htmlspecialchars($canonicalUrl) ?>">
        <meta name="description" content="<?= htmlspecialchars($pageDesc) ?>">
        <meta property="og:site_name" content="<?= htmlspecialchars($siteName) ?>">
        <meta property="og:type" content="website">
        <meta property="og:url" content="<?= htmlspecialchars($canonicalUrl) ?>">
        <meta property="og:title" content="<?= htmlspecialchars($pageTitle) ?>">
        <meta property="og:description" content="<?= htmlspecialchars($pageDesc) ?>">
        <meta property="og:image" content="<?= htmlspecialchars($defaultImage) ?>">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="<?= htmlspecialchars($pageTitle) ?>">
        <meta name="twitter:description" content="<?= htmlspecialchars($pageDesc) ?>">
        <meta name="twitter:image" content="<?= htmlspecialchars($defaultImage) ?>">
    </head>
    <body>
        <h1><?= htmlspecialchars($pageTitle) ?></h1>
        <p><?= htmlspecialchars($pageDesc) ?></p>
        <p><a href="<?= htmlspecialchars($canonicalUrl) ?>">Click here to open the tool</a></p>
    </body>
    </html>
    <?php
    exit;
}

// Replace title and OG tags in index.html
$titleRegex = '/<title>.*?<\/title>/is';
$html = preg_replace($titleRegex, '<title>' . htmlspecialchars($pageTitle) . '</title>', $html);

// Inject specific OG and Twitter tags right before </head>
$customTags = <<<HTML
		<!-- Injected Canonical & Social Preview Tags -->
		<link rel="canonical" href="{$canonicalUrl}" />
		<meta name="description" content="{$pageDesc}" />
		<meta property="og:type" content="website" />
		<meta property="og:site_name" content="{$siteName}" />
		<meta property="og:url" content="{$canonicalUrl}" />
		<meta property="og:title" content="{$pageTitle}" />
		<meta property="og:description" content="{$pageDesc}" />
		<meta property="og:image" content="{$defaultImage}" />
		<meta property="og:image:secure_url" content="{$defaultImage}" />
		<meta property="og:image:type" content="image/png" />
		<meta property="og:image:width" content="1200" />
		<meta property="og:image:height" content="630" />
		<meta name="twitter:card" content="summary_large_image" />
		<meta name="twitter:url" content="{$canonicalUrl}" />
		<meta name="twitter:title" content="{$pageTitle}" />
		<meta name="twitter:description" content="{$pageDesc}" />
		<meta name="twitter:image" content="{$defaultImage}" />
HTML;

// Clean existing canonical, description, and og/twitter tags if any, then insert updated
$html = preg_replace('/<link\s+rel=["\']canonical["\'][^>]*>/i', '', $html);
$html = preg_replace('/<meta\s+name=["\']description["\'][^>]*>/i', '', $html);
$html = preg_replace('/<meta\s+property=["\']og:[^"\']+["\'][^>]*>/i', '', $html);
$html = preg_replace('/<meta\s+name=["\']twitter:[^"\']+["\'][^>]*>/i', '', $html);

$html = str_replace('</head>', $customTags . "\n\t</head>", $html);

echo $html;
exit;
