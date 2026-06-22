<?php
header('Content-Type: application/json');
include '../includes/cek_login.php';
include '../includes/koneksi.php';

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

// Get input
$data = json_decode(file_get_contents('php://input'), true);
$tujuan = $data['tujuan'] ?? '';
$kegiatan = $data['kegiatan'] ?? '';
$id_rppm = $data['id_rppm'] ?? 0;

// If id_rppm is provided, fetch from DB
if ($id_rppm > 0) {
    $res_rppm = mysqli_query($koneksi, "SELECT tujuan_pembelajaran FROM tb_rppm WHERE id_rppm = '$id_rppm'");
    $rppm = mysqli_fetch_assoc($res_rppm);
    $tujuan = $rppm['tujuan_pembelajaran'] ?? '';

    $res_ag = mysqli_query($koneksi, "SELECT tanggal, nama_kegiatan FROM tb_agenda WHERE id_rppm = '$id_rppm' ORDER BY tanggal ASC");
    $ag_list = [];
    $days_ind = ['Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat'];
    while ($ag = mysqli_fetch_assoc($res_ag)) {
        if (trim($ag['nama_kegiatan'])) {
            $day_en = date('l', strtotime($ag['tanggal']));
            $day_id = $days_ind[$day_en] ?? $day_en;
            $ag_list[] = "[$day_id] " . $ag['nama_kegiatan'];
        }
    }
    $kegiatan = implode("\n", $ag_list);
}

if (is_array($kegiatan)) {
    $kegiatan = implode(", ", array_filter($kegiatan));
}

if (empty($kegiatan)) {
    echo json_encode(['success' => false, 'message' => 'Data kegiatan tidak boleh kosong untuk generate umpan balik.']);
    exit;
}

/**
 * ============================================================
 * GEMINI API CONFIGURATION
 * ============================================================
 */
$apiKey = 'AIzaSyBfysI4ulIXatzRmAkPznzL86eH6ulAI5A'; // Using existing key

if ($apiKey === 'YOUR_GEMINI_API_KEY_HERE') {
    echo json_encode([
        'success' => false,
        'message' => 'API Key Gemini belum dikonfigurasi.'
    ]);
    exit;
}

// Construct Prompt
$prompt = "Sebagai asisten guru PAUD yang sangat teliti, buatkan daftar Pertanyaan / Umpan Balik (indikator capaian) yang lengkap berdasarkan kegiatan harian berikut:\n\n";
$prompt .= "Tujuan Pembelajaran:\n$tujuan\n\n";
$prompt .= "Daftar Kegiatan Mingguan:\n$kegiatan\n\n";
$prompt .= "INSTRUKSI:\n";
$prompt .= "1. Buatlah SATU kalimat indikator capaian untuk SETIAP hari kegiatan.\n";
$prompt .= "2. Kalimat harus diawali dengan 'Anak mampu...', 'Anak dapat...', atau 'Anak menunjukkan...'.\n";
$prompt .= "3. Fokus pada kegiatan yang dilakukan di hari tersebut.\n";
$prompt .= "4. JANGAN gunakan format markdown seperti ```json atau ```.\n";
$prompt .= "5. JANGAN berikan penjelasan atau teks pembuka/penutup. HANYA JSON ARRAY.\n\n";
$prompt .= "CONTOH OUTPUT:\n[\"Anak mampu merakit stetoskop dengan rapi.\", \"Anak dapat menyebutkan angka.\"]";

// Call Gemini API
$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent?key=$apiKey";

$payload = [
    "contents" => [
        [
            "parts" => [
                ["text" => $prompt]
            ]
        ]
    ],
    "generationConfig" => [
        "temperature" => 0.1,
        "maxOutputTokens" => 2048
    ]
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode !== 200) {
    echo json_encode(['success' => false, 'message' => 'Gagal menghubungi AI (HTTP ' . $httpCode . ').']);
    exit;
}

$result = json_decode($response, true);
$candidate = $result['candidates'][0] ?? null;

if (!$candidate) {
    echo json_encode(['success' => false, 'message' => 'AI tidak memberikan respon valid.']);
    exit;
}

$generatedJson = $candidate['content']['parts'][0]['text'] ?? '';

// Clean up markdown code blocks if present
if (preg_match('/```(?:json)?\s*([\s\S]*?)\s*```/', $generatedJson, $matches)) {
    $generatedJson = $matches[1];
}
$generatedJson = trim($generatedJson);

if (empty($generatedJson)) {
    if (isset($candidate['finishReason']) && $candidate['finishReason'] === 'SAFETY') {
        echo json_encode(['success' => false, 'message' => 'Konten diblokir oleh filter keamanan AI.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'AI menghasilkan teks kosong.']);
    }
    exit;
}

// Parse the JSON array
$cleanedLines = json_decode($generatedJson, true);

if (!is_array($cleanedLines)) {
    // Fallback if not JSON
    $lines = explode("\n", $generatedJson);
    $cleanedLines = [];
    foreach ($lines as $line) {
        $l = trim($line, " \t\n\r\0\x0B\"'[]");
        if ($l)
            $cleanedLines[] = $l;
    }
}

echo json_encode([
    'success' => true,
    'iktp' => implode("\n", $cleanedLines)
]);
