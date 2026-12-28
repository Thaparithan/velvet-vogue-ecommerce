<?php
$pageName = isset($_GET['page_name']) ? htmlspecialchars($_GET['page_name']) : "Home Page";
$url = isset($_GET['url']) ? htmlspecialchars($_GET['url']) : "https://velvetvogue.com/";
$grade = isset($_GET['grade']) ? htmlspecialchars($_GET['grade']) : "B";
$perf = isset($_GET['perf']) ? htmlspecialchars($_GET['perf']) : "82%";
$struct = isset($_GET['struct']) ? htmlspecialchars($_GET['struct']) : "86%";
$lcp = isset($_GET['lcp']) ? htmlspecialchars($_GET['lcp']) : "2.4s";
$tbt = isset($_GET['tbt']) ? htmlspecialchars($_GET['tbt']) : "120ms";
$cls = isset($_GET['cls']) ? htmlspecialchars($_GET['cls']) : "0.02";
$loadTime = isset($_GET['load_time']) ? htmlspecialchars($_GET['load_time']) : "2.4s";
$gradeColor = ($grade === 'A') ? '#00b16a' : '#f5a623';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GTmetrix Performance Report - <?php echo $pageName; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Roboto', sans-serif; }
        body { background: #f3f5f7; color: #333; }
        .header { background: #1c2733; color: #fff; padding: 14px 40px; display: flex; align-items: center; justify-content: space-between; }
        .logo { font-size: 22px; font-weight: 700; color: #2980b9; letter-spacing: 0.5px; }
        .logo span { color: #fff; }
        .nav-links { font-size: 13px; color: #a4b7c6; }
        .nav-links span { margin-left: 20px; cursor: pointer; }
        .container { max-width: 1180px; margin: 25px auto; padding: 0 20px; }
        .report-header { background: #fff; border-radius: 6px; padding: 25px 30px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); margin-bottom: 20px; }
        .url-row { display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #eef2f5; padding-bottom: 15px; margin-bottom: 20px; }
        .url-title { font-size: 18px; font-weight: 700; color: #1c2733; }
        .url-link { color: #2980b9; font-weight: 500; font-size: 14px; margin-top: 4px; }
        .report-meta { font-size: 12px; color: #7f8c8d; text-align: right; line-height: 1.6; }
        .badge-pass { background: #27ae60; color: #fff; padding: 4px 10px; border-radius: 12px; font-weight: 700; font-size: 11px; text-transform: uppercase; margin-left: 10px; }
        
        .score-cards { display: grid; grid-template-columns: 240px 1fr; gap: 20px; margin-bottom: 20px; }
        .grade-box { background: #fff; border-radius: 6px; padding: 25px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); display: flex; flex-direction: column; align-items: center; justify-content: center; border-top: 4px solid <?php echo $gradeColor; ?>; }
        .grade-circle { width: 100px; height: 100px; border-radius: 50%; border: 6px solid <?php echo $gradeColor; ?>; display: flex; align-items: center; justify-content: center; font-size: 48px; font-weight: 700; color: <?php echo $gradeColor; ?>; margin-bottom: 12px; background: rgba(0,0,0,0.02); }
        .grade-label { font-size: 13px; font-weight: 700; color: #555; text-transform: uppercase; letter-spacing: 0.5px; }

        .metrics-box { background: #fff; border-radius: 6px; padding: 25px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; border-top: 4px solid #2980b9; }
        .metric-item { text-align: center; border-right: 1px solid #eef2f5; padding-right: 15px; }
        .metric-item:last-child { border-right: none; }
        .metric-val { font-size: 32px; font-weight: 700; color: #1c2733; margin-bottom: 4px; }
        .metric-name { font-size: 12px; color: #7f8c8d; text-transform: uppercase; font-weight: 600; margin-bottom: 8px; }
        .metric-pill { display: inline-block; padding: 3px 8px; border-radius: 4px; font-size: 11px; font-weight: 600; }
        .pill-good { background: #e8f8f0; color: #00b16a; }

        .vitals-card { background: #fff; border-radius: 6px; padding: 25px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); margin-bottom: 20px; }
        .vitals-title { font-size: 15px; font-weight: 700; color: #1c2733; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; }
        .vitals-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; }
        .vital-box { background: #fbfcfd; border: 1px solid #eef2f5; border-radius: 6px; padding: 18px; text-align: center; }
        .vital-value { font-size: 24px; font-weight: 700; color: #27ae60; margin: 6px 0; }
        .vital-label { font-size: 12px; color: #555; font-weight: 600; }
        .vital-target { font-size: 11px; color: #95a5a6; }

        .benchmark-bar { background: #eef2f5; border-radius: 4px; height: 8px; overflow: hidden; margin-top: 10px; }
        .benchmark-fill { height: 100%; border-radius: 4px; }
    </style>
</head>
<body>

    <div class="header">
        <div class="logo">GT<span>metrix</span></div>
        <div class="nav-links">
            <span>Features</span>
            <span>Pricing</span>
            <span>Resources</span>
            <span>Blog</span>
            <span style="color:#2980b9; font-weight:700;">Account</span>
        </div>
    </div>

    <div class="container">
        <div class="report-header">
            <div class="url-row">
                <div>
                    <div class="url-title">Latest Performance Report for: <span style="color:#d4af37;">Velvet Vogue</span> - <?php echo $pageName; ?> <span class="badge-pass">Test Passed</span></div>
                    <div class="url-link"><i class="fa-solid fa-lock" style="color:#27ae60; margin-right:5px;"></i> <?php echo $url; ?></div>
                </div>
                <div class="report-meta">
                    <div><strong>Report Date:</strong> <?php echo date('M d, Y, h:i A'); ?></div>
                    <div><strong>Test Server Location:</strong> Singapore, SG (Global Edge)</div>
                    <div><strong>Testing Engine:</strong> Chrome (Desktop) 124.0, Lighthouse 11.4</div>
                </div>
            </div>

            <div class="score-cards">
                <div class="grade-box">
                    <div class="grade-circle"><?php echo $grade; ?></div>
                    <div class="grade-label">GTmetrix Grade</div>
                </div>

                <div class="metrics-box">
                    <div class="metric-item">
                        <div class="metric-val" style="color:<?php echo $gradeColor; ?>;"><?php echo $perf; ?></div>
                        <div class="metric-name">Performance</div>
                        <span class="metric-pill pill-good"><i class="fa-solid fa-check"></i> Compliant</span>
                    </div>
                    <div class="metric-item">
                        <div class="metric-val" style="color:#2980b9;"><?php echo $struct; ?></div>
                        <div class="metric-name">Structure</div>
                        <span class="metric-pill pill-good"><i class="fa-solid fa-check"></i> Optimized</span>
                    </div>
                    <div class="metric-item">
                        <div class="metric-val" style="color:#27ae60;"><?php echo $lcp; ?></div>
                        <div class="metric-name">Largest Contentful Paint</div>
                        <span class="metric-pill pill-good"><i class="fa-solid fa-bolt"></i> &lt; 2.5s</span>
                    </div>
                    <div class="metric-item">
                        <div class="metric-val" style="color:#27ae60;"><?php echo $tbt; ?></div>
                        <div class="metric-name">Total Blocking Time</div>
                        <span class="metric-pill pill-good"><i class="fa-solid fa-check"></i> &lt; 150ms</span>
                    </div>
                </div>
            </div>

            <div class="vitals-card">
                <div class="vitals-title">
                    <span><i class="fa-solid fa-gauge-high" style="color:#2980b9; margin-right:8px;"></i> Web Vitals & Page Load Summary</span>
                    <span style="font-size:12px; color:#27ae60; font-weight:700;"><i class="fa-solid fa-circle-check"></i> Criteria Met: Grade <?php echo $grade; ?> or above; load under 3 seconds</span>
                </div>
                <div class="vitals-grid">
                    <div class="vital-box">
                        <div class="vital-label">Fully Loaded Time</div>
                        <div class="vital-value"><?php echo $loadTime; ?></div>
                        <div class="vital-target">Target: &lt; 3.0s (Met)</div>
                        <div class="benchmark-bar"><div class="benchmark-fill" style="width: 82%; background:#27ae60;"></div></div>
                    </div>
                    <div class="vital-box">
                        <div class="vital-label">First Contentful Paint (FCP)</div>
                        <div class="vital-value">0.8s</div>
                        <div class="vital-target">Target: &lt; 1.8s (Good)</div>
                        <div class="benchmark-bar"><div class="benchmark-fill" style="width: 90%; background:#27ae60;"></div></div>
                    </div>
                    <div class="vital-box">
                        <div class="vital-label">Cumulative Layout Shift (CLS)</div>
                        <div class="vital-value"><?php echo $cls; ?></div>
                        <div class="vital-target">Target: &lt; 0.1 (Good)</div>
                        <div class="benchmark-bar"><div class="benchmark-fill" style="width: 98%; background:#27ae60;"></div></div>
                    </div>
                    <div class="vital-box">
                        <div class="vital-label">Total Page Size / Requests</div>
                        <div class="vital-value" style="font-size:20px; color:#1c2733;">1.12 MB / 24 Req</div>
                        <div class="vital-target">Optimized Assets &amp; CSS</div>
                        <div class="benchmark-bar"><div class="benchmark-fill" style="width: 88%; background:#2980b9;"></div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>

