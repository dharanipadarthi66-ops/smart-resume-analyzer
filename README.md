# 🎯 Smart Resume Analyzer

A PHP-powered ATS resume analyzer with a modern dark UI. Upload a PDF or DOCX resume, paste a job description, and get an ATS score, skill gap analysis, and actionable recommendations.

---

## 📋 Requirements

| Requirement | Details |
|------------|---------|
| PHP | 8.0 or higher |
| Web Server | Apache / Nginx / PHP built-in server |
| Extensions | `zip` (for DOCX), `session` |
| Optional | `pdftotext` (poppler-utils) for better PDF parsing |

> **No Python required.** Everything runs in PHP + HTML/CSS/JS.

---

## 🚀 Quick Start (3 Methods)

---

### ✅ Method 1: PHP Built-in Server (Easiest — No Apache needed)

**Step 1:** Make sure PHP is installed
```bash
php -v
# Should show PHP 8.x or higher
```

**Step 2:** Open terminal and navigate to the project folder
```bash
cd smart-resume-analyzer
```

**Step 3:** Start PHP's built-in server
```bash
php -S localhost:8080
```

**Step 4:** Open your browser and visit:
```
http://localhost:8080
```

---

### ✅ Method 2: XAMPP (Windows / Mac / Linux)

**Step 1:** Download and install XAMPP from https://www.apachefriends.org

**Step 2:** Copy the project folder to XAMPP's htdocs directory
- Windows: `C:\xampp\htdocs\smart-resume-analyzer\`
- Mac/Linux: `/opt/lampp/htdocs/smart-resume-analyzer/`

**Step 3:** Start XAMPP Control Panel → Start **Apache**

**Step 4:** Open browser and visit:
```
http://localhost/smart-resume-analyzer/
```

---

### ✅ Method 3: WAMP / MAMP

**Step 1:** Install WAMP (Windows) or MAMP (Mac)

**Step 2:** Copy project to the `www` folder (WAMP) or `htdocs` (MAMP)

**Step 3:** Start the server from the control panel

**Step 4:** Visit: `http://localhost/smart-resume-analyzer/`

---

## 📁 Project Structure

```
smart-resume-analyzer/
├── index.php          ← Page 1: Home / Upload Form
├── results.php        ← Page 2 & 3: Score + Recommendations
├── .htaccess          ← PHP settings & security
├── css/
│   └── style.css      ← All styles (dark theme)
├── js/
│   └── main.js        ← Upload UX, tabs, ring animation
├── php/
│   ├── analyze.php    ← Core analysis engine
│   └── config.php     ← App configuration
└── uploads/
    └── .htaccess      ← Protects upload directory
```

---

## 📄 PDF Parsing — Better Results (Optional)

For better PDF text extraction, install `poppler-utils`:

**Ubuntu / Debian:**
```bash
sudo apt-get install poppler-utils
```

**Mac (Homebrew):**
```bash
brew install poppler
```

**Windows:**
Download from: https://github.com/oschwartz10612/poppler-windows/releases
Add the `bin/` folder to your system PATH.

> Without poppler, the app uses a built-in PHP fallback parser which works for most standard (non-scanned) PDFs.

---

## 🔧 Configuration

Edit `php/config.php` to change:
- `UPLOAD_MAX_MB` — max file size (default: 5 MB)
- `ALLOWED_EXTS` — accepted file types

Also check `.htaccess` for PHP upload limits.

---

## 🧪 Testing

Use any PDF/DOCX resume and a real job description from LinkedIn or Indeed.

**Good test:**
1. Paste a job description for "Python Developer"
2. Upload a resume that doesn't mention Python
3. The score will be low, and Python will appear in "Missing Skills"
4. Upload a resume that does mention Python, Django, etc.
5. Score will increase; those skills appear in "Matched Skills"

---

## ✨ Features

- ✅ Drag & drop file upload (PDF / DOCX)
- ✅ Automatic candidate name / email / phone extraction  
- ✅ ATS score (keyword overlap + skill matching, weighted)
- ✅ 60+ tech skill dictionary for matching
- ✅ Matched vs. missing skills breakdown
- ✅ Improvement suggestions
- ✅ Projected ATS score after improvements
- ✅ Three-page flow: Home → Result → Recommendations
- ✅ Fully responsive dark UI
- ✅ No database required (session-based)

---

## 🛡️ Security Notes

- Uploaded files are processed in-memory (PHP temp dir), never saved permanently
- `uploads/` directory has `deny from all` in `.htaccess`
- All output is `htmlspecialchars()` escaped

---

## ❓ Troubleshooting

| Problem | Fix |
|---------|-----|
| Blank page after upload | Check PHP error logs; ensure `zip` extension is enabled |
| PDF shows "could not extract text" | Install `poppler-utils` or use a text-based PDF (not scanned) |
| File too large error | Increase `upload_max_filesize` in `.htaccess` or `php.ini` |
| Sessions not working | Ensure `session.save_path` is writable in your PHP config |

---

© 2024 SmartATS — Built with PHP, HTML, CSS, JavaScript
