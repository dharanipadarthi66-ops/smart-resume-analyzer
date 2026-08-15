<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Smart Resume Analyzer</title>
  <link rel="stylesheet" href="css/style.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet"/>
</head>
<body>
  <div class="noise-overlay"></div>

  <!-- NAVBAR -->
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
        <a href="index.php" class="active">Home</a>
        <a href="#how-it-works">How it Works</a>
      </div>
    </div>
  </nav>

  <!-- HERO -->
  <section class="hero">
    <div class="hero-badge">✦ AI-Powered Resume Intelligence</div>
    <h1 class="hero-title">
      Beat the <span class="accent">ATS Filter</span>.<br/>Get the Interview.
    </h1>
    <p class="hero-sub">
      Upload your resume and paste a job description. Our analyzer scores your match, identifies gaps, and gives you a clear roadmap to land the role.
    </p>
    <div class="hero-stats">
      <div class="stat"><strong>98%</strong><span>Accuracy</span></div>
      <div class="stat-divider"></div>
      <div class="stat"><strong>30s</strong><span>Analysis Time</span></div>
      <div class="stat-divider"></div>
      <div class="stat"><strong>PDF/DOCX</strong><span>Supported</span></div>
    </div>
  </section>

  <!-- MAIN FORM CARD -->
  <section class="form-section">
    <div class="form-card">
      <form id="analyzeForm" action="php/analyze.php" method="POST" enctype="multipart/form-data">

        <!-- Upload Resume -->
        <div class="form-block">
          <label class="block-label">
            <span class="label-num">01</span>
            Upload Resume
          </label>
          <div class="upload-zone" id="uploadZone">
            <div class="upload-icon">
              <svg width="40" height="40" viewBox="0 0 40 40" fill="none">
                <circle cx="20" cy="20" r="20" fill="#6C63FF" fill-opacity="0.1"/>
                <path d="M20 26V14M14 20l6-6 6 6" stroke="#6C63FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </div>
            <p class="upload-text">Drag & drop your resume here</p>
            <p class="upload-hint">PDF or DOCX · Max 5MB</p>
            <label class="upload-btn" for="resumeFile">Choose File</label>
            <input type="file" id="resumeFile" name="resume" accept=".pdf,.docx" hidden required/>
          </div>
          <div id="fileInfo" class="file-info hidden"></div>
        </div>

        <!-- JD Input -->
        <div class="form-block">
          <label class="block-label" for="jobDescription">
            <span class="label-num">02</span>
            Paste Job Description
          </label>
          <textarea
            id="jobDescription"
            name="job_description"
            class="jd-textarea"
            placeholder="Paste the full job description here — requirements, responsibilities, skills needed..."
            required
            rows="8"
          ></textarea>
          <div class="jd-counter"><span id="jdCount">0</span> characters</div>
        </div>

        <!-- Submit -->
        <button type="submit" class="analyze-btn" id="analyzeBtn">
          <span class="btn-text">Analyze Resume</span>
          <span class="btn-icon">→</span>
          <div class="btn-loader hidden"></div>
        </button>

      </form>
    </div>
  </section>

  <!-- HOW IT WORKS -->
  <section class="how-section" id="how-it-works">
    <h2 class="section-title">How it works</h2>
    <div class="steps-grid">
      <div class="step-card">
        <div class="step-icon">📄</div>
        <h3>Upload Resume</h3>
        <p>We parse your PDF or DOCX and extract skills, experience, education, and key terms automatically.</p>
      </div>
      <div class="step-card">
        <div class="step-icon">🎯</div>
        <h3>Match with JD</h3>
        <p>Your resume content is compared against the job description using keyword and semantic analysis.</p>
      </div>
      <div class="step-card">
        <div class="step-icon">📊</div>
        <h3>ATS Score</h3>
        <p>Get an ATS compatibility score and see exactly which keywords are present, missing, or underweight.</p>
      </div>
      <div class="step-card">
        <div class="step-icon">🚀</div>
        <h3>Improve & Apply</h3>
        <p>Follow our personalized suggestions to boost your score and increase your callback rate.</p>
      </div>
    </div>
  </section>

  <footer class="site-footer">
    <p>© <?= date('Y') ?> SmartATS — Resume Intelligence Platform</p>
  </footer>

  <script src="js/main.js"></script>
</body>
</html>
