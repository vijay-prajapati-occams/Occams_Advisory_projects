<?php
// ─────────────────────────────────────────────────────────────
//  LEAD ID & PRODUCT ID FROM URL (supports encrypted lead_id in page URL only)
//  API calls (e.g. lead-folders) always use plain decrypted lead_id and product_id.
// ─────────────────────────────────────────────────────────────

// Optional: set key here (min 16 chars). Must be same key when generating links elsewhere.
if (!defined('TRP_LEAD_CRYPT_KEY')) {
    define('TRP_LEAD_CRYPT_KEY', getenv('TRP_LEAD_CRYPT_KEY') ?: 'CHANGE_ME_32_CHARS'); // replace with your secret
}

function trp_lead_encrypt($lead_id, $key = null) {
    if ($key === null) {
        $key = defined('TRP_LEAD_CRYPT_KEY') ? TRP_LEAD_CRYPT_KEY : '';
    }
    if (empty($key) || strlen($key) < 16) {
        return '';
    }
    $payload = preg_replace('/[^a-zA-Z0-9_\-]/', '', $lead_id);
    $key_padded = strlen($key) >= 32 ? substr($key, 0, 32) : str_pad($key, 32, "\0");
    $iv = random_bytes(16);
    $ciphertext = openssl_encrypt($payload, 'AES-256-CBC', $key_padded, OPENSSL_RAW_DATA, $iv);
    if ($ciphertext === false) {
        return '';
    }
    return base64_encode($iv . $ciphertext);
}


function trp_lead_decrypt($encrypted_token, $key = null) {


    if ($key === null) {
        $key = defined('TRP_LEAD_CRYPT_KEY') ? TRP_LEAD_CRYPT_KEY : '';
    }
    if (empty($key) || strlen($key) < 16) {
        return null;
    }
    $raw = base64_decode($encrypted_token, true);
    if ($raw === false || strlen($raw) < 17) {
        return null;
    }
    $iv = substr($raw, 0, 16);
    $ciphertext = substr($raw, 16);
    $key_padded = strlen($key) >= 32 ? substr($key, 0, 32) : str_pad($key, 32, "\0");
    $decrypted = @openssl_decrypt($ciphertext, 'AES-256-CBC', $key_padded, OPENSSL_RAW_DATA, $iv);
    if ($decrypted === false) {
        return null;
    }
    $lead_id = preg_replace('/[^a-zA-Z0-9_\-]/', '', trim($decrypted));
    if ($lead_id === '') {
        return null;
    }
    return $lead_id;
    
}



$trp_crypto_file = __DIR__ . '/trp-lead-crypto.php';
if (file_exists($trp_crypto_file)) {
    require_once $trp_crypto_file;
}

$raw_lead_id = isset($_GET['lead_id']) ? (string) $_GET['lead_id'] : '';
$raw_lead_id = str_replace(' ', '+', $raw_lead_id);
$lead_id    = '';
$product_id = '941'; // static; not from URL
$lead_name  = ''; 
$lead_id_err = '';

if (function_exists('trp_lead_decrypt') && TRP_LEAD_CRYPT_KEY !== '' && $raw_lead_id !== '') {
    $decrypted = trp_lead_decrypt($raw_lead_id, TRP_LEAD_CRYPT_KEY);
    if ($decrypted !== null) {
        $lead_id = $decrypted;
    } else {
        $lead_id_err = 'Invalid or expired link. Please use correct .';
    }
} else {
    $lead_id = $raw_lead_id !== '' ? preg_replace('/[^a-zA-Z0-9_\-]/', '', $raw_lead_id) : '';
}

// If lead_id was mistakenly passed as "lead_id" + "941" (e.g. 111941), use only the lead part since product_id is fixed 941
if ($product_id === '941' && $lead_id !== '' && strlen($lead_id) > 3 && substr($lead_id, -3) === '941') {
    $prefix = substr($lead_id, 0, -3);
    if (preg_match('/^\d+$/', $prefix)) {
        $lead_id = $prefix;
    }
}


// When using portal API, client name comes from lead-folders API (business_legal_name); client ref from company_folder (set by JS)
if ($TRP_API_ROOT) {
    $client_ref_display = ''; // fallback until JS sets from API company_folder
} else {
    $client_ref_display = $lead_name !== '' ? preg_replace('/[^a-zA-Z0-9_\-]/', '_', $lead_name) . '_' . $lead_id : $lead_id;
}

// Load WordPress for REST API (when document upload page is under WP)
$TRP_API_ROOT = null;
// Use reference portal API server (same base as lead-folders). Set to null to use current site's rest_url.
$TRP_PORTAL_API_BASE = 'https://portal.occamsadvisory.com/portal/wp-json/portalapi/v1';
if (!empty($TRP_PORTAL_API_BASE)) {
    $TRP_API_ROOT = rtrim($TRP_PORTAL_API_BASE, '/');
} elseif (file_exists(__DIR__ . '/wp-load.php')) {
    require_once __DIR__ . '/wp-load.php';
    if (function_exists('rest_url')) {
        $TRP_API_ROOT = rest_url('portalapi/v1');
        $TRP_API_ROOT = rtrim(preg_replace('#^([^?]+).*$#', '$1', $TRP_API_ROOT), '/');
    }
}

// When using portal API, require lead_id in URL and validate
if ($TRP_API_ROOT && $lead_id_err === '') {
    if ($raw_lead_id === '') {
        $lead_id_err = 'Invalid or expired link. Please use the document upload link provided by Occams.';
    } elseif ($raw_lead_id !== '' && preg_replace('/[^a-zA-Z0-9_\-]/', '', $raw_lead_id) === '' && (TRP_LEAD_CRYPT_KEY === '' || !function_exists('trp_lead_decrypt'))) {
        $lead_id_err = 'Invalid lead ID in URL. Please use the link provided by Occams.';
    }
}

// ─────────────────────────────────────────────────────────────
//  CONFIGURATION
// ─────────────────────────────────────────────────────────────
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('MAX_MB', 25);
define('MAX_MB_ZIP', 30);
define('MAX_BYTES', MAX_MB * 1024 * 1024);
define('MAX_BYTES_ZIP', MAX_MB_ZIP * 1024 * 1024);
$ALLOWED = ['pdf','csv','xlsx','xls','docx','doc','png','jpg','jpeg','zip'];

// ─────────────────────────────────────────────────────────────
//  DOCUMENT SCHEMA  (matches OneDrive Parent/Sub-Folder structure)
// ─────────────────────────────────────────────────────────────
$SECTIONS = [

  ['id'=>'auth', 'num'=>1, 'title'=>'Authorization & Company Information',
   'sub'=>'Legal entity & representation documents',
   'docs'=>[
    // ['id'=>'engagement_agreement', 'label'=>'Signed Engagement Agreement',
    //  'desc'=>'Signed contract between client and Occams',
    //  'req'=>true, 'multi'=>false, 'hint'=>'PDF'],
    // ['id'=>'cbp_poa', 'label'=>'CBP Power of Attorney (Form 5291)',
    //  'desc'=>'CBP-compliant POA authorising Occams to represent the importer',
    //  'req'=>true, 'multi'=>false, 'hint'=>'PDF'],
    ['id'=>'art_inc',    'label'=>'Articles of Incorporation / Formation',
     'desc'=>'Official formation document confirming the legal entity',
     'req'=>true, 'multi'=>false, 'hint'=>'PDF'],
    ['id'=>'ein_conf',   'label'=>'EIN Confirmation (IRS CP 575 or W-9)',
     'desc'=>'IRS confirmation of EIN — must match the Importer of Record in ACE exactly',
     'req'=>true, 'multi'=>false, 'hint'=>'PDF'],
    ['id'=>'cbp_bond',   'label'=>'Continuous Bond / CBP Form 301',
     'desc'=>'Surety bond securing duty payment — determines who has legal standing to receive the refund',
     'req'=>true, 'multi'=>false, 'hint'=>'PDF'],
    ['id'=>'broker_auth','label'=>'Broker Authorization Letter',
     'desc'=>'Letter directing the customs broker to cooperate with Occams (if broker files entries)',
     'req'=>false,'multi'=>false, 'hint'=>'PDF'],
  ]],

  ['id'=>'ace', 'num'=>2, 'title'=>'ACE Entry Summary Data (Core Analytics)',
   'sub'=>'Line-level ACE export — primary refund calculation dataset',
   'docs'=>[
    ['id'=>'ace_es003',    'label'=>'ACE ES-003 Report (Entry Summary Line Data)',
     'desc'=>'Line-level ACE export showing HTS codes, duty amounts, and IEEPA indicators. CSV or XLSX accepted',
     'req'=>true, 'multi'=>true, 'hint'=>'CSV or XLSX'],
    ['id'=>'ace_activity', 'label'=>'ACE Entry Activity Report',
     'desc'=>'Shows entry status and actual liquidation dates — used to determine protest deadline per entry',
     'req'=>true, 'multi'=>true, 'hint'=>'CSV or XLSX'],
  ]],

  ['id'=>'entry', 'num'=>3, 'title'=>'Entry Documents (Per-Entry Evidence)',
   'sub'=>'Per-entry legal evidence of duty assessment',
   'docs'=>[
    ['id'=>'cbp_7501',    'label'=>'CBP Form 7501 (Entry Summary PDF)',
     'desc'=>'Official CBP entry summary — legal proof of duty assessment for each entry',
     'req'=>true, 'multi'=>true, 'hint'=>'PDF'],
    ['id'=>'ace_entry_summary_pdf', 'label'=>'ACE Entry Summary PDF',
     'desc'=>'PDF from ACE portal confirming entry data (if separate from 7501)',
     'req'=>true, 'multi'=>true, 'hint'=>'PDF'],
    ['id'=>'broker_recap','label'=>'Broker Entry Recap Report',
     'desc'=>'Broker-generated duty recap per entry — used to cross-check duty amounts',
     'req'=>false,'multi'=>true, 'hint'=>'PDF or XLSX'],
  ]],

  ['id'=>'commercial', 'num'=>4, 'title'=>'Commercial & Product Documentation',
   'sub'=>'Product & shipment documentation',
   'docs'=>[
    ['id'=>'comm_inv',  'label'=>'Commercial Invoice (per entry)',
     'desc'=>'Vendor invoice for imported goods — verifies declared value and HTS classification',
     'req'=>true, 'multi'=>true, 'hint'=>'PDF'],
    ['id'=>'coo_cert',  'label'=>'Country of Origin Certificate',
     'desc'=>'Required for ALL entries — IEEPA rates differ sharply by origin (e.g. China vs. others)',
     'req'=>true, 'multi'=>true, 'hint'=>'PDF'],
    ['id'=>'packing',   'label'=>'Packing List (per shipment)',
     'desc'=>'Shipment quantity breakdown that supports commercial invoice data',
     'req'=>true, 'multi'=>true, 'hint'=>'PDF'],
    ['id'=>'bol',       'label'=>'Bill of Lading',
     'desc'=>'Carrier transport document confirming the import transaction',
     'req'=>true, 'multi'=>true, 'hint'=>'PDF'],
    ['id'=>'product_specs', 'label'=>'Product Specs / HTS Classification Justification',
     'desc'=>'Technical product details supporting tariff classification (if classification disputed)',
     'req'=>false, 'multi'=>true, 'hint'=>'PDF'],
  ]],

  ['id'=>'payment', 'num'=>5, 'title'=>'Duty Payment & Statements',
   'sub'=>'Proof that duties were actually paid',
   'docs'=>[
    ['id'=>'cbp_stmt',   'label'=>'CBP Monthly Statement',
     'desc'=>'Monthly CBP billing statement showing duties assessed in aggregate',
     'req'=>true, 'multi'=>true, 'hint'=>'PDF'],
    ['id'=>'ach_conf',   'label'=>'ACH Payment Confirmation',
     'desc'=>'Bank or ACE confirmation that duties were paid — unpaid duties are not refundable',
     'req'=>true, 'multi'=>true, 'hint'=>'PDF'],
    ['id'=>'broker_pay', 'label'=>'Broker Payment Confirmation',
     'desc'=>'Broker record of duty payment (if broker paid duties)',
     'req'=>false,'multi'=>true, 'hint'=>'PDF'],
    ['id'=>'ach_enrollment', 'label'=>'ACE ACH Enrollment Confirmation',
     'desc'=>'Confirms enrollment for electronic ACH refunds in ACE portal (CBP issues refunds electronically)',
     'req'=>true, 'multi'=>false, 'hint'=>'PDF'],
  ]],

  ['id'=>'liquidation', 'num'=>6, 'title'=>'Liquidation & Protest Timing',
   'sub'=>'Critical for your 180-day protest window',
   'docs'=>[
    ['id'=>'liq_notice', 'label'=>'Notice of Liquidation (per entry)',
     'desc'=>'CBP notice showing liquidation date — starts the 180-day protest clock',
     'req'=>true, 'multi'=>true, 'hint'=>'PDF'],
    ['id'=>'liq_report', 'label'=>'ACE Liquidation Report',
     'desc'=>'ACE report confirming liquidation dates — cross-checks the CBP notice',
     'req'=>true, 'multi'=>true, 'hint'=>'CSV or XLSX'],
    ['id'=>'ext_notice', 'label'=>'Notice of Extension (if CBP issued one)',
     'desc'=>'CBP notice extending the liquidation period — adjusts protest window deadline',
     'req'=>false,'multi'=>true, 'hint'=>'PDF'],
    ['id'=>'psc_conf',   'label'=>'ACE PSC Filing Confirmation (if any PSC filed)',
     'desc'=>'ACE acknowledgment of any Post-Summary Correction filed — open PSC blocks protest on same entry',
     'req'=>false,'multi'=>true, 'hint'=>'PDF or CSV'],
  ]],
];

// ─────────────────────────────────────────────────────────────
//  PROCESS UPLOAD (fallback when not using REST API)
// ─────────────────────────────────────────────────────────────
$upload_ok  = false;
$upload_err = '';
$client_ref = $client_ref_display;

if (!$TRP_API_ROOT && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $client_ref = preg_replace('/[^A-Za-z0-9_\-]/', '_', trim($_POST['client_ref'] ?? $client_ref_display));
    if (!$client_ref) {
        $upload_err = 'Please enter your Client Reference before submitting.';
    } else {
        foreach ($_FILES as $fid => $fg) {
            $names = (array)($fg['name']     ?? []);
            $tmps  = (array)($fg['tmp_name'] ?? []);
            $errs  = (array)($fg['error']    ?? []);
            $sizes = (array)($fg['size']     ?? []);
            foreach ($names as $i => $orig) {
                if (($errs[$i] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || empty($orig)) continue;
                $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
                if (!in_array($ext, $ALLOWED)) { $upload_err = "File type .$ext is not accepted."; break 2; }
                if (($sizes[$i] ?? 0) > MAX_BYTES) { $upload_err = "\"$orig\" exceeds " . MAX_MB . " MB."; break 2; }
                $dir = UPLOAD_DIR . $client_ref . '/' . $fid . '/';
                if (!is_dir($dir)) mkdir($dir, 0755, true);
                $safe = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $orig);
                $dest = strtoupper($fid) . '__' . $client_ref . '__' . $safe . '__' . date('Y_m_d');
                move_uploaded_file($tmps[$i], $dir . $dest . '.' . $ext);
            }
        }
        if (!$upload_err) $upload_ok = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Document Submission — IEEPA Refund | Occams</title>
<link rel="icon" type="image/png" href="./assets/images/Fevicon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<div class="trp-doc-upload">
<header>
  <div class="nav-inner">
    <a class="nav-logo" href="https://occams.ai" target="_blank">
      <img src="assets/images/logo.svg" alt="Occams Advisory"
           onerror="this.style.display='none';document.querySelector('.nav-wordmark').style.display='block'">
      <span class="nav-wordmark">Occams<span>Advisory</span></span>
    </a>
    <span class="nav-badge">IEEPA Refund Program</span>
  </div>
</header>

<div class="page-bg">
<div class="wrap">

<?php if ($upload_ok): ?>

<div class="succ">
  <div class="succ-ring">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
      <polyline points="20 6 9 17 4 12"/>
    </svg>
  </div>
  <h2>Documents Received</h2>
  <p>Thank you. Your files have been uploaded securely and our team has been notified. We will review everything and be in touch within <strong>1–2 business days</strong> to confirm receipt and next steps.</p>
  <div class="succ-ref">✓ Reference: <?= htmlspecialchars($client_ref) ?></div>
</div>

<?php else: ?>

<div class="hero-bar">
  <!-- Left: branding -->
  <div class="hero-bar-left">
    <div class="eyebrow">Secure Document Submission</div>
    <h1>Submit Your <span class="go">Refund</span> <span class="gb">Documents</span></h1>
    <p class="hero-bar-sub">Upload your IEEPA tariff refund documents securely. Choose how you'd like to proceed.</p>
  </div>

  <!-- Right: mode cards -->
  <div class="hero-bar-right">
    <div class="mode-selector">

      <!-- Option A: Section by section -->
      <div class="mode-card" id="mode-sections" onclick="trySelectMode('sections')">
        <div class="mc-top">
          <div class="mc-icon mc-icon-sections">
            <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
              <rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/>
            </svg>
          </div>
          <div class="mc-body">
            <div class="mc-label">Upload by Section</div>
            <div class="mc-desc">Guided step-by-step across 6 sections.</div>
          </div>
          <div class="mc-radio" id="radio-sections"></div>
        </div>
        <div class="mc-tags">
          <span class="mc-tag mc-tag-blue">Guided</span>
          <span class="mc-tag mc-tag-green">Recommended</span>
        </div>
      </div>

      <!-- Option B: ZIP upload -->
      <div class="mode-card" id="mode-zip" onclick="trySelectMode('zip')">
        <div class="mc-top">
          <div class="mc-icon mc-icon-zip">
            <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/>
              <polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/>
            </svg>
          </div>
          <div class="mc-body">
            <div class="mc-label">Single ZIP Upload</div>
            <div class="mc-desc">Compress everything into one ZIP and upload at once.</div>
          </div>
          <div class="mc-radio" id="radio-zip"></div>
        </div>
        <div class="mc-tags">
          <span class="mc-tag mc-tag-orange">Faster</span>
          <span class="mc-tag mc-tag-orange">Single file</span>
        </div>
      </div>

    </div><!-- /mode-selector -->
  </div><!-- /hero-bar-right -->
</div><!-- /hero-bar -->

<?php if ($upload_err || $lead_id_err): ?>
<div class="errbr">
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
  </svg>
  <?= htmlspecialchars($lead_id_err ?: $upload_err) ?>
</div>
<?php endif; ?>

<?php if (!$lead_id_err): ?>

<!-- ══════════════════════════════════════════════════════════
     ZIP FLOW PANEL
     ══════════════════════════════════════════════════════════ -->
<div class="zip-panel" id="zip-panel">

  <!-- Client ref (same as sections flow) -->
  <div class="ref-row">
    <label for="<?= $TRP_API_ROOT ? 'zip_client_name_display' : 'zip_client_ref_vis' ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/>
      </svg>
      Company Name
    </label>
    <?php if ($TRP_API_ROOT): ?>
    <div class="ref-from-api">
      <input type="text" id="zip_client_name_display" readonly
        value="<?= htmlspecialchars($lead_name ?: '') ?>"
        placeholder="—"
        class="ref-display-only"
        aria-label="Client name (read-only)">
    </div>
    <?php else: ?>
    <span class="ref-hint">Provided by your Occams contact</span>
    <?php endif; ?>
  </div>

  <!-- Document checklist -->
  <div class="zip-checklist">
    <div class="zcl-header">
      <div class="zcl-header-left">
        <div class="zcl-header-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
            <polyline points="14 2 14 8 20 8"/>
            <line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
            <polyline points="10 9 9 9 8 9"/>
          </svg>
        </div>
        <div>
          <h3>Documents to include in your ZIP</h3>
          <p>Click any section to expand · <?= array_sum(array_map(fn($s)=>count(array_filter($s['docs'],fn($d)=>$d['req'])),$SECTIONS)) ?> required · <?= array_sum(array_map(fn($s)=>count(array_filter($s['docs'],fn($d)=>!$d['req'])),$SECTIONS)) ?> optional</p>
        </div>
      </div>
      <a href="assets/docs/IEEPA_Document_Checklist.pdf" download class="zcl-dl-btn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
          <polyline points="14 2 14 8 20 8"/>
          <path d="M12 11v10"/>
          <polyline points="9 18 12 21 15 18"/>
        </svg>
        Download PDF Checklist
      </a>
    </div>

    <div class="zcl-body">
    <?php foreach ($SECTIONS as $sec): ?>
    <div class="zcl-section" id="zcl-sec-<?= $sec['id'] ?>">
      <div class="zcl-sec-header" onclick="toggleZclSection('<?= $sec['id'] ?>')">
        <span class="zcl-sec-num"><?= $sec['num'] ?></span>
        <span class="zcl-sec-title"><?= htmlspecialchars($sec['title']) ?></span>
        <div class="zcl-sec-tags">
          <span class="tag tag-o" style="font-size:10px;padding:2px 8px;"><?= count(array_filter($sec['docs'],fn($d)=>$d['req'])) ?> req</span>
          <?php if ($c = count(array_filter($sec['docs'],fn($d)=>!$d['req']))): ?>
          <span class="tag tag-b" style="font-size:10px;padding:2px 8px;"><?= $c ?> opt</span>
          <?php endif; ?>
        </div>
        <svg class="zcl-sec-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <polyline points="9 18 15 12 9 6"/>
        </svg>
      </div>
      <div class="zcl-doc-list">
        <?php foreach ($sec['docs'] as $doc): ?>
        <div class="zcl-doc-row">
          <div class="zcl-doc-info">
            <div class="zcl-doc-name"><?= htmlspecialchars($doc['label']) ?></div>
            <div class="zcl-doc-desc"><?= htmlspecialchars($doc['desc']) ?></div>
          </div>
          <span class="zcl-badge <?= $doc['req'] ? 'zcl-badge-r' : 'zcl-badge-o' ?>">
            <?= $doc['req'] ? 'Required' : 'Optional' ?>
          </span>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endforeach; ?>
    </div>
  </div><!-- /zip-checklist -->

  <!-- Already uploaded ZIP (when API returns single_zip) -->
  <div id="zip-existing-wrap" class="zip-existing-wrap" style="display:none;">
    <div class="zip-existing-label">Already uploaded</div>
    <div id="zip-existing-list"></div>
  </div>

  <!-- ZIP drop zone -->
  <form id="frm-zip" method="POST" enctype="multipart/form-data" novalidate>
    <?php if ($TRP_API_ROOT): ?>
    <input type="hidden" id="zip_lead_id"    name="lead_id"    value="<?= htmlspecialchars($lead_id) ?>">
    <input type="hidden" id="zip_product_id" name="product_id" value="<?= htmlspecialchars($product_id) ?>">
    <input type="hidden" id="zip_client_ref" name="client_ref" value="<?= htmlspecialchars($client_ref_display) ?>">
    <?php endif; ?>

    <div class="zip-upload-card" id="zip-drop"
         ondragover="zipDzOver(event)" ondragleave="zipDzLeave()" ondrop="zipDzDrop(event)">
      <input type="file" id="zip-input" name="zip_file" accept=".zip" onchange="onZipFile(this)">
      <div class="zip-dz-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/>
          <polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/>
        </svg>
      </div>
      <div class="zip-dz-title" id="zip-dz-title">Drag your ZIP file here, or click to browse</div>
      <div class="zip-dz-sub">ZIP files only · Max <?= MAX_MB_ZIP ?>MB per file</div>
    </div>

    <div class="zip-file-info" id="zip-file-info">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <polyline points="20 6 9 17 4 12"/>
      </svg>
      <span id="zip-file-name">—</span>
      <button type="button" class="zip-file-remove" onclick="clearZip()" title="Remove">×</button>
    </div>

    <div class="zip-footer">
      <button type="button" class="zip-switch-link" onclick="switchToSections()">
        ← Switch to section-by-section upload
      </button>
      <button type="submit" class="btn-b submit" id="zip-sbtn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <polyline points="20 6 9 17 4 12"/>
        </svg>
        Submit ZIP
      </button>
    </div>
  </form>

</div><!-- /zip-panel -->

<!-- ══════════════════════════════════════════════════════════
     SECTIONS FLOW (original form, now wrapped)
     ══════════════════════════════════════════════════════════ -->
<div class="trp-main-content" id="sections-panel">
<form id="frm" method="POST" enctype="multipart/form-data" novalidate>
<?php if ($TRP_API_ROOT): ?>
<input type="hidden" id="lead_id" name="lead_id" value="<?= htmlspecialchars($lead_id) ?>">
<input type="hidden" id="lead_name" name="lead_name" value="<?= htmlspecialchars($lead_name) ?>">
<input type="hidden" id="product_id" name="product_id" value="<?= htmlspecialchars($product_id) ?>">
<?php endif; ?>

<div class="ref-row">
  <label for="<?= $TRP_API_ROOT ? 'client_name_display' : 'client_ref' ?>">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/>
    </svg>
     Company Name
  </label>
  <?php if ($TRP_API_ROOT): ?>
  <div class="ref-from-api">
    <input type="text" id="client_name_display" readonly
      value="<?= htmlspecialchars($lead_name ?: '') ?>"
      placeholder="—"
      class="ref-display-only"
      aria-label="Client name (read-only)">
    <input type="hidden" id="client_ref" name="client_ref" value="<?= htmlspecialchars($client_ref_display) ?>">
  </div>
  <?php else: ?>
  <input type="hidden" id="client_ref" name="client_ref" value="<?= htmlspecialchars($_POST['client_ref'] ?? $client_ref_display) ?>">
  
  <span class="ref-hint">Provided by your Occams contact</span>
  <?php endif; ?>
</div>
<?php if ($TRP_API_ROOT): ?>
<div id="ref-load-err" class="ref-load-err" style="display:none;" role="alert"></div>
<div id="uploads-load-err" class="uploads-load-err" style="display:none;" role="alert"></div>
<?php endif; ?>

<div class="layout">

  <!-- SIDEBAR NAV -->
  <div class="sidebar">
    <div class="sb-head">Sections</div>
    <?php foreach ($SECTIONS as $i => $s): ?>
    <button type="button" class="sb-btn <?= $i===0?'active':'' ?>"
      id="tab-<?= $s['id'] ?>" onclick="go('<?= $s['id'] ?>')">
      <span class="sn" id="sn-<?= $s['id'] ?>"><?= $s['num'] ?></span>
      <span><?= htmlspecialchars($s['title']) ?></span>
      <span class="sc" id="sc-<?= $s['id'] ?>"></span>
    </button>
    <?php endforeach; ?>
    <button type="button" class="sb-btn" id="tab-review" onclick="go('review')">
      <span class="sn">
        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
      </span>
      <span>Review &amp; Submit</span>
      <span class="sc" id="sc-review"></span>
    </button>
    <div class="sb-foot">
      <div class="sf-lbl">Required documents</div>
      <div class="sf-bar"><div class="sf-fill" id="sf"></div></div>
      <div class="sf-ct" id="sct">0 of <?= array_sum(array_map(fn($s)=>count(array_filter($s['docs'],fn($d)=>$d['req'])),$SECTIONS)) ?> uploaded</div>
    </div>
  </div>

  <!-- CONTENT PANELS -->
  <div>

  <?php foreach ($SECTIONS as $si => $s): ?>
  <div class="panel <?= $si===0?'active':'' ?>" id="panel-<?= $s['id'] ?>">

    <div class="ph">
      <div>
        <div class="ph-ey">Section <?= $s['num'] ?> of <?= count($SECTIONS) ?></div>
        <div class="ph-ti"><?= htmlspecialchars($s['title']) ?></div>
        <div class="ph-su"><?= htmlspecialchars($s['sub']) ?></div>
      </div>
      <div class="ph-tags">
        <span class="tag tag-o"><?= count(array_filter($s['docs'],fn($d)=>$d['req'])) ?> required</span>
        <?php if($c = count(array_filter($s['docs'],fn($d)=>!$d['req']))): ?>
        <span class="tag tag-b"><?= $c ?> optional</span>
        <?php endif; ?>
      </div>
    </div>

    <div class="dgrid">
    <?php foreach ($s['docs'] as $d): ?>
    <div class="dc <?= $d['req']?'':'opt' ?>" id="card-<?= $d['id'] ?>"
         data-sec="<?= $s['id'] ?>" data-req="<?= $d['req']?'1':'0' ?>">
      <div class="dc-h">
        <span class="dc-b <?= $d['req']?'b-r':'b-o' ?>"><?= $d['req']?'Required':'Optional' ?></span>
        <span class="dc-t"><?= htmlspecialchars($d['label']) ?></span>
      </div>
      <div class="dc-d"><?= htmlspecialchars($d['desc']) ?></div>
      <div class="dz" id="dz-<?= $d['id'] ?>"
           ondragover="dzo(event,'<?= $d['id'] ?>')" ondragleave="dzl('<?= $d['id'] ?>')" ondrop="dzd(event,'<?= $d['id'] ?>')">
        <input type="file" id="inp-<?= $d['id'] ?>"
          name="<?= $d['id'] ?><?= $d['multi']?'[]':'' ?>"
          <?= $d['multi']?'multiple':'' ?>
          accept=".pdf,.csv,.xlsx,.xls,.docx,.doc,.png,.jpg,.jpeg,.zip"
          onchange="onf(this,'<?= $d['id'] ?>')">
        <div class="dz-ic">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/>
          </svg>
        </div>
        <div class="dz-tx" id="dzt-<?= $d['id'] ?>">Click to browse<?= $d['multi']?' or drag files':'' ?></div>
        <div class="dz-hn"><?= htmlspecialchars($d['hint']) ?> · Max <?= MAX_MB ?>MB</div>
      </div>
      <div class="flist" id="fl-<?= $d['id'] ?>"></div>
    </div>
    <?php endforeach; ?>
    </div>

    <div class="pf">
      <?php if($si>0): ?>
      <button type="button" class="btn-g" onclick="go('<?= $SECTIONS[$si-1]['id'] ?>')">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
        <?= htmlspecialchars($SECTIONS[$si-1]['title']) ?>
      </button>
      <?php else: ?><span></span><?php endif; ?>
      <?php if($si < count($SECTIONS)-1): ?>
      <button type="button" class="btn-o" onclick="go('<?= $SECTIONS[$si+1]['id'] ?>')">
        <?= htmlspecialchars($SECTIONS[$si+1]['title']) ?>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
      </button>
      <?php else: ?>
      <button type="button" class="btn-b" onclick="go('review')">
        Review &amp; Submit
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
      </button>
      <?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>

  <!-- REVIEW PANEL -->
  <div class="panel" id="panel-review">
    <div class="ph">
      <div>
        <div class="ph-ey">Final Step</div>
        <div class="ph-ti">Review &amp; Submit</div>
        <div class="ph-su">Confirm your files are ready, then click Submit</div>
      </div>
    </div>
    <div class="rv-grid" id="rvg"></div>
    <div class="pf">
      <button type="button" class="btn-g" onclick="go('<?= end($SECTIONS)['id'] ?>')">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
        Back
      </button>
      <button type="submit" class="btn-b submit" id="sbtn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
        Submit Documents
      </button>
    </div>
    <p class="submit-note">Do not submit from multiple browser tabs simultaneously. Doing so may result in duplicate or incomplete submissions.</p>
  </div>

  </div><!-- /right col -->
</div><!-- /layout -->
</form>
</div><!-- /sections-panel -->

<?php endif; ?>
<?php endif; ?>
</div></div>

<script>
window.TRP_API_ROOT = <?= $TRP_API_ROOT ? json_encode(rtrim($TRP_API_ROOT, '/')) : 'null' ?>;
window.TRP_LEAD_ID = <?= json_encode((string)$lead_id) ?>;
window.TRP_PRODUCT_ID = <?= json_encode((string)$product_id) ?>;
window.TRP_CLIENT_REF_DEFAULT = <?= json_encode($client_ref_display) ?>;
window.TRP_MAX_BYTES_ZIP = <?= json_encode(defined('MAX_BYTES_ZIP') ? MAX_BYTES_ZIP : (30 * 1024 * 1024)) ?>;
window.TRP_MAX_MB_ZIP = <?= json_encode(defined('MAX_MB_ZIP') ? MAX_MB_ZIP : 30) ?>;
const DOCS = <?= json_encode(
  array_merge(...array_map(fn($s)=>
    array_map(fn($d)=>array_merge($d,['section'=>$s['id'],'secTitle'=>$s['title']]),
    $s['docs']),$SECTIONS))
) ?>;
const SIDS = <?= json_encode(array_map(fn($s)=>$s['id'],$SECTIONS)) ?>;
const TREQ = DOCS.filter(d=>d.req).length;
const fm = {}; // docId → string[] (new files selected in this session)
let existingUploads = {}; // docId → [{ file_name, url }] (already uploaded, from API)

// Fetch lead-folders from portal API; set company_folder as client_ref (hidden) and business_legal_name as client name (visible input)
function fetchLeadFolders(){
  if(!window.TRP_API_ROOT) return;
  var leadId = String(window.TRP_LEAD_ID || '').trim();
  var productId = String(window.TRP_PRODUCT_ID || '941').trim();
  if(!leadId) return;
//   var url = window.TRP_API_ROOT + '/lead-folders?lead_id=' + encodeURIComponent(leadId) + '&product_id=' + encodeURIComponent(productId);
var url = window.TRP_API_ROOT + '/lead-folders?lead_id=' + encodeURIComponent(leadId);
  fetch(url, { method: 'GET' })
    .then(function(r){ return r.json(); })
    .then(function(res){
      var companyFolder = '';
      var businessLegalName = '';
      if(res && res.data){
        var d = res.data;
        var item = Array.isArray(d) ? d[0] : d;
        if(item){
          if(item.company_folder) companyFolder = item.company_folder;
          if(item.business_legal_name != null && item.business_legal_name !== '') businessLegalName = item.business_legal_name;
        }
      }
      // Fallback: when business_legal_name is null/empty, show decoded company_folder so the field isn't blank
      var displayName = businessLegalName;
      if(!displayName) displayName = '';
      // client_ref = company_folder (hidden, for submission)
      var clientRefEl = document.getElementById('client_ref');
      if(clientRefEl && companyFolder) clientRefEl.value = companyFolder;
      // Visible input = client name (business_legal_name, or company_folder when null)
      var clientNameEl = document.getElementById('client_name_display');
      if(clientNameEl) clientNameEl.value = displayName;
      var leadNameEl = document.getElementById('lead_name');
      if(leadNameEl) leadNameEl.value = businessLegalName || displayName;
      // When client/lead details could not be loaded, show message in ref row
      var refLoadErr = document.getElementById('ref-load-err');
      if(refLoadErr) {
        if(!companyFolder) {
          refLoadErr.textContent = 'Unable to load client details. Please refresh the page. If this issue persists, contact support before proceeding.';
          refLoadErr.style.display = 'block';
        } else {
          refLoadErr.style.display = 'none';
        }
      }
    })
    .catch(function(){});
}
function fetchExistingUploads(){
  if(!window.TRP_API_ROOT||!window.TRP_LEAD_ID) return;
  var leadId = String(window.TRP_LEAD_ID || '').trim();
  if(!leadId) return;
  fetch(window.TRP_API_ROOT + '/trp/uploads?lead_id=' + encodeURIComponent(leadId), { method: 'GET' })
    .then(function(r){ return r.json(); })
    .then(function(res){
      var errEl = document.getElementById('uploads-load-err');
      if(errEl) {
        if(res && res.success && res.uploads && typeof res.uploads === 'object'){
          existingUploads = res.uploads;
          DOCS.forEach(function(d){ render(d.id); upcard(d.id); });
          uprog();
          errEl.style.display = 'none';
          renderZipExisting();
          if (!window._trpInitialModeSet) {
            window._trpInitialModeSet = true;
            var hasZip = (existingUploads['single_zip'] || []).length > 0;
            var hasSection = Object.keys(existingUploads).some(function(k) { return k !== 'single_zip' && (existingUploads[k] || []).length > 0; });
            if (hasSection) selectMode('sections');
            else if (hasZip) selectMode('zip');
            else selectMode('sections');
          }
        } else {
          errEl.textContent = 'Existing submissions could not be loaded. Your previously uploaded files are not affected, but may not be visible right now. Please refresh or contact support.';
          errEl.style.display = 'block';
        }
      } else if(res && res.success && res.uploads && typeof res.uploads === 'object'){
        existingUploads = res.uploads;
        DOCS.forEach(function(d){ render(d.id); upcard(d.id); });
        uprog();
        renderZipExisting();
        if (!window._trpInitialModeSet) {
          window._trpInitialModeSet = true;
          var hasZip = (existingUploads['single_zip'] || []).length > 0;
          var hasSection = Object.keys(existingUploads).some(function(k) { return k !== 'single_zip' && (existingUploads[k] || []).length > 0; });
          if (hasSection) selectMode('sections');
          else if (hasZip) selectMode('zip');
          else selectMode('sections');
        }
      }
    })
    .catch(function(){
      var errEl = document.getElementById('uploads-load-err');
      if(errEl) {
        errEl.textContent = 'Existing submissions could not be loaded. Your previously uploaded files are not affected, but may not be visible right now. Please refresh or contact support.';
        errEl.style.display = 'block';
      }
    });
}

function renderZipExisting() {
  var wrap = document.getElementById('zip-existing-wrap');
  var list = document.getElementById('zip-existing-list');
  if (!wrap || !list) return;
  var arr = (existingUploads && existingUploads['single_zip']) ? existingUploads['single_zip'] : [];
  if (arr.length === 0) {
    wrap.style.display = 'none';
    list.innerHTML = '';
    return;
  }
  wrap.style.display = 'block';
  list.innerHTML = arr.map(function(f) {
    var name = (f && f.file_name) ? f.file_name : '';
    var url = (f && f.url) ? f.url : '';
    var uid = (f && f.id) ? f.id : 0;
    if (!name) return '';
    var openLink = url ? '<a href="' + esc(url) + '" target="_blank" rel="noopener" class="flink" title="Open">↗</a>' : '';
    var delBtn = (window.TRP_API_ROOT && uid) ? ' <button type="button" class="frm frm-del" data-upload-id="' + uid + '" data-doc-id="single_zip" title="Remove">×</button>' : '';
    return '<div class="fi fi-existing" data-upload-id="' + uid + '"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg><span class="fn">' + esc(name) + '</span>' + openLink + delBtn + '</div>';
  }).join('');
}
if(window.TRP_API_ROOT){ fetchLeadFolders(); fetchExistingUploads(); }
document.addEventListener('click', function(e){
  var btn = e.target && e.target.closest && e.target.closest('.frm-del');
  if(!btn || !btn.dataset.uploadId || !btn.dataset.docId) return;
  e.preventDefault();
  delExisting(parseInt(btn.dataset.uploadId, 10), btn.dataset.docId);
});

function go(id){
  document.querySelectorAll('.panel').forEach(p=>p.classList.remove('active'));
  document.querySelectorAll('.sb-btn').forEach(b=>b.classList.remove('active'));
  document.getElementById('panel-'+id)?.classList.add('active');
  document.getElementById('tab-'+id)?.classList.add('active');
  if(id==='review') buildReview();
  window.scrollTo({top:0,behavior:'smooth'});
}

function onf(inp,id){
  const files=Array.from(inp.files); if(!files.length) return;
  if(!fm[id]) fm[id]=[];
  inp.hasAttribute('multiple')
    ? files.forEach(f=>{if(!fm[id].includes(f.name))fm[id].push(f.name)})
    : (fm[id]=[files[0].name]);
  render(id); upcard(id); uprog();
}
function dzo(e,id){e.preventDefault();document.getElementById('dz-'+id).classList.add('ov')}
function dzl(id){document.getElementById('dz-'+id).classList.remove('ov')}
function dzd(e,id){
  e.preventDefault();dzl(id);
  const inp=document.getElementById('inp-'+id);
  const dt=new DataTransfer();
  Array.from(e.dataTransfer.files).forEach(f=>dt.items.add(f));
  inp.files=dt.files; onf(inp,id);
}
function rmf(id,i){fm[id].splice(i,1);render(id);upcard(id);uprog()}

function render(id){
  const existing = existingUploads[id] || [];
  const ns = fm[id] || [];
  const existingHtml = existing.length ? '<div class="flabel">Already uploaded</div>' + existing.map(function(f){
    var name = (f && f.file_name) ? f.file_name : '';
    var url = (f && f.url) ? f.url : '';
    var uid = (f && f.id) ? f.id : 0;
    if(!name) return '';
    var openLink = url ? '<a href="'+esc(url)+'" target="_blank" rel="noopener" class="flink" title="Open">↗</a>' : '';
    var delBtn = (window.TRP_API_ROOT && uid) ? ' <button type="button" class="frm frm-del" data-upload-id="'+uid+'" data-doc-id="'+esc(id)+'" title="Remove">×</button>' : '';
    return '<div class="fi fi-existing" data-upload-id="'+uid+'"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg><span class="fn">'+esc(name)+'</span>'+openLink+delBtn+'</div>';
  }).join('') : '';
  const newHtml = ns.map(function(n,i){
    return '<div class="fi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg><span class="fn">'+esc(n)+'</span><button type="button" class="frm" onclick="rmf(\''+id+'\','+i+')">×</button></div>';
  }).join('');
  document.getElementById('fl-'+id).innerHTML = existingHtml + (existingHtml && newHtml ? '<div class="flabel">New files</div>' : '') + newHtml;
  document.getElementById('dzt-'+id).textContent = (existing.length + ns.length) ? 'Add more files' : 'Click to browse or drag files';
}

function delExisting(uploadId, docId){
  if(!window.TRP_API_ROOT||!window.TRP_LEAD_ID||!uploadId) return;
  var leadId = String(window.TRP_LEAD_ID || '').trim();
  if(!leadId) return;
  Swal.fire({
    title: 'Remove this file?',
    text: 'This will permanently delete the file from your submission. This action cannot be undone. You will need to re-upload if required.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#F06B25',
    cancelButtonColor: '#6b7280',
    confirmButtonText: 'Remove'
  }).then(function(result){
    if(!result.isConfirmed) return;
    fetch(window.TRP_API_ROOT + '/trp/upload/delete', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ upload_id: uploadId, lead_id: leadId })
    })
    .then(function(r){ return r.json(); })
    .then(function(res){
      if(res && res.success){
        fetchExistingUploads();
        Swal.fire({ icon: 'success', title: 'Removed', text: res.message || 'File removed successfully.', confirmButtonColor: '#0C84BC', timer: 2000, showConfirmButton: false });
      } else {
        Swal.fire({ icon: 'error', title: 'Error', text: (res && res.message) || 'File could not be removed. Please try again or contact support if the issue persists.', confirmButtonColor: '#0C84BC' });
      }
    })
    .catch(function(){
      Swal.fire({ icon: 'error', title: 'Error', text: 'Connection error. Your files were not affected. Please check your connection and try again.', confirmButtonColor: '#0C84BC' });
    });
  });
}

/** Delete one upload by ID (no UI). Returns Promise that resolves when delete succeeds or fails (resolves with { success }). */
function deleteUploadById(uploadId) {
  if (!window.TRP_API_ROOT || !window.TRP_LEAD_ID || !uploadId) return Promise.resolve({ success: false });
  var leadId = String(window.TRP_LEAD_ID || '').trim();
  if (!leadId) return Promise.resolve({ success: false });
  return fetch(window.TRP_API_ROOT + '/trp/upload/delete', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ upload_id: uploadId, lead_id: leadId })
  })
  .then(function(r) { return r.json(); })
  .then(function(res) { return { success: !!(res && res.success) }; })
  .catch(function() { return { success: false }; });
}

function upcard(id){
  const existing = (existingUploads[id]||[]).length;
  const ns = fm[id]||[];
  const has = existing + ns.length > 0;
  const card=document.getElementById('card-'+id);
  card.classList.toggle('has-f',has);
  card.classList.toggle('req-e',card.dataset.req==='1'&&!has);
  upsec(card.dataset.sec);
}

function upsec(sid){
  const docs=DOCS.filter(d=>d.section===sid);
  const req=docs.filter(d=>d.req);
  const allDone=req.every(d=>((existingUploads[d.id]||[]).length+(fm[d.id]||[]).length)>0);
  const anyDone=docs.some(d=>((existingUploads[d.id]||[]).length+(fm[d.id]||[]).length)>0);
  const sc=document.getElementById('sc-'+sid);
  const tab=document.getElementById('tab-'+sid);
  const sn=document.getElementById('sn-'+sid);
  if(allDone){
    sc.textContent='✓';sc.style.cssText='background:#22C55E;color:#fff';
    tab.classList.add('done');sn.style.cssText='background:#22C55E;color:#fff';
  } else {
    sc.textContent='';sc.style.cssText=anyDone?'background:var(--orange);color:#fff':'';
    tab.classList.remove('done');sn.style.cssText='';
  }
}

function uprog(){
  const done=DOCS.filter(d=>d.req&&((existingUploads[d.id]||[]).length+(fm[d.id]||[]).length)>0).length;
  const pct=TREQ>0?Math.round(done/TREQ*100):0;
  document.getElementById('sf').style.width=pct+'%';
  document.getElementById('sct').textContent=`${done} of ${TREQ} uploaded`;
}

function buildReview(){
  document.getElementById('rvg').innerHTML=DOCS.map(d=>{
    const existing = (existingUploads[d.id]||[]).length;
    const ns = fm[d.id]||[];
    const total = existing + ns.length;
    const has = total > 0;
    const cls=has?'ok':d.req?'wn':'sk';
    const st=has
      ?`<div class="rv-st ok">✓ ${total} file${total>1?'s':''} ready${existing?` (${existing} already uploaded)`:''}</div>`
      :d.req?`<div class="rv-st wn">⚠ Not yet uploaded</div>`
      :`<div class="rv-st sk">Skipped (optional)</div>`;
    return `<div class="rvc ${cls}"><div class="rv-sec">${esc(d.secTitle)}</div><div class="rv-nm">${esc(d.label.split('(')[0].trim())}</div>${st}</div>`;
  }).join('');
}

/** Perform section form upload (disable button, POST, handle response). Call after any replace deletes. */
function doSectionSubmit(ref) {
  const sb = document.getElementById('sbtn');
  const form = document.getElementById('frm');
  if (!form || !sb) return;
  sb.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/></svg> Uploading…';
  sb.disabled = true;
  const fd = new FormData(form);
  fetch(window.TRP_API_ROOT + '/trp/upload', { method: 'POST', body: fd })
    .then(function(r) { return r.text().then(function(text) { var data; try { data = text ? JSON.parse(text) : {}; } catch(e) { return { ok: false, data: { success: false, message: 'Invalid response from server.' } }; } return { ok: r.ok, data: data }; }); })
    .then(function(_ref) { var ok = _ref.ok, data = _ref.data;
      if (ok && data.success === true && data.files && data.files.length > 0) {
        const wrap = document.querySelector('.wrap');
        wrap.innerHTML = '<div class="succ"><div class="succ-ring"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></div><h2>Documents Received</h2><p>Your documents have been submitted successfully. Our team will review your submission and respond within <strong>1–2 business days</strong>.</p><div class="succ-ref">✓ ' + esc(data.client_ref || ref) + '</div><p class="succ-more"><a href="javascript:location.reload()">Upload more documents</a> or <a href="javascript:location.reload()">switch to ZIP upload</a>.</p></div>';
        window.scrollTo({ top: 0, behavior: 'smooth' });
      } else {
        const msg = (data && data.message) || 'Upload failed. No files were submitted. Please try again or contact support if the issue persists.';
        var errEl = document.querySelector('.errbr');
        if (!errEl) { errEl = document.createElement('div'); errEl.className = 'errbr'; document.querySelector('.ref-row')?.insertAdjacentElement('beforebegin', errEl); }
        errEl.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg> ' + esc(msg);
        sb.disabled = false;
        sb.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> Submit Documents';
      }
    })
    .catch(function() {
      sb.disabled = false;
      sb.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> Submit Documents';
      Swal.fire({ icon: 'error', title: 'Connection error', text: 'Your files were not affected. Please check your connection and try again.', confirmButtonColor: '#0C84BC' });
    });
}

document.getElementById('frm')?.addEventListener('submit',async function(e){
  const ref=document.getElementById('client_ref').value.trim();
  if(!ref){e.preventDefault();Swal.fire({icon:'warning',title:'Required',text:'Client reference could not be loaded. Please refresh the page to continue. If this persists, contact support.',confirmButtonColor:'#0C84BC'});document.getElementById('client_name_display')?.focus();return}
  var totalFiles = DOCS.reduce(function(s,d){ return s + (existingUploads[d.id]||[]).length + (fm[d.id]||[]).length; }, 0);
  if(totalFiles === 0){
    e.preventDefault();
    Swal.fire({ icon: 'warning', title: 'No files to upload', text: 'No documents selected. Please attach at least one file before submitting.', confirmButtonColor: '#0C84BC' });
    return;
  }
  var replaceDocIds = DOCS.filter(function(d){ return (existingUploads[d.id]||[]).length > 0 && (fm[d.id]||[]).length > 0; });
  if (replaceDocIds.length > 0 && window.TRP_API_ROOT) {
    e.preventDefault();
    var labels = replaceDocIds.map(function(d){ return d.label.split('(')[0].trim(); }).join(', ');
    Swal.fire({
      icon: 'warning',
      title: 'Replace existing files?',
      text: 'The following documents will be permanently replaced: ' + labels + '. Your previous submission(s) will be deleted and cannot be recovered. Do you want to continue?',
      showCancelButton: true,
      confirmButtonText: 'Confirm & Replace',
      cancelButtonText: 'Cancel',
      confirmButtonColor: '#F06B25',
      cancelButtonColor: '#6b7280'
    }).then(function(result) {
      if (!result.isConfirmed) return;
      var toDelete = [];
      replaceDocIds.forEach(function(d) { (existingUploads[d.id]||[]).forEach(function(f) { if (f.id) toDelete.push(f.id); }); });
      Promise.all(toDelete.map(function(id) { return deleteUploadById(id); }))
        .then(function(results) {
          var failed = results.filter(function(r) { return !r.success; }).length;
          if (failed > 0) {
            Swal.fire({ icon: 'error', title: 'Error', text: 'One or more existing files could not be removed. No new files were uploaded. Please try again or contact support if this continues.', confirmButtonColor: '#0C84BC' });
            return;
          }
          fetchExistingUploads();
          doSectionSubmit(ref);
        })
        .catch(function() {
          Swal.fire({ icon: 'error', title: 'Error', text: 'Connection error. Your files were not affected. Please check your connection and try again.', confirmButtonColor: '#0C84BC' });
        });
    });
    return;
  }
  const miss=DOCS.filter(d=>d.req&&((existingUploads[d.id]||[]).length+(fm[d.id]||[]).length)===0);
  if(miss.length){
    e.preventDefault();
    const result=await Swal.fire({
      icon:'warning',
      title:'Required Documents Missing',
      html:'<p>'+miss.length+' required file'+(miss.length>1?'s have':' has')+' not been uploaded:</p><ul style="text-align:left;margin:12px 0;padding-left:20px;">'+miss.map(d=>'<li>'+esc(d.label)+'</li>').join('')+'</ul><p>Submitting without these documents may delay your application or result in an incomplete review. Are you sure you want to proceed?</p>',
      showCancelButton:true,
      confirmButtonText:'Proceed without required documents',
      cancelButtonText:'Go back and add files',
      confirmButtonColor:'#F06B25',
      cancelButtonColor:'#6b7280'
    });
    if(!result.isConfirmed)return;
    if(window.TRP_API_ROOT){
      doSectionSubmit(ref);
      return;
    }
    document.getElementById('frm').submit();
    return;
  }
  if(window.TRP_API_ROOT){
    e.preventDefault();
    doSectionSubmit(ref);
    return;
  }
  const sb=document.getElementById('sbtn');
  sb.innerHTML='<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/></svg> Uploading…';
  sb.disabled=true;
});

function esc(s){return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;')}

DOCS.forEach(d=>upcard(d.id)); uprog();

// ── MODE SELECTOR ─────────────────────────────────────────────
let currentMode = null; // 'sections' | 'zip'
let zipFileSelected = false;
/** Set true when user has successfully uploaded a ZIP this session. */
let zipUploadSuccess = false;

function selectMode(mode) {
  currentMode = mode;
  document.getElementById('mode-sections').classList.toggle('selected', mode === 'sections');
  document.getElementById('mode-zip').classList.toggle('selected', mode === 'zip');
  document.getElementById('radio-sections').style.cssText = mode === 'sections'
    ? 'background:var(--trp-orange);border-color:var(--trp-orange)' : '';
  document.getElementById('radio-zip').style.cssText = mode === 'zip'
    ? 'background:var(--trp-orange);border-color:var(--trp-orange)' : '';

  const zipPanel      = document.getElementById('zip-panel');
  const sectionsPanel = document.getElementById('sections-panel');

  if (mode === 'zip') {
    zipPanel.classList.add('visible');
    sectionsPanel.classList.remove('visible');
    renderZipExisting();
    // sync client ref from sections form into ZIP form
    const ref = document.getElementById('client_ref')?.value || '';
    const zipRef = document.getElementById('zip_client_ref');
    if (zipRef && ref) zipRef.value = ref;
    // sync displayed name
    const name = document.getElementById('client_name_display')?.value || '';
    const zipName = document.getElementById('zip_client_name_display');
    if (zipName) zipName.value = name;
  } else {
    sectionsPanel.classList.add('visible');
    zipPanel.classList.remove('visible');
  }
  // Expand first checklist section by default when opening ZIP panel
  if (mode === 'zip') {
    const first = document.querySelector('.zcl-section');
    if (first && !first.classList.contains('open')) first.classList.add('open');
  }
}

// ── SWITCH BACK from ZIP → Sections ──────────────────────────
function switchToSections() {
  if (zipFileSelected) {
    Swal.fire({
      icon: 'warning',
      title: 'Switch to section upload?',
      text: 'Your selected ZIP file will be removed and not uploaded. You can switch back to ZIP upload at any time.',
      showCancelButton: true,
      confirmButtonText: 'Yes, switch',
      cancelButtonText: 'Stay in ZIP mode',
      confirmButtonColor: '#F06B25',
      cancelButtonColor: '#6b7280'
    }).then(function(result) {
      if (result.isConfirmed) { clearZip(); selectMode('sections'); }
    });
  } else {
    selectMode('sections');
  }
}

/** Show confirmations when switching mode; then call selectMode. */
function trySelectMode(mode) {
  if (mode === 'sections') {
    if (zipFileSelected) {
      Swal.fire({
        icon: 'warning',
        title: 'Switch to section upload?',
        text: 'Your selected ZIP file will be discarded. Individual documents can then be uploaded by section.',
        showCancelButton: true,
        confirmButtonText: 'Switch to Section Upload',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#F06B25',
        cancelButtonColor: '#6b7280'
      }).then(function(r) {
        if (r.isConfirmed) { clearZip(); selectMode('sections'); }
      });
      return;
    }
    if (zipUploadSuccess) {
      Swal.fire({
        icon: 'info',
        title: 'Switch to section upload?',
        text: 'You have already submitted a ZIP file. Adding section documents will not affect or replace that submission. Both will be available for review.',
        confirmButtonText: 'Continue',
        confirmButtonColor: '#F06B25'
      }).then(function(r) {
        if (r.isConfirmed) { zipUploadSuccess = false; selectMode('sections'); }
      });
      return;
    }
    var existingZip = (existingUploads && existingUploads['single_zip']) ? existingUploads['single_zip'] : [];
    if (existingZip.length > 0) {
      Swal.fire({
        icon: 'warning',
        title: 'Switch to section upload?',
        text: 'Switching to section upload will delete your previously submitted ZIP file. This cannot be undone. Do you want to delete the ZIP and continue with section upload?',
        showCancelButton: true,
        confirmButtonText: 'Delete ZIP & Switch to Section Upload',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#F06B25',
        cancelButtonColor: '#6b7280'
      }).then(function(r) {
        if (!r.isConfirmed) return;
        Promise.all(existingZip.map(function(f) { return deleteUploadById(f.id); }))
          .then(function(results) {
            var failed = results.filter(function(x) { return !x.success; }).length;
            if (failed > 0) {
              Swal.fire({ icon: 'error', title: 'Error', text: 'ZIP could not be removed. Please try again or contact support if the issue persists.', confirmButtonColor: '#0C84BC' });
              return;
            }
            fetchExistingUploads();
            selectMode('sections');
          })
          .catch(function() {
            Swal.fire({ icon: 'error', title: 'Error', text: 'Connection error. Your files were not affected. Please check your connection and try again.', confirmButtonColor: '#0C84BC' });
          });
      });
      return;
    }
    selectMode('sections');
    return;
  }
  if (mode === 'zip') {
    var hasSectionFiles = Object.keys(fm || {}).some(function(id) { return (fm[id] || []).length > 0; });
    if (hasSectionFiles) {
      Swal.fire({
        icon: 'warning',
        title: 'Switch to ZIP upload?',
        text: 'Your selected section documents will be discarded and will not be submitted. Only the ZIP file will be uploaded.',
        showCancelButton: true,
        confirmButtonText: 'Switch to ZIP Upload',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#F06B25',
        cancelButtonColor: '#6b7280'
      }).then(function(r) {
        if (r.isConfirmed) selectMode('zip');
      });
      return;
    }
    var hasSectionUploads = Object.keys(existingUploads || {}).some(function(k) {
      return k !== 'single_zip' && (existingUploads[k] || []).length > 0;
    });
    if (hasSectionUploads) {
      selectMode('zip');
      return;
    }
    selectMode('zip');
  }
}

// ── CHECKLIST ACCORDION ───────────────────────────────────────
function toggleZclSection(id) {
  const el = document.getElementById('zcl-sec-' + id);
  if (el) el.classList.toggle('open');
}

// ── ZIP FILE HANDLING ─────────────────────────────────────────
function onZipFile(input) {
  const file = input.files[0];
  if (!file) return;
  if (!file.name.toLowerCase().endsWith('.zip')) {
    Swal.fire({ icon: 'error', title: 'Invalid file type', text: 'Only .zip files are accepted. Please compress your documents into a ZIP file and try again.', confirmButtonColor: '#0C84BC' });
    input.value = '';
    return;
  }
  if (file.size > window.TRP_MAX_BYTES_ZIP) {
    Swal.fire({ icon: 'error', title: 'File too large', text: 'The maximum allowed ZIP size is ' + window.TRP_MAX_MB_ZIP + ' MB. Please reduce the file size or use section-by-section upload for large document sets.', confirmButtonColor: '#0C84BC' });
    input.value = '';
    return;
  }
  zipFileSelected = true;
  document.getElementById('zip-file-name').textContent = file.name;
  document.getElementById('zip-file-info').classList.add('show');
  document.getElementById('zip-drop').classList.add('zip-ready');
  document.getElementById('zip-dz-title').textContent = 'ZIP file selected — ready to submit';
}

function clearZip() {
  zipFileSelected = false;
  const input = document.getElementById('zip-input');
  if (input) input.value = '';
  document.getElementById('zip-file-name').textContent = '—';
  document.getElementById('zip-file-info').classList.remove('show');
  document.getElementById('zip-drop').classList.remove('zip-ready');
  document.getElementById('zip-dz-title').textContent = 'Drag your ZIP file here, or click to browse';
}

function zipDzOver(e)  { e.preventDefault(); document.getElementById('zip-drop').classList.add('ov'); }
function zipDzLeave()  { document.getElementById('zip-drop').classList.remove('ov'); }
function zipDzDrop(e)  {
  e.preventDefault(); zipDzLeave();
  const dt = new DataTransfer();
  Array.from(e.dataTransfer.files).forEach(f => dt.items.add(f));
  const input = document.getElementById('zip-input');
  input.files = dt.files;
  onZipFile(input);
}

// ── ZIP FORM SUBMIT ───────────────────────────────────────────
document.getElementById('frm-zip')?.addEventListener('submit', async function(e) {
  e.preventDefault();
  const ref = document.getElementById('zip_client_ref')?.value.trim()
            || document.getElementById('client_ref')?.value.trim() || '';
  if (!ref) {
    Swal.fire({ icon: 'warning', title: 'Required', text: 'Client reference could not be loaded. Please refresh the page. If the problem continues, contact support before submitting.', confirmButtonColor: '#0C84BC' });
    return;
  }
  if (!zipFileSelected) {
    Swal.fire({ icon: 'warning', title: 'No ZIP selected', text: 'Please select a ZIP file before submitting.', confirmButtonColor: '#0C84BC' });
    return;
  }
  var existingZip = (existingUploads && existingUploads['single_zip']) ? existingUploads['single_zip'] : [];
  if (existingZip.length > 0) {
    Swal.fire({
      icon: 'warning',
      title: 'Replace existing ZIP?',
      text: 'A ZIP file has already been submitted for this client. Uploading a new ZIP will permanently replace the existing submission.',
      showCancelButton: true,
      confirmButtonText: 'Replace Existing ZIP',
      cancelButtonText: 'Cancel',
      confirmButtonColor: '#F06B25',
      cancelButtonColor: '#6b7280'
    }).then(function(result) {
      if (result.isConfirmed) {
        var leadId = String(window.TRP_LEAD_ID || '').trim();
        Promise.all(existingZip.map(function(f) { return deleteUploadById(f.id); }))
          .then(function(results) {
            var failed = results.filter(function(r) { return !r.success; }).length;
            if (failed > 0) {
            Swal.fire({ icon: 'error', title: 'Error', text: 'One or more existing files could not be removed. No new files were uploaded. Please try again or contact support if this continues.', confirmButtonColor: '#0C84BC' });
              return;
            }
            fetchExistingUploads();
            doZipSubmit();
          })
          .catch(function() {
            Swal.fire({ icon: 'error', title: 'Error', text: 'Connection error. Your files were not affected. Please check your connection and try again.', confirmButtonColor: '#0C84BC' });
          });
      }
    });
    return;
  }
  doZipSubmit();
});

function doZipSubmit() {
  const form = document.getElementById('frm-zip');
  const ref = document.getElementById('zip_client_ref')?.value.trim() || document.getElementById('client_ref')?.value.trim() || '';
  const sb = document.getElementById('zip-sbtn');
  sb.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/></svg> Uploading…';
  sb.disabled = true;
  var zipDrop = document.getElementById('zip-drop');
  var zipFileInfo = document.getElementById('zip-file-info');
  var zipInput = document.getElementById('zip-input');
  if (zipDrop) { zipDrop.classList.remove('zip-ready', 'ov'); zipDrop.classList.add('zip-uploading'); }
  if (zipFileInfo) zipFileInfo.classList.remove('show');
  if (zipInput) zipInput.setAttribute('aria-disabled', 'true');

  if (window.TRP_API_ROOT) {
    const fd = new FormData(form);
    fetch(window.TRP_API_ROOT + '/trp/upload', { method: 'POST', body: fd })
      .then(r => r.text().then(text => {
        let data; try { data = text ? JSON.parse(text) : {}; } catch(err) { data = { success: false, message: 'Invalid response.' }; }
        return { ok: r.ok, data };
      }))
      .then(({ ok, data }) => {
        if (ok && data.success) {
          zipUploadSuccess = true;
          document.querySelector('.wrap').innerHTML = '<div class="succ"><div class="succ-ring"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></div><h2>ZIP Received</h2><p>Your ZIP file has been submitted successfully. Our team will review the contents and respond within <strong>1–2 business days</strong>.</p><div class="succ-ref">✓ ' + esc(data.client_ref || ref) + '</div><p class="succ-more"><a href="javascript:location.reload()">Upload more documents</a> or <a href="javascript:location.reload()">switch to section upload</a>.</p></div>';
          window.scrollTo({ top: 0, behavior: 'smooth' });
        } else {
          Swal.fire({ icon: 'error', title: 'Upload failed', text: (data && data.message) || 'Upload failed. Your documents were not submitted. Please try again. If this issue continues, contact support with your reference number: ' + (ref || '—') + '.', confirmButtonColor: '#0C84BC' });
          sb.disabled = false;
          sb.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> Submit ZIP';
          if (zipDrop) { zipDrop.classList.remove('zip-uploading'); zipDrop.classList.add('zip-ready'); }
          if (zipFileInfo) zipFileInfo.classList.add('show');
          if (zipInput) zipInput.removeAttribute('aria-disabled');
        }
      })
      .catch(() => {
        Swal.fire({ icon: 'error', title: 'Connection error', text: 'Your documents were not submitted. Please check your connection and try again.', confirmButtonColor: '#0C84BC' });
        sb.disabled = false;
        sb.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> Submit ZIP';
        if (zipDrop) { zipDrop.classList.remove('zip-uploading'); zipDrop.classList.add('zip-ready'); }
        if (zipFileInfo) zipFileInfo.classList.add('show');
        if (zipInput) zipInput.removeAttribute('aria-disabled');
      });
  } else {
    form.action = '';
    form.submit();
  }
}

// Sync client_ref into ZIP hidden field whenever it changes (API mode sets it async)
const _origFetchLeadFolders = typeof fetchLeadFolders === 'function' ? fetchLeadFolders : null;
if (_origFetchLeadFolders) {
  const _observer = new MutationObserver(() => {
    const ref  = document.getElementById('client_ref')?.value || '';
    const name = document.getElementById('client_name_display')?.value || '';
    const zr   = document.getElementById('zip_client_ref');
    const zn   = document.getElementById('zip_client_name_display');
    if (zr && ref)  zr.value = ref;
    if (zn && name) zn.value = name;
  });
  const refEl = document.getElementById('client_ref');
  if (refEl) _observer.observe(refEl, { attributes: true, attributeFilter: ['value'] });
}
selectMode('sections');
</script>
</div><!-- .trp-doc-upload -->
</body>
</html>
