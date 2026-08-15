<?php
// =============================================
//  SMART RESUME ANALYZER — php/analyze.php
// =============================================
session_start();

// --- Helpers ---
function cleanText(string $s): string {
    return preg_replace('/\s+/', ' ', trim($s));
}

function tokenize(string $text): array {
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9\s\+#]/', ' ', $text);
    $words = preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);
    $stopwords = ['a','an','the','and','or','but','in','on','at','to','for',
        'of','with','by','from','up','is','are','was','were','be','been',
        'has','have','had','do','does','did','will','would','could','should',
        'may','might','shall','can','this','that','these','those','it','its',
        'we','you','they','he','she','i','my','your','our','their','as','not',
        'no','so','if','then','than','too','very','just','about','more','also',
        'any','each','few','most','other','some','such','own','same','into'];
    return array_filter($words, fn($w) => !in_array($w, $stopwords) && strlen($w) > 2);
}

function extractName(string $text): string {
    $lines = array_filter(array_slice(explode("\n", $text), 0, 10));
    foreach ($lines as $line) {
        $line = trim($line);
        if (preg_match('/^[A-Z][a-z]+ [A-Z][a-z]+/', $line)) return $line;
    }
    if (preg_match('/(?:name|candidate)\s*[:–-]\s*([A-Za-z ]+)/i', $text, $m)) return trim($m[1]);
    return 'Candidate';
}

function extractEmail(string $text): string {
    if (preg_match('/[\w.+-]+@[\w-]+\.[a-z]{2,}/i', $text, $m)) return $m[0];
    return '';
}

function extractPhone(string $text): string {
    if (preg_match('/(?:\+?\d[\d\s\-().]{8,}\d)/', $text, $m)) return trim($m[0]);
    return '';
}

function extractExperience(string $text): string {
    if (preg_match('/(\d+)\+?\s*(?:years?|yrs?)(?:\s+of)?\s+experience/i', $text, $m)) return $m[1].' years';
    if (preg_match('/experience\s*[:\-–]\s*(\d+)/i', $text, $m)) return $m[1].' years';
    return 'N/A';
}

// --- Tech Skills Dictionary (ATS keywords) ---
$techSkillsDict = [
  // Languages
  'php','python','javascript','typescript','java','c++','c#','ruby','go','rust','kotlin','swift','scala',
  'r','matlab','perl','bash','shell','powershell','sql','html','css','xml','json','yaml',
  // Frameworks / Libraries
  'react','vue','angular','next.js','nuxt','svelte','laravel','symfony','django','flask','fastapi',
  'spring','express','node.js','nodejs','rails','asp.net','bootstrap','tailwind','jquery',
  'tensorflow','pytorch','keras','scikit-learn','pandas','numpy','scipy','matplotlib',
  // Databases
  'mysql','postgresql','mongodb','sqlite','redis','elasticsearch','cassandra','dynamodb','oracle',
  'mssql','mariadb','firebase','supabase',
  // Cloud / DevOps
  'aws','azure','gcp','docker','kubernetes','terraform','ansible','jenkins','ci/cd','github actions',
  'gitlab','linux','nginx','apache','rest','graphql','grpc','microservices','serverless',
  // Tools / Concepts
  'git','agile','scrum','jira','figma','devops','machine learning','deep learning','nlp',
  'data science','data analysis','data engineering','etl','api','oauth','jwt','tdd','oop',
  // Soft Skills
  'communication','leadership','teamwork','problem solving','critical thinking','adaptability',
  'time management','project management','collaboration','analytical',
];

function extractSkills(string $text, array $dict): array {
    $text_lower = strtolower($text);
    $found = [];
    foreach ($dict as $skill) {
        // Escape for regex; handle special chars like c++ c# next.js
        $pattern = preg_quote($skill, '/');
        // Allow word-boundary or boundary after special chars
        if (preg_match('/(?<![a-z0-9])' . $pattern . '(?![a-z0-9])/i', $text_lower)) {
            $found[] = $skill;
        }
    }
    return array_unique($found);
}

// ------- Read resume text -------
function readResumeText(array $file): array {
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $tmp = $file['tmp_name'];

    if ($ext === 'pdf') {
        return extractPdfText($tmp);
    } elseif ($ext === 'docx') {
        return extractDocxText($tmp);
    }
    return ['text' => '', 'error' => 'Unsupported file type.'];
}

function extractPdfText(string $path): array {
    // Try pdftotext (poppler-utils)
    $out = shell_exec("pdftotext -layout " . escapeshellarg($path) . " - 2>&1");
    if ($out && strlen(trim($out)) > 30) return ['text' => $out, 'error' => null];

    // Fallback: try strings
    $out = shell_exec("strings " . escapeshellarg($path) . " 2>/dev/null");
    if ($out && strlen(trim($out)) > 30) return ['text' => $out, 'error' => null];

    // Basic PHP PDF parser (stream-based for simple PDFs)
    $raw = file_get_contents($path);
    preg_match_all('/BT\s*(.*?)\s*ET/s', $raw, $m);
    $text = '';
    foreach ($m[1] as $block) {
        preg_match_all('/\(([^)]*)\)\s*Tj/', $block, $t);
        $text .= implode(' ', $t[1]) . "\n";
    }
    if (strlen(trim($text)) > 20) return ['text' => $text, 'error' => null];

    return ['text' => '', 'error' => 'Could not extract text from PDF. Ensure the file is not image-only/scanned.'];
}

function extractDocxText(string $path): array {
    // DOCX = zip; word/document.xml has the content
    $zip = new ZipArchive();
    if ($zip->open($path) !== true) return ['text' => '', 'error' => 'Could not open DOCX file.'];
    $xml = $zip->getFromName('word/document.xml');
    $zip->close();
    if ($xml === false) return ['text' => '', 'error' => 'Invalid DOCX structure.'];
    // Strip XML tags, decode entities
    $text = strip_tags(str_replace(['</w:p>', '</w:r>'], "\n", $xml));
    $text = html_entity_decode($text, ENT_QUOTES | ENT_XML1, 'UTF-8');
    return ['text' => $text, 'error' => null];
}

// ------- MAIN LOGIC -------
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php'); exit;
}

$errors = [];

// Validate upload
if (empty($_FILES['resume']) || $_FILES['resume']['error'] !== UPLOAD_ERR_OK) {
    $errors[] = 'Resume upload failed. Please try again.';
}
$jd = cleanText($_POST['job_description'] ?? '');
if (strlen($jd) < 30) $errors[] = 'Job description is too short.';

if (empty($errors)) {
    $file = $_FILES['resume'];
    $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['pdf','docx'])) $errors[] = 'Only PDF and DOCX files are accepted.';
    if ($file['size'] > 5 * 1024 * 1024) $errors[] = 'File exceeds 5 MB limit.';
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header('Location: ../index.php'); exit;
}

// Extract resume text
$result = readResumeText($file);
if (!empty($result['error']) || strlen(trim($result['text'])) < 20) {
    $_SESSION['errors'] = [$result['error'] ?? 'Could not extract text from resume.'];
    header('Location: ../index.php'); exit;
}

$resumeText = $result['text'];

// --- Extract candidate info ---
$candidateName = extractName($resumeText);
$email         = extractEmail($resumeText);
$phone         = extractPhone($resumeText);
$experience    = extractExperience($resumeText);

// --- Skill Analysis ---
$resumeSkills  = extractSkills($resumeText, $techSkillsDict);
$jdSkills      = extractSkills($jd, $techSkillsDict);

$matchedSkills = array_values(array_intersect($jdSkills, $resumeSkills));
$missingSkills = array_values(array_diff($jdSkills, $resumeSkills));

// --- ATS Score Calculation ---
$jdTokens      = array_unique(tokenize($jd));
$resumeTokens  = array_unique(tokenize($resumeText));
$tokenMatch    = count(array_intersect($jdTokens, $resumeTokens));
$tokenScore    = count($jdTokens) > 0 ? ($tokenMatch / count($jdTokens)) * 100 : 0;

$skillScore    = count($jdSkills) > 0 ? (count($matchedSkills) / count($jdSkills)) * 100 : 50;

// Weighted: 60% keyword overlap, 40% skill match
$atsScore = round(0.6 * $tokenScore + 0.4 * $skillScore);
$atsScore = max(5, min(99, $atsScore));

// --- Match Label ---
$matchLabel = match (true) {
    $atsScore >= 80 => 'Excellent',
    $atsScore >= 60 => 'Good',
    $atsScore >= 40 => 'Average',
    default         => 'Poor',
};
$matchClass = strtolower($matchLabel);

// --- Suggestions ---
$suggestions = [];
if (in_array('python', $missingSkills))
    $suggestions[] = ['💡','Add Python experience','Mention specific projects using Python, frameworks, or libraries like Pandas, Django, or Flask.'];
if (count($missingSkills) > 0)
    $suggestions[] = ['🔑','Include missing keywords','Naturally incorporate missing skills from the JD in your work experience or skills section.'];
if (!preg_match('/summary|objective|profile/i', $resumeText))
    $suggestions[] = ['📝','Add a professional summary','A 3-4 sentence summary tailored to the JD significantly boosts ATS parsing and recruiter attention.'];
if (!preg_match('/\d+%|\d+ percent|increased|improved|reduced|led|managed/i', $resumeText))
    $suggestions[] = ['📈','Quantify achievements','Use metrics — "Improved load time by 40%" reads better to ATS and hiring managers than vague descriptions.'];
if (strlen($resumeText) < 800)
    $suggestions[] = ['📄','Expand your resume','Your resume seems short. Add more detail on roles, achievements, and projects.'];
if (count($matchedSkills) < 3)
    $suggestions[] = ['🎯','Tailor resume to this JD','Your resume has low keyword alignment. Rewrite bullet points to mirror the JD language.'];
if (empty($suggestions))
    $suggestions[] = ['✅','Strong alignment','Your resume is well-matched to this JD. Focus on polishing formatting and proofread for errors.'];

// Projected score after applying suggestions
$projectedScore = min(97, $atsScore + count($missingSkills) * 4 + count($suggestions) * 2);

// --- Store in session for result page ---
$_SESSION['analysis'] = [
    'candidate'      => $candidateName,
    'email'          => $email,
    'phone'          => $phone,
    'experience'     => $experience,
    'ats_score'      => $atsScore,
    'match_label'    => $matchLabel,
    'match_class'    => $matchClass,
    'matched_skills' => $matchedSkills,
    'missing_skills' => $missingSkills,
    'suggestions'    => $suggestions,
    'projected'      => $projectedScore,
    'jd_skills_total'=> count($jdSkills),
    'resume_skills'  => count($resumeSkills),
];

header('Location: ../results.php'); exit;
