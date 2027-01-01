<?php
header('Content-Type: application/xml; charset=utf-8');
header('Cache-Control: public, max-age=86400'); // Cache for 24h

$baseUrl = 'https://utilitytools.bd';
$today = date('Y-m-d');

$tools = [
  "mobile-app-designer",
  "qr-code-generator",
  "photo-frame-maker",
  "image-background-remover",
  "image-background-add",
  "invoice-generator",
  "email-signature-generator",
  "linkedin-profile-generator",
  "headshot-generator",
  "business-name-generator",
  "slogan-generator",
  "ad-copy-generator",
  "pdf-to-docs",
  "docs-to-pdf",
  "resume-outline-builder",
  "resume-builder",
  "word-counter",
  "character-counter",
  "lorem-ipsum-generator",
  "text-case-converter",
  "remove-extra-spaces",
  "duplicate-line-remover",
  "text-sorter",
  "random-text-generator",
  "synonym-finder",
  "antonym-finder",
  "grammar-checker",
  "spell-checker",
  "meta-title-generator",
  "meta-description-generator",
  "keyword-density-checker",
  "slug-generator",
  "hashtag-generator",
  "url-encoder-decoder",
  "base64-encoder-decoder",
  "json-formatter",
  "html-minifier",
  "css-minifier",
  "javascript-minifier",
  "json-to-csv",
  "csv-to-json",
  "json-validator",
  "color-picker",
  "facebook-caption",
  "instagram-caption",
  "youtube-description",
  "youtube-tags",
  "islamic-greeting-generator",
  "eid-mubarak-message",
  "jumma-mubarak-caption",
  "unit-converter-tool",
  "random-number-picker",
  "random-name-picker",
  "tip-split-calculator",
  "freelance-hourly-rate",
  "zakat-calculator",
  "vat-calculator",
  "discount-calculator",
  "fdr-dps-calculator",
  "gold-bhori-converter",
  "land-unit-converter",
  "ssc-hsc-gpa-calculator",
  "electricity-bill-calculator",
  "mobile-operator-finder",
  "hash-generator",
  "uuid-generator",
  "unix-timestamp-converter",
  "jwt-decoder",
  "regex-tester",
  "text-diff-checker",
  "number-to-words",
  "lakh-crore-converter",
  "utm-link-builder",
  "robots-txt-generator",
  "color-contrast-checker",
  "image-resizer-compressor",
  "stopwatch-timer",
  "sms-character-counter",
  "working-days-calculator",
  "sleep-calculator",
  "water-intake-calculator",
  "average-calculator",
  "lcm-gcf-calculator",
  "number-base-converter",
  "roman-numeral-converter",
  "bijoy-to-unicode-converter",
  "bangla-typing-keyboard",
  "passport-photo-maker",
  "job-photo-signature-resizer",
  "qr-code-scanner",
  "barcode-generator",
  "image-to-pdf-converter",
  "bangla-date-converter",
  "hijri-date-converter",
  "bd-income-tax-calculator",
  "bkash-charge-calculator",
  "nagad-charge-calculator",
  "signature-maker",
  "eid-countdown",
  "new-tools"
];
$calculators = [
  "mortgage-calculator",
  "loan-calculator",
  "auto-loan-calculator",
  "interest-calculator",
  "retirement-calculator",
  "amortization-calculator",
  "investment-calculator",
  "inflation-calculator",
  "finance-calculator",
  "income-tax-calculator",
  "compound-interest-calculator",
  "salary-calculator",
  "interest-rate-calculator",
  "sales-tax-calculator",
  "payment-calculator",
  "currency-calculator",
  "mortgage-payoff-calculator",
  "401k-calculator",
  "house-affordability-calculator",
  "savings-calculator",
  "rent-calculator",
  "marriage-tax-calculator",
  "pension-calculator",
  "social-security-calculator",
  "annuity-calculator",
  "annuity-payout-calculator",
  "credit-card-calculator",
  "credit-cards-payoff-calculator",
  "debt-payoff-calculator",
  "debt-consolidation-calculator",
  "repayment-calculator",
  "student-loan-calculator",
  "college-cost-calculator",
  "simple-interest-calculator",
  "cd-calculator",
  "bmi-calculator",
  "calorie-calculator",
  "body-fat-calculator",
  "bmr-calculator",
  "ideal-weight-calculator",
  "pace-calculator",
  "pregnancy-calculator",
  "pregnancy-conception-calculator",
  "due-date-calculator",
  "macro-calculator",
  "tdee-calculator",
  "ovulation-calculator",
  "bac-calculator",
  "scientific-calculator",
  "fraction-calculator",
  "percentage-calculator",
  "random-number-generator",
  "triangle-calculator",
  "standard-deviation-calculator",
  "volume-calculator",
  "percent-error-calculator",
  "age-calculator",
  "date-calculator",
  "time-calculator",
  "hours-calculator",
  "gpa-calculator",
  "grade-calculator",
  "concrete-calculator",
  "subnet-calculator",
  "password-generator",
  "conversion-calculator"
];

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
  <!-- Core Pages -->
  <url>
    <loc><?= $baseUrl ?>/</loc>
    <lastmod><?= $today ?></lastmod>
    <changefreq>daily</changefreq>
    <priority>1.0</priority>
  </url>
  <url>
    <loc><?= $baseUrl ?>/tools</loc>
    <lastmod><?= $today ?></lastmod>
    <changefreq>daily</changefreq>
    <priority>0.9</priority>
  </url>
  <url>
    <loc><?= $baseUrl ?>/about</loc>
    <lastmod><?= $today ?></lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.6</priority>
  </url>
  <url>
    <loc><?= $baseUrl ?>/contact</loc>
    <lastmod><?= $today ?></lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.6</priority>
  </url>
  <url>
    <loc><?= $baseUrl ?>/privacy</loc>
    <lastmod><?= $today ?></lastmod>
    <changefreq>yearly</changefreq>
    <priority>0.5</priority>
  </url>
  <url>
    <loc><?= $baseUrl ?>/terms</loc>
    <lastmod><?= $today ?></lastmod>
    <changefreq>yearly</changefreq>
    <priority>0.5</priority>
  </url>
  <url>
    <loc><?= $baseUrl ?>/sitemap</loc>
    <lastmod><?= $today ?></lastmod>
    <changefreq>weekly</changefreq>
    <priority>0.7</priority>
  </url>

  <!-- Tools (<?= count($tools) ?> total) -->
  <?php foreach ($tools as $tool): ?>
  <url>
    <loc><?= $baseUrl ?>/tool/<?= htmlspecialchars($tool) ?></loc>
    <lastmod><?= $today ?></lastmod>
    <changefreq>weekly</changefreq>
    <priority>0.85</priority>
  </url>
  <?php endforeach; ?>

  <!-- Calculators (<?= count($calculators) ?> total) -->
  <?php foreach ($calculators as $calc): ?>
  <url>
    <loc><?= $baseUrl ?>/calculator/<?= htmlspecialchars($calc) ?></loc>
    <lastmod><?= $today ?></lastmod>
    <changefreq>weekly</changefreq>
    <priority>0.80</priority>
  </url>
  <?php endforeach; ?>
</urlset>
