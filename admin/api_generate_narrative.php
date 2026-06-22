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
$keywords = $data['keywords'] ?? '';
$nama_siswa = $data['nama_siswa'] ?? 'Siswa';
$bulan = $data['bulan'] ?? '';
$minggu = $data['minggu'] ?? '';
$tanggal = $data['tanggal'] ?? '';

if (empty($keywords)) {
    echo json_encode(['success' => false, 'message' => 'Kata kunci tidak boleh kosong.']);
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

// Context: Indonesia PAUD (Early Childhood Education)
// Format Date if provided
$tanggal_formatted = '';
if (!empty($tanggal)) {
    $days = ['Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'];
    $months = ['01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April', '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus', '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'];
    
    $ts = strtotime($tanggal);
    $d = date('d', $ts);
    $m = $months[date('m', $ts)];
    $y = date('Y', $ts);
    $day = $days[date('l', $ts)];
    $tanggal_formatted = "$day, $d $m $y";
}

// Prompt Engineering
$prompt = "Sebagai guru PAUD yang suportif, buatkan narasi laporan perkembangan yang lengkap dan hangat (1 paragraf) untuk siswa bernama $nama_siswa.\n\n";
$prompt .= "Konteks Laporan: Bulan $bulan" . ($minggu ? ", Minggu ke-$minggu" : "") . ($tanggal_formatted ? ", khusus untuk kejadian pada hari $tanggal_formatted" : "") . ".\n";
$prompt .= "Kata Kunci Kejadian: $keywords\n\n";
$prompt .= "INSTRUKSI:\n";
$prompt .= "1. Gunakan Bahasa Indonesia yang formal namun penuh kasih sayang (seperti guru ke orang tua).\n";
$prompt .= "2. Fokus pada pencapaian positif berdasarkan kata kunci yang diberikan.\n";
$prompt .= "3. Jika ada tanggal kejadian ($tanggal_formatted), WAJIB sebutkan di awal atau dalam kalimat pertama (misal: 'Pada hari $tanggal_formatted, Ananda...').\n";
$prompt .= "4. JANGAN berikan kalimat pembuka seperti 'Tentu, ini narasinya' atau 'Berikut adalah'.\n";
$prompt .= "5. LANGSUNG BERIKAN TEKS NARASINYA SAJA.\n";
$prompt .= "6. Panjang teks antara 3 sampai 5 kalimat agar narasi terasa lengkap dan bermakna.\n\n";
$prompt .= "PENTING: JANGAN gunakan tanda kutip di awal dan akhir teks.";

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
        "temperature" => 0.8,
        "maxOutputTokens" => 1000,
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

$generatedText = $candidate['content']['parts'][0]['text'] ?? '';

if (empty($generatedText)) {
    if (isset($candidate['finishReason']) && $candidate['finishReason'] === 'SAFETY') {
        echo json_encode(['success' => false, 'message' => 'Konten diblokir oleh filter keamanan AI.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'AI menghasilkan teks kosong.']);
    }
    exit;
}

echo json_encode([
    'success' => true,
    'narrative' => trim($generatedText)
]);
