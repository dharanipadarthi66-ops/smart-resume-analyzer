<?php
session_start();
if (empty($_SESSION['analysis'])) {
    header('Location: index.php'); exit;
}
$a = $_SESSION['analysis'];

// Ring color by score
$ringColor = match(true) {
    $a['ats_score'] >= 80 => '#00E5A0',
    $a['ats_score'] >= 60 => '#6C63FF',
    $a['ats_score'] >= 40 => '#FFB547',
    default               => '#FF5C5C',
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Analysis Result — SmartATS</title>
  <link rel="stylesheet" href="css/style.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet"/>
</head>
<body>
  <div class="noise-overlay"></div>

  <nav class="navbar">
    <div class="nav-inner">
      <span class="nav-logo">
        <svg width="28" height="28" viewBox="0 0 28 28" fill="none">
          <rect width="28" height="28" rx="8" fill="#6C63FF"/>
          <path d="M7 9h14M7 14h10M7 19h12" stroke="#fff" stroke-width="2" stroke-linecap="round"/>
          <circle cx="21" cy="19" r="3" fill="#00E5A0" stroke="#fff" stroke-width="1.5"/>
        </svg>
        SmartATS
      </span>
      <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="index.php" class="active">New Analysis</a>
      </div>
    </div>
  </nav>

  <div class="results-layout">

    <div class="results-header">
      <a href="index.php" class="back-link">← Back to Home</a>
      <h1 class="results-title">Analysis Result</h1>
    </div>

    <!-- ── Score Panel ── -->
    <div class="score-panel">
      <div class="score-ring-wrap">
        <div class="score-ring">
          <svg width="130" height="130" viewBox="0 0 130 130">
            <circle class="score-ring-bg" cx="65" cy="65" r="55"/>
            <circle class="score-ring-fill"
              cx="65" cy="65" r="55"
              stroke="<?= htmlspecialchars($ringColor) ?>"
              data-score="<?= $a['ats_score'] ?>"/>
          </svg>
          <div class="score-number">
            <span class="score-pct" style="color:<?= htmlspecialchars($ringColor) ?>"><?= $a['ats_score'] ?>%</span>
            <span class="score-label-sm">ATS Score</span>
          </div>
        </div>
      </div>

      <div class="score-meta">
        <h2><?= htmlspecialchars($a['candidate']) ?></h2>
        <?php if ($a['email']): ?>
          <p class="candidate-role"><?= htmlspecialchars($a['email']) ?></p>
        <?php endif; ?>
        <span class="match-badge <?= $a['match_class'] ?>">
          <?php $icons = ['excellent'=>'🌟','good'=>'👍','average'=>'⚡','poor'=>'⚠️'];
                echo $icons[$a['match_class']] ?? ''; ?>
          <?= $a['match_label'] ?> Match
        </span>
        <div class="quick-stats">
          <div class="qs">
            <strong><?= count($a['matched_skills']) ?></strong>
            <span>Matched Skills</span>
          </div>
          <div class="qs">
            <strong><?= count($a['missing_skills']) ?></strong>
            <span>Missing Skills</span>
          </div>
          <?php if ($a['experience'] !== 'N/A'): ?>
          <div class="qs">
            <strong><?= htmlspecialchars($a['experience']) ?></strong>
            <span>Experience</span>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- ── Extracted Info Chips ── -->
    <div class="info-grid">
      <div class="info-chip">
        <div class="chip-label">Name</div>
        <div class="chip-val"><?= htmlspecialchars($a['candidate']) ?></div>
      </div>
      <?php if ($a['email']): ?>
      <div class="info-chip">
        <div class="chip-label">Email</div>
        <div class="chip-val"><?= htmlspecialchars($a['email']) ?></div>
      </div>
      <?php endif; ?>
      <?php if ($a['phone']): ?>
      <div class="info-chip">
        <div class="chip-label">Phone</div>
        <div class="chip-val"><?= htmlspecialchars($a['phone']) ?></div>
      </div>
      <?php endif; ?>
      <div class="info-chip">
        <div class="chip-label">Experience</div>
        <div class="chip-val"><?= htmlspecialchars($a['experience']) ?></div>
      </div>
      <div class="info-chip">
        <div class="chip-label">JD Skills Required</div>
        <div class="chip-val"><?= $a['jd_skills_total'] ?></div>
      </div>
      <div class="info-chip">
        <div class="chip-label">Resume Skills Found</div>
        <div class="chip-val"><?= $a['resume_skills'] ?></div>
      </div>
    </div>

    <!-- ── Tabs ── -->
    <div class="tabs">
      <button class="tab-btn active" data-tab="tab-skills">Skills</button>
      <button class="tab-btn" data-tab="tab-recommendations">Recommendations</button>
    </div>

    <!-- TAB: Skills -->
    <div class="tab-pane active" id="tab-skills">
      <div class="skills-grid">

        <div class="skill-block">
          <div class="skill-block-title">
            ✅ Matched Skills
            <span style="font-size:12px;color:var(--muted);font-weight:400;">(<?= count($a['matched_skills']) ?>)</span>
          </div>
          <div class="skill-pills">
            <?php if (empty($a['matched_skills'])): ?>
              <span style="color:var(--muted);font-size:13px;">No common skills detected.</span>
            <?php else: ?>
              <?php foreach ($a['matched_skills'] as $s): ?>
                <span class="pill matched"><?= htmlspecialchars($s) ?></span>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>

        <div class="skill-block">
          <div class="skill-block-title">
            ❌ Missing Skills
            <span style="font-size:12px;color:var(--muted);font-weight:400;">(<?= count($a['missing_skills']) ?>)</span>
          </div>
          <div class="skill-pills">
            <?php if (empty($a['missing_skills'])): ?>
              <span style="color:var(--green);font-size:13px;">No missing skills — great coverage!</span>
            <?php else: ?>
              <?php foreach ($a['missing_skills'] as $s): ?>
                <span class="pill missing"><?= htmlspecialchars($s) ?></span>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>

      </div>
    </div>

    <!-- TAB: Recommendations -->
    <div class="tab-pane" id="tab-recommendations">

      <div class="suggestion-list">
        <?php foreach ($a['suggestions'] as [$icon, $title, $desc]): ?>
          <div class="suggestion-card">
            <div class="sug-icon"><?= $icon ?></div>
            <div class="sug-text">
              <h4><?= htmlspecialchars($title) ?></h4>
              <p><?= htmlspecialchars($desc) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Projected Score -->
      <div class="projected-card">
        <div>
          <div class="proj-label">Estimated ATS Score After Improvements</div>
          <div class="proj-score"><?= $a['projected'] ?>%</div>
        </div>
        <p class="proj-note">
          If you implement the suggestions above — especially adding missing keywords and tailoring bullet points — your estimated ATS score can reach <strong><?= $a['projected'] ?>%</strong>, significantly improving your chances of passing automated screening.
        </p>
      </div>

    </div>

    <div style="margin-top:32px;text-align:center;">
      <a href="index.php" style="display:inline-block;padding:12px 32px;background:var(--card);border:1px solid var(--border);border-radius:10px;color:var(--text);text-decoration:none;font-weight:600;font-size:14px;transition:border-color .2s;" onmouseover="this.style.borderColor='var(--purple)'" onmouseout="this.style.borderColor='var(--border)'">
        ← Analyze Another Resume
      </a>
    </div>

  </div>

  <footer class="site-footer">
    <p>© <?= date('Y') ?> SmartATS — Resume Intelligence Platform</p>
  </footer>

  <script src="js/main.js"></script>
</body>
</html>
<?php unset($_SESSION['analysis']); ?>
