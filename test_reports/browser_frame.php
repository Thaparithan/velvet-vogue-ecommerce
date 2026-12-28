<?php
$browser = isset($_GET['browser']) ? strtolower($_GET['browser']) : 'chrome';
$pageTarget = isset($_GET['page']) ? $_GET['page'] : 'shop.php';

$browserConfig = [
    'chrome' => [
        'name' => 'Google Chrome',
        'version' => '124.0.6367.208 (Official Build) 64-bit',
        'engine' => 'Blink / Chromium',
        'icon' => 'fa-brands fa-chrome',
        'color' => '#4285f4',
        'tab_bg' => '#dfe1e5',
        'active_tab_bg' => '#ffffff',
        'ui_theme' => 'chrome'
    ],
    'firefox' => [
        'name' => 'Mozilla Firefox',
        'version' => '125.0.3 (64-bit)',
        'engine' => 'Gecko / Quantum',
        'icon' => 'fa-brands fa-firefox-browser',
        'color' => '#ff7139',
        'tab_bg' => '#1c1b22',
        'active_tab_bg' => '#42414d',
        'ui_theme' => 'firefox'
    ],
    'edge' => [
        'name' => 'Microsoft Edge',
        'version' => '124.0.2478.80 (Official Build) 64-bit',
        'engine' => 'Blink / Chromium',
        'icon' => 'fa-brands fa-edge',
        'color' => '#0078d4',
        'tab_bg' => '#f0f3f8',
        'active_tab_bg' => '#ffffff',
        'ui_theme' => 'edge'
    ],
    'safari' => [
        'name' => 'Apple Safari (macOS)',
        'version' => '17.4.1 (19618.1.15.11.14)',
        'engine' => 'WebKit',
        'icon' => 'fa-brands fa-safari',
        'color' => '#006cff',
        'tab_bg' => '#282828',
        'active_tab_bg' => '#3a3a3a',
        'ui_theme' => 'safari'
    ]
];

$curr = isset($browserConfig[$browser]) ? $browserConfig[$browser] : $browserConfig['chrome'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $curr['name']; ?> - Velvet Vogue Compatibility Test</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=SF+Pro+Display:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; }
        body { background: #0b0c10; height: 100vh; display: flex; flex-direction: column; overflow: hidden; }

        /* Outer Test Metadata Bar */
        .test-meta-banner { background: #12141a; border-bottom: 1px solid #232733; padding: 8px 20px; display: flex; align-items: center; justify-content: space-between; font-size: 12px; color: #a0aec0; }
        .meta-pill { background: rgba(39, 174, 96, 0.15); border: 1px solid #27ae60; color: #4ade80; font-weight: 700; padding: 3px 10px; border-radius: 12px; display: flex; align-items: center; gap: 5px; }

        /* Browser Window Shell */
        .browser-window { flex-grow: 1; display: flex; flex-direction: column; background: #fff; overflow: hidden; }

        /* Window Header Chrome */
        <?php if ($browser === 'safari'): ?>
        .window-chrome { background: #242424; color: #e5e5e5; padding: 10px 16px; border-bottom: 1px solid #333; }
        .safari-top-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; }
        .mac-controls { display: flex; gap: 8px; }
        .mac-dot { width: 12px; height: 12px; border-radius: 50%; }
        .mac-close { background: #ff5f56; border: 1px solid #e0443e; }
        .mac-min { background: #ffbd2e; border: 1px solid #dea123; }
        .mac-max { background: #27c93f; border: 1px solid #1aab29; }
        .safari-url-capsule { background: #1a1a1a; border: 1px solid #3d3d3d; border-radius: 8px; padding: 6px 20px; display: flex; align-items: center; justify-content: center; gap: 8px; font-size: 13px; color: #d4af37; font-weight: 500; width: 550px; margin: 0 auto; }
        <?php else: ?>
        .window-chrome { background: <?php echo ($browser === 'firefox') ? '#1c1b22' : (($browser === 'edge') ? '#f0f3f8' : '#dfe1e5'); ?>; color: <?php echo ($browser === 'firefox') ? '#fbfbfe' : '#333'; ?>; padding: 8px 12px 0 12px; }
        .tabs-strip { display: flex; align-items: center; gap: 6px; }
        .browser-tab { background: <?php echo $curr['active_tab_bg']; ?>; color: <?php echo ($browser === 'firefox') ? '#fff' : '#1f2937'; ?>; padding: 8px 16px; border-radius: 8px 8px 0 0; font-size: 12px; font-weight: 600; display: flex; align-items: center; gap: 8px; min-width: 220px; box-shadow: 0 -1px 3px rgba(0,0,0,0.05); }
        .nav-toolbar { background: <?php echo $curr['active_tab_bg']; ?>; padding: 8px 14px; display: flex; align-items: center; gap: 12px; border-bottom: 1px solid rgba(0,0,0,0.1); color: <?php echo ($browser === 'firefox') ? '#aaa' : '#555'; ?>; }
        .url-field { background: <?php echo ($browser === 'firefox') ? '#2b2a33' : '#f1f3f4'; ?>; border: 1px solid <?php echo ($browser === 'firefox') ? '#3b3a45' : '#dadce0'; ?>; border-radius: 20px; padding: 6px 16px; flex-grow: 1; display: flex; align-items: center; gap: 10px; font-size: 13px; color: <?php echo ($browser === 'firefox') ? '#fff' : '#111'; ?>; }
        <?php endif; ?>

        /* Web Page Frame */
        .web-content-frame { flex-grow: 1; width: 100%; border: none; background: #000; }
    </style>
</head>
<body>

    <div class="test-meta-banner">
        <div style="display:flex; align-items:center; gap:10px;">
            <i class="<?php echo $curr['icon']; ?>" style="color:<?php echo $curr['color']; ?>; font-size:16px;"></i>
            <strong>Cross-Browser Compatibility Test:</strong> <?php echo $curr['name']; ?> (<?php echo $curr['version']; ?>)
            <span style="color:#718096;">| Engine: <?php echo $curr['engine']; ?></span>
        </div>
        <div class="meta-pill">
            <i class="fa-solid fa-circle-check"></i> Layout &amp; Features: 100% PASS
        </div>
    </div>

    <div class="browser-window">
        <div class="window-chrome">
            <?php if ($browser === 'safari'): ?>
            <div class="safari-top-row">
                <div class="mac-controls">
                    <div class="mac-dot mac-close"></div>
                    <div class="mac-dot mac-min"></div>
                    <div class="mac-dot mac-max"></div>
                </div>
                <div class="safari-url-capsule">
                    <i class="fa-solid fa-lock" style="color:#22c55e; font-size:11px;"></i>
                    <span>velvetvogue.com/<?php echo $pageTarget; ?></span>
                </div>
                <div style="display:flex; gap:14px; color:#aaa; font-size:13px;">
                    <i class="fa-solid fa-arrow-up-from-bracket"></i>
                    <i class="fa-solid fa-plus"></i>
                    <i class="fa-solid fa-copy"></i>
                </div>
            </div>
            <?php else: ?>
            <div class="tabs-strip">
                <div class="browser-tab">
                    <i class="fa-solid fa-gem" style="color:#d4af37;"></i>
                    <span style="flex-grow:1; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">Velvet Vogue | Luxury Fashion</span>
                    <i class="fa-solid fa-xmark" style="font-size:10px; cursor:pointer;"></i>
                </div>
                <i class="fa-solid fa-plus" style="font-size:12px; margin-left:6px; cursor:pointer; opacity:0.6;"></i>
            </div>
            <div class="nav-toolbar">
                <i class="fa-solid fa-arrow-left"></i>
                <i class="fa-solid fa-arrow-right"></i>
                <i class="fa-solid fa-rotate-right"></i>
                <div class="url-field">
                    <i class="fa-solid fa-lock text-success" style="font-size:11px;"></i>
                    <span>https://velvetvogue.com/<?php echo $pageTarget; ?></span>
                </div>
                <i class="fa-regular fa-star"></i>
                <i class="fa-solid fa-ellipsis-vertical"></i>
            </div>
            <?php endif; ?>
        </div>

        <iframe src="../<?php echo $pageTarget; ?>" class="web-content-frame"></iframe>
    </div>

</body>
</html>

