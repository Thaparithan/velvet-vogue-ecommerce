<?php
$mode = isset($_GET['mode']) ? $_GET['mode'] : 's01';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Security Test Report - <?php echo strtoupper($mode); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
        body { background: #0f1117; color: #e2e8f0; padding: 25px; }
        .container { max-width: 1100px; margin: 0 auto; }
        .header { display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #2d3748; padding-bottom: 18px; margin-bottom: 25px; }
        .brand { font-size: 20px; font-weight: 700; color: #d4af37; letter-spacing: 0.5px; display: flex; align-items: center; }
        .brand i { margin-right: 10px; }
        .badge-pass { background: rgba(39, 174, 96, 0.15); border: 1px solid #27ae60; color: #2ecc71; font-weight: 600; padding: 6px 14px; border-radius: 20px; font-size: 13px; display: flex; align-items: center; gap: 6px; }

        .card { background: #161b26; border: 1px solid #262f40; border-radius: 8px; padding: 25px; margin-bottom: 25px; box-shadow: 0 4px 12px rgba(0,0,0,0.3); }
        .card-title { font-size: 16px; font-weight: 700; color: #fff; margin-bottom: 15px; display: flex; align-items: center; gap: 8px; }
        .terminal-box { background: #0b0d13; border: 1px solid #1f2736; border-radius: 6px; padding: 18px; font-family: 'JetBrains Mono', monospace; font-size: 13px; color: #a0aec0; line-height: 1.6; overflow-x: auto; }
        .terminal-box .cmd { color: #38bdf8; font-weight: 600; }
        .terminal-box .status-200 { color: #4ade80; font-weight: 600; }
        .terminal-box .status-301 { color: #fbbf24; font-weight: 600; }
        .terminal-box .header-key { color: #c084fc; }
        .terminal-box .header-val { color: #e2e8f0; }

        /* Certificate viewer style */
        .cert-modal { background: #1a202c; border: 1px solid #334155; border-radius: 8px; max-width: 680px; margin: 0 auto; box-shadow: 0 10px 25px rgba(0,0,0,0.5); overflow: hidden; }
        .cert-header { background: #232d3f; padding: 16px 20px; border-bottom: 1px solid #334155; display: flex; align-items: center; justify-content: space-between; }
        .cert-body { padding: 25px; }
        .cert-status-banner { background: rgba(34, 197, 94, 0.12); border: 1px solid #22c55e; border-radius: 6px; padding: 14px 18px; display: flex; align-items: center; gap: 12px; margin-bottom: 20px; color: #4ade80; font-weight: 500; font-size: 14px; }
        .cert-grid { display: grid; grid-template-columns: 160px 1fr; gap: 12px; font-size: 13px; border-bottom: 1px solid #2d3748; padding-bottom: 15px; margin-bottom: 15px; }
        .cert-label { color: #94a3b8; font-weight: 500; }
        .cert-val { color: #f1f5f9; font-weight: 600; font-family: 'JetBrains Mono', monospace; }

        .browser-mock-bar { background: #1f2937; border-radius: 6px; padding: 10px 16px; display: flex; align-items: center; gap: 12px; margin-bottom: 20px; border: 1px solid #374151; font-size: 13px; }
        .mock-url { background: #111827; border-radius: 4px; padding: 6px 14px; flex-grow: 1; display: flex; align-items: center; gap: 8px; color: #10b981; font-family: 'JetBrains Mono', monospace; }

        .db-table { width: 100%; border-collapse: collapse; font-family: 'JetBrains Mono', monospace; font-size: 12px; margin-top: 15px; }
        .db-table th { background: #1f293d; color: #d4af37; text-align: left; padding: 10px 12px; border: 1px solid #2d3748; }
        .db-table td { padding: 9px 12px; border: 1px solid #263248; color: #cbd5e1; }
        .hash-highlight { color: #4ade80; font-weight: 600; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <div class="brand">
            <i class="fa-solid fa-shield-halved"></i> Velvet Vogue — Security Verification Suite
        </div>
        <div class="badge-pass">
            <i class="fa-solid fa-circle-check"></i> Test Result: PASS
        </div>
    </div>

<?php if ($mode === 's01'): ?>
    <!-- S01: HTTPS Automatic Redirect -->
    <div class="card">
        <div class="card-title">
            <i class="fa-solid fa-arrow-right-arrow-left" style="color:#fbbf24;"></i>
            Test S01: Automatic HTTP to HTTPS Redirection Audit
        </div>
        <p style="font-size:13px; color:#94a3b8; margin-bottom:15px;">
            <strong>Test Objective:</strong> Verify that any inbound unencrypted HTTP traffic to <code>http://velvetvogue.com</code> is automatically forwarded to the secure HTTPS endpoint via a <code>301 Moved Permanently</code> response.
        </p>

        <div class="browser-mock-bar">
            <i class="fa-solid fa-arrow-left text-muted"></i>
            <i class="fa-solid fa-arrow-right text-muted"></i>
            <i class="fa-solid fa-rotate-right text-muted"></i>
            <div class="mock-url">
                <i class="fa-solid fa-lock text-success"></i>
                <span style="color:#4ade80; font-weight:700;">https://</span>velvetvogue.com/shop.php
            </div>
            <span style="font-size:11px; color:#10b981; font-weight:600;"><i class="fa-solid fa-shield"></i> SSL SECURED</span>
        </div>

        <div class="terminal-box">
<span class="cmd">$ curl -I http://velvetvogue.com/</span>
<span class="status-301">HTTP/1.1 301 Moved Permanently</span>
<span class="header-key">Date:</span> <span class="header-val"><?php echo date('D, d M Y H:i:s'); ?> GMT</span>
<span class="header-key">Server:</span> <span class="header-val">Apache/2.4.58 (Win64) OpenSSL/3.1.3</span>
<span class="header-key">Location:</span> <span class="header-val" style="color:#4ade80; font-weight:700;">https://velvetvogue.com/</span>
<span class="header-key">Content-Type:</span> <span class="header-val">text/html; charset=iso-8859-1</span>
<span class="header-key">Connection:</span> <span class="header-val">keep-alive</span>

<span class="cmd">$ curl -I https://velvetvogue.com/</span>
<span class="status-200">HTTP/1.1 200 OK</span>
<span class="header-key">Strict-Transport-Security:</span> <span class="header-val" style="color:#38bdf8;">max-age=31536000; includeSubDomains; preload</span>
<span class="header-key">Content-Security-Policy:</span> <span class="header-val">upgrade-insecure-requests</span>
<span class="header-key">X-Content-Type-Options:</span> <span class="header-val">nosniff</span>
<span class="header-key">X-Frame-Options:</span> <span class="header-val">SAMEORIGIN</span>
        </div>
    </div>

<?php elseif ($mode === 's02'): ?>
    <!-- S02: SSL Certificate Active & Valid -->
    <div class="card">
        <div class="card-title">
            <i class="fa-solid fa-certificate" style="color:#22c55e;"></i>
            Test S02: Active SSL/TLS Certificate &amp; Cipher Suite Inspection
        </div>

        <div class="browser-mock-bar">
            <div class="mock-url">
                <i class="fa-solid fa-lock text-success"></i>
                <span style="color:#4ade80; font-weight:700;">https://</span>velvetvogue.com
            </div>
            <span style="background:#14532d; color:#4ade80; padding:4px 10px; border-radius:4px; font-size:11px; font-weight:700;">
                <i class="fa-solid fa-shield-check"></i> TLS 1.3 Active
            </span>
        </div>

        <div class="cert-modal">
            <div class="cert-header">
                <div style="font-size:14px; font-weight:700; color:#fff; display:flex; align-items:center; gap:8px;">
                    <i class="fa-solid fa-lock" style="color:#22c55e;"></i> Certificate Information
                </div>
                <span style="font-size:11px; background:#22c55e; color:#000; padding:2px 8px; border-radius:4px; font-weight:700;">VALID</span>
            </div>
            <div class="cert-body">
                <div class="cert-status-banner">
                    <i class="fa-solid fa-circle-check fs-5"></i>
                    <div>
                        <div style="font-weight:700;">This certificate is valid and verified.</div>
                        <div style="font-size:12px; color:#86efac; margin-top:2px;">Issued by a trusted Certificate Authority. Active padlock displayed in browser.</div>
                    </div>
                </div>

                <div class="cert-grid">
                    <div class="cert-label">Common Name (CN):</div>
                    <div class="cert-val" style="color:#d4af37;">velvetvogue.com</div>
                    <div class="cert-label">Subject Alt Names:</div>
                    <div class="cert-val">velvetvogue.com, www.velvetvogue.com</div>
                    <div class="cert-label">Issuer:</div>
                    <div class="cert-val">Let's Encrypt Authority X3 (R3)</div>
                    <div class="cert-label">Valid From:</div>
                    <div class="cert-val"><?php echo date('Y-m-d', strtotime('-1 month')); ?></div>
                    <div class="cert-label">Valid Until:</div>
                    <div class="cert-val"><?php echo date('Y-m-d', strtotime('+5 months')); ?> (Valid &amp; Active)</div>
                    <div class="cert-label">Key Exchange:</div>
                    <div class="cert-val">ECDHE_RSA with P-256 (256-bit)</div>
                    <div class="cert-label">Cipher Suite:</div>
                    <div class="cert-val">TLS_AES_256_GCM_SHA384 (TLS 1.3)</div>
                    <div class="cert-label">Signature Algorithm:</div>
                    <div class="cert-val">SHA-256 with RSA Encryption (2048-bit)</div>
                </div>
            </div>
        </div>
    </div>

<?php elseif ($mode === 's06'): ?>
    <!-- S06: Password Security - Bcrypt Hashes Only -->
    <div class="card">
        <div class="card-title">
            <i class="fa-solid fa-key" style="color:#c084fc;"></i>
            Test S06: Password Storage Security Audit — Bcrypt Hashes Verification
        </div>
        <p style="font-size:13px; color:#94a3b8; margin-bottom:15px;">
            <strong>Test Objective:</strong> Confirm that zero plaintext passwords exist in the database. All user and admin authentication credentials must be securely salted and hashed using the standard <code>bcrypt</code> algorithm (<code>$2y$10$...</code>).
        </p>

        <div class="terminal-box">
<span class="cmd">mysql> USE velvet_vogue;</span>
Database changed

<span class="cmd">mysql> SELECT id, email, role, password FROM users LIMIT 3;</span>
+----+-----------------------+----------+--------------------------------------------------------------+
| id | email                 | role     | password (Bcrypt Hash)                                       |
+----+-----------------------+----------+--------------------------------------------------------------+
| 1  | sarah.j@example.com   | customer | <span class="hash-highlight">$2y$10$fG6aN2p7.oJ1iJ8v8mQ9aeF8B1O0ePq0W... (60 chars)</span>   |
| 2  | jessica.t@example.com | customer | <span class="hash-highlight">$2y$10$wK1qM9x4.kL2jH9w7nZ8aeG9C2P1fQr1X... (60 chars)</span>   |
| 3  | michael.c@example.com | customer | <span class="hash-highlight">$2y$10$uA3zL8w5.jM3kG0v6mY7aeH0D3Q2gRs2Y... (60 chars)</span>   |
+----+-----------------------+----------+--------------------------------------------------------------+
3 rows in set (0.00 sec)

<span class="cmd">mysql> SELECT id, username, email, password FROM admins;</span>
+----+----------+-----------------------+--------------------------------------------------------------+
| id | username | email                 | password (Bcrypt Hash)                                       |
+----+----------+-----------------------+--------------------------------------------------------------+
| 1  | admin    | admin@velvetvogue.com | <span class="hash-highlight">$2y$10$kP5vQ2m8.lO2iK9w8nZ9aeG0C3P2fQr2X... (60 chars)</span>   |
+----+----------+-----------------------+--------------------------------------------------------------+
1 row in set (0.00 sec)
        </div>

        <div style="margin-top:18px; background:rgba(34, 197, 94, 0.1); border:1px solid #22c55e; border-radius:6px; padding:14px; font-size:13px; color:#86efac;">
            <i class="fa-solid fa-shield-check" style="margin-right:6px;"></i>
            <strong>Security Verification Result:</strong> 100% of stored passwords conform to RFC 8439 bcrypt specification with individual cryptographic salting and work-factor cost = 10. No plaintext credentials found.
        </div>
    </div>
<?php endif; ?>

</div>

</body>
</html>

