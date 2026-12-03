<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$countries = [
    ['Afghanistan', 'af', 'asia_central'],
    ['Afrika Selatan', 'za', 'east_africa'],
    ['Albania', 'al', 'europe_south'],
    ['Aljazair', 'dz', 'north_africa'],
    ['Amerika Serikat', 'us', 'americas_north'],
    ['Andorra', 'ad', 'europe_south'],
    ['Angola', 'ao', 'west_africa'],
    ['Antigua dan Barbuda', 'ag', 'caribbean'],
    ['Arab Saudi', 'sa', 'middle_east'],
    ['Argentina', 'ar', 'americas_south'],
    ['Armenia', 'am', 'asia_west'],
    ['Australia', 'au', 'oceania'],
    ['Austria', 'at', 'europe_west'],
    ['Azerbaijan', 'az', 'asia_west'],
    ['Bahamas', 'bs', 'caribbean'],
    ['Bahrain', 'bh', 'middle_east'],
    ['Bangladesh', 'bd', 'asia_south'],
    ['Barbados', 'bb', 'caribbean'],
    ['Belanda', 'nl', 'europe_west'],
    ['Belarus', 'by', 'europe_east'],
    ['Belgia', 'be', 'europe_west'],
    ['Belize', 'bz', 'americas_central'],
    ['Benin', 'bj', 'west_africa'],
    ['Bhutan', 'bt', 'asia_south'],
    ['Bolivia', 'bo', 'americas_south'],
    ['Bosnia dan Herzegovina', 'ba', 'europe_south'],
    ['Botswana', 'bw', 'east_africa'],
    ['Brasil', 'br', 'americas_south'],
    ['Brunei Darussalam', 'bn', 'sea'],
    ['Bulgaria', 'bg', 'europe_east'],
    ['Burkina Faso', 'bf', 'west_africa'],
    ['Burundi', 'bi', 'east_africa'],
    ['Cabo Verde', 'cv', 'west_africa'],
    ['Ceko', 'cz', 'europe_east'],
    ['Chad', 'td', 'west_africa'],
    ['Chili', 'cl', 'americas_south'],
    ['Denmark', 'dk', 'nordic'],
    ['Djibouti', 'dj', 'east_africa'],
    ['Dominika', 'dm', 'caribbean'],
    ['Ekuador', 'ec', 'americas_south'],
    ['El Salvador', 'sv', 'americas_central'],
    ['Eritrea', 'er', 'east_africa'],
    ['Estonia', 'ee', 'nordic'],
    ['Eswatini', 'sz', 'east_africa'],
    ['Etiopia', 'et', 'east_africa'],
    ['Fiji', 'fj', 'oceania'],
    ['Filipina', 'ph', 'sea'],
    ['Finlandia', 'fi', 'nordic'],
    ['Gabon', 'ga', 'west_africa'],
    ['Gambia', 'gm', 'west_africa'],
    ['Georgia', 'ge', 'asia_west'],
    ['Ghana', 'gh', 'west_africa'],
    ['Grenada', 'gd', 'caribbean'],
    ['Guatemala', 'gt', 'americas_central'],
    ['Guinea', 'gn', 'west_africa'],
    ['Guinea Khatulistiwa', 'gq', 'west_africa'],
    ['Guinea-Bissau', 'gw', 'west_africa'],
    ['Guyana', 'gy', 'americas_south'],
    ['Haiti', 'ht', 'caribbean'],
    ['Hong Kong', 'hk', 'asia_east'],
    ['Honduras', 'hn', 'americas_central'],
    ['Hungaria', 'hu', 'europe_east'],
    ['India', 'in', 'asia_south'],
    ['Indonesia', 'id', 'sea'],
    ['Irak', 'iq', 'middle_east'],
    ['Iran', 'ir', 'middle_east'],
    ['Irlandia', 'ie', 'europe_west'],
    ['Islandia', 'is', 'nordic'],
    ['Israel', 'il', 'middle_east'],
    ['Italia', 'it', 'europe_south'],
    ['Jamaika', 'jm', 'caribbean'],
    ['Jepang', 'jp', 'asia_east'],
    ['Jerman', 'de', 'europe_west'],
    ['Kamboja', 'kh', 'sea'],
    ['Kamerun', 'cm', 'west_africa'],
    ['Kanada', 'ca', 'americas_north'],
    ['Kazakhstan', 'kz', 'asia_central'],
    ['Kenya', 'ke', 'east_africa'],
    ['Kepulauan Marshall', 'mh', 'oceania'],
    ['Kepulauan Solomon', 'sb', 'oceania'],
    ['Kirgizstan', 'kg', 'asia_central'],
    ['Kiribati', 'ki', 'oceania'],
    ['Kolombia', 'co', 'americas_south'],
    ['Komoro', 'km', 'east_africa'],
    ['Korea Selatan', 'kr', 'asia_east'],
    ['Korea Utara', 'kp', 'asia_east'],
    ['Kosovo', 'xk', 'europe_south'],
    ['Kosta Rika', 'cr', 'americas_central'],
    ['Kroasia', 'hr', 'europe_south'],
    ['Kuba', 'cu', 'caribbean'],
    ['Kuwait', 'kw', 'middle_east'],
    ['Laos', 'la', 'sea'],
    ['Latvia', 'lv', 'nordic'],
    ['Lebanon', 'lb', 'middle_east'],
    ['Lesotho', 'ls', 'east_africa'],
    ['Liberia', 'lr', 'west_africa'],
    ['Libya', 'ly', 'north_africa'],
    ['Liechtenstein', 'li', 'europe_west'],
    ['Lituania', 'lt', 'nordic'],
    ['Luksemburg', 'lu', 'europe_west'],
    ['Madagaskar', 'mg', 'east_africa'],
    ['Makedonia Utara', 'mk', 'europe_south'],
    ['Maladewa', 'mv', 'asia_south'],
    ['Malawi', 'mw', 'east_africa'],
    ['Malaysia', 'my', 'sea'],
    ['Mali', 'ml', 'west_africa'],
    ['Malta', 'mt', 'europe_south'],
    ['Maroko', 'ma', 'north_africa'],
    ['Mauritania', 'mr', 'west_africa'],
    ['Mauritius', 'mu', 'east_africa'],
    ['Meksiko', 'mx', 'americas_north'],
    ['Mikronesia', 'fm', 'oceania'],
    ['Moldova', 'md', 'europe_east'],
    ['Monako', 'mc', 'europe_west'],
    ['Mongolia', 'mn', 'asia_east'],
    ['Montenegro', 'me', 'europe_south'],
    ['Mozambik', 'mz', 'east_africa'],
    ['Myanmar', 'mm', 'sea'],
    ['Namibia', 'na', 'east_africa'],
    ['Nauru', 'nr', 'oceania'],
    ['Nepal', 'np', 'asia_south'],
    ['Niger', 'ne', 'west_africa'],
    ['Nigeria', 'ng', 'west_africa'],
    ['Nikaragua', 'ni', 'americas_central'],
    ['Niue', 'nu', 'oceania'],
    ['Norwegia', 'no', 'nordic'],
    ['Oman', 'om', 'middle_east'],
    ['Pakistan', 'pk', 'asia_south'],
    ['Palau', 'pw', 'oceania'],
    ['Palestina', 'ps', 'middle_east'],
    ['Panama', 'pa', 'americas_central'],
    ['Papua Nugini', 'pg', 'oceania'],
    ['Paraguay', 'py', 'americas_south'],
    ['Pantai Gading', 'ci', 'west_africa'],
    ['Peru', 'pe', 'americas_south'],
    ['Polandia', 'pl', 'europe_east'],
    ['Portugal', 'pt', 'europe_south'],
    ['Qatar', 'qa', 'middle_east'],
    ['Republik Afrika Tengah', 'cf', 'west_africa'],
    ['Republik Demokratik Kongo', 'cd', 'west_africa'],
    ['Republik Dominika', 'do', 'caribbean'],
    ['Republik Kongo', 'cg', 'west_africa'],
    ['Rumania', 'ro', 'europe_east'],
    ['Rusia', 'ru', 'europe_east'],
    ['Rwanda', 'rw', 'east_africa'],
    ['Saint Kitts dan Nevis', 'kn', 'caribbean'],
    ['Saint Lucia', 'lc', 'caribbean'],
    ['Saint Vincent dan Grenadines', 'vc', 'caribbean'],
    ['Samoa', 'ws', 'oceania'],
    ['San Marino', 'sm', 'europe_south'],
    ['Sao Tome dan Principe', 'st', 'west_africa'],
    ['Selandia Baru', 'nz', 'oceania'],
    ['Senegal', 'sn', 'west_africa'],
    ['Serbia', 'rs', 'europe_south'],
    ['Seychelles', 'sc', 'east_africa'],
    ['Sierra Leone', 'sl', 'west_africa'],
    ['Singapura', 'sg', 'sea'],
    ['Siprus', 'cy', 'europe_south'],
    ['Slovakia', 'sk', 'europe_east'],
    ['Slovenia', 'si', 'europe_south'],
    ['Somalia', 'so', 'east_africa'],
    ['Spanyol', 'es', 'europe_south'],
    ['Sri Lanka', 'lk', 'asia_south'],
    ['Sudan', 'sd', 'north_africa'],
    ['Sudan Selatan', 'ss', 'east_africa'],
    ['Suriname', 'sr', 'americas_south'],
    ['Suriah', 'sy', 'middle_east'],
    ['Swedia', 'se', 'nordic'],
    ['Swiss', 'ch', 'europe_west'],
    ['Taiwan', 'tw', 'asia_east'],
    ['Tajikistan', 'tj', 'asia_central'],
    ['Tanzania', 'tz', 'east_africa'],
    ['Thailand', 'th', 'sea'],
    ['Tiongkok', 'cn', 'asia_east'],
    ['Timor-Leste', 'tl', 'sea'],
    ['Togo', 'tg', 'west_africa'],
    ['Tonga', 'to', 'oceania'],
    ['Trinidad dan Tobago', 'tt', 'caribbean'],
    ['Tunisia', 'tn', 'north_africa'],
    ['Turki', 'tr', 'middle_east'],
    ['Turkmenistan', 'tm', 'asia_central'],
    ['Tuvalu', 'tv', 'oceania'],
    ['Uganda', 'ug', 'east_africa'],
    ['Ukraina', 'ua', 'europe_east'],
    ['Uni Emirat Arab', 'ae', 'middle_east'],
    ['Uruguay', 'uy', 'americas_south'],
    ['Uzbekistan', 'uz', 'asia_central'],
    ['Vanuatu', 'vu', 'oceania'],
    ['Vatikan', 'va', 'europe_south'],
    ['Venezuela', 've', 'americas_south'],
    ['Vietnam', 'vn', 'sea'],
    ['Britania Raya', 'gb', 'europe_west'],
    ['Yaman', 'ye', 'middle_east'],
    ['Yordania', 'jo', 'middle_east'],
    ['Yunani', 'gr', 'europe_south'],
    ['Zambia', 'zm', 'east_africa'],
    ['Zimbabwe', 'zw', 'east_africa']
];

usort($countries, fn($a, $b) => strcmp($a[0], $b[0]));

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function resetGame() {
    unset($_SESSION['game']);
}

function startGame($mode, $countries) {
    $mode = (int)$mode;
    if (!in_array($mode, [25, 50, 100, 197], true)) {
        $mode = 25;
    }

    $pool = $countries;
    shuffle($pool);
    $selected = array_slice($pool, 0, min($mode, count($pool)));
    $questions = [];

    foreach ($selected as $country) {
        $sameRegion = array_values(array_filter(
            $countries,
            fn($c) => $c[2] === $country[2] && $c[1] !== $country[1]
        ));

        $diffRegion = array_values(array_filter(
            $countries,
            fn($c) => $c[2] !== $country[2] && $c[1] !== $country[1]
        ));

        shuffle($sameRegion);
        shuffle($diffRegion);

        $wrongChoices = array_merge(
            array_slice($sameRegion, 0, 3),
            array_slice($diffRegion, 0, max(0, 3 - count(array_slice($sameRegion, 0, 3))))
        );

        if (count($wrongChoices) < 3) {
            $fallback = array_values(array_filter($countries, fn($c) => $c[1] !== $country[1]));
            shuffle($fallback);
            $wrongChoices = array_slice($fallback, 0, 3);
        }

        shuffle($wrongChoices);
        $choices = array_slice($wrongChoices, 0, 3);
        $choices[] = $country;
        shuffle($choices);

        $correctIndex = 0;
        foreach ($choices as $idx => $choice) {
            if ($choice[1] === $country[1]) {
                $correctIndex = $idx;
                break;
            }
        }

        $cleanChoices = array_map(fn($c) => [$c[0], $c[1]], $choices);
        $cleanCountry = [$country[0], $country[1]];

        $questions[] = [
            'country' => $cleanCountry,
            'choices' => $cleanChoices,
            'correct_index' => $correctIndex
        ];
    }

    $_SESSION['game'] = [
        'mode' => count($questions),
        'questions' => $questions,
        'current' => 0,
        'score' => 0,
        'answered' => 0,
        'finished' => false,
        'last_feedback' => ''
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $selfFile = basename($_SERVER['PHP_SELF']);

    if ($action === 'start') {
        startGame($_POST['mode'] ?? 25, $countries);
        header('Location: ' . $selfFile);
        exit;
    }

    if ($action === 'restart') {
        $mode = $_SESSION['game']['mode'] ?? 25;
        startGame($mode, $countries);
        header('Location: ' . $selfFile);
        exit;
    }

    if ($action === 'menu') {
        resetGame();
        header('Location: ' . $selfFile);
        exit;
    }

    if ($action === 'answer') {
        if (isset($_SESSION['game'])) {
            $game = &$_SESSION['game'];
            $index = (int)$game['current'];
            $questions = $game['questions'];

            if (!$game['finished'] && isset($questions[$index]) && isset($_POST['answer_index'])) {
                $question = $questions[$index];
                $selectedIndex = (int)$_POST['answer_index'];
                $correctIndex = (int)$question['correct_index'];

                $game['answered']++;
                if ($selectedIndex === $correctIndex) {
                    $game['score'] += 10;
                    $game['last_feedback'] = 'correct';
                } else {
                    $game['last_feedback'] = 'wrong';
                }
                
                $game['current']++;
                if ($game['current'] >= count($questions)) {
                    $game['finished'] = true;
                }
            }
        }
        header('Location: ' . $selfFile);
        exit;
    }
}

$game = $_SESSION['game'] ?? null;
$hasGame = is_array($game);
$isFinished = $hasGame && $game['finished'];
$currentQuestion = null;
$feedback = '';

if ($hasGame) {
    $feedback = $game['last_feedback'] ?? '';
    $_SESSION['game']['last_feedback'] = '';

    if (!$isFinished) {
        $currentIndex = (int)$game['current'];
        if (isset($game['questions'][$currentIndex])) {
            $currentQuestion = $game['questions'][$currentIndex];
        } else {
            $_SESSION['game']['finished'] = true;
            $isFinished = true;
        }
    }
}

$mode = $hasGame ? (int)$game['mode'] : 25;
$score = $hasGame ? (int)$game['score'] : 0;
$answered = $hasGame ? (int)$game['answered'] : 0;
$currentNumber = $hasGame ? min((int)$game['current'] + 1, $mode) : 1;
$progress = ($hasGame && $mode > 0) ? min(100, ($answered / $mode) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GuessFlag - Tebak Bendera</title>
<style>
* { box-sizing: border-box; }
html { min-height: 100%; -webkit-text-size-adjust: 100%; }
body {
    margin: 0;
    min-height: 100vh;
    min-height: 100dvh;
    padding: 20px 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: Arial, sans-serif;
    color: white;
    background: linear-gradient(135deg, #101e46, #0876b8);
}
.container {
    width: 100%;
    max-width: 680px;
    padding: 30px;
    text-align: center;
    background: rgba(255,255,255,.16);
    border: 1px solid rgba(255,255,255,.25);
    border-radius: 24px;
    box-shadow: 0 15px 40px rgba(0,0,0,.25);
}
h1 { margin: 0 0 8px; color: #ffd45c; font-size: 38px; }
h2 { margin: 12px 0 22px; font-size: 23px; }
.subtitle { margin-bottom: 24px; line-height: 1.5; }
.mode-grid, .choices {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}
button {
    border: 0;
    border-radius: 12px;
    padding: 15px 12px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: .2s;
    touch-action: manipulation;
    -webkit-tap-highlight-color: transparent;
}
button:hover { transform: translateY(-2px); filter: brightness(1.05); }
.mode-button, .choice-button {
    background: #fff;
    color: #18345b;
    min-height: 60px;
    width: 100%;
}
.main-button {
    display: inline-block;
    width: 100%;
    margin-top: 18px;
    padding: 15px;
    background: #ffd45c;
    color: #26344f;
}
.stats {
    display: flex;
    justify-content: space-around;
    flex-wrap: wrap;
    gap: 10px;
    margin: 20px 0;
    padding: 15px 10px;
    border-radius: 12px;
    background: rgba(0,0,0,.20);
    font-weight: bold;
}
.progress {
    height: 10px;
    overflow: hidden;
    margin: 15px 0 22px;
    border-radius: 20px;
    background: rgba(255,255,255,.3);
}
.progress-bar { height: 100%; background: #ffd45c; transition: width .25s; }
.flag-image {
    display: block;
    width: min(320px, 100%);
    height: 190px;
    object-fit: contain;
    margin: 25px auto;
    padding: 8px;
    background: rgba(255,255,255,.08);
    border-radius: 12px;
}
.question { font-size: 21px; margin: 12px 0; }
.feedback { margin: 15px 0; padding: 12px; border-radius: 10px; background: rgba(0,0,0,.2); font-weight: bold; }
.correct { color: #a8ffbd; }
.wrong { color: #ffd0d0; }
.small { font-size: 13px; opacity: .9; line-height: 1.5; }
.settings-button {
    display: block;
    width: 100%;
    margin-top: 15px;
    background: rgba(255,255,255,.2);
    color: white;
    border: 1px solid rgba(255,255,255,.4);
}
.modal {
    display: none;
    position: fixed;
    z-index: 100;
    inset: 0;
    background: rgba(0,0,0,.75);
    align-items: center;
    justify-content: center;
    padding: 15px;
}
.modal-content {
    width: 100%;
    max-width: 380px;
    padding: 25px;
    text-align: center;
    background: #18345b;
    border-radius: 18px;
    box-shadow: 0 10px 35px rgba(0,0,0,.4);
}
.modal-content h2 { color: #ffd45c; }
.setting-action { width: 100%; margin-top: 12px; min-height: 50px; }
.restart-button { background: #ffd45c; color: #18345b; }
.menu-button { background: white; color: #18345b; }
.close-button { background: #d9534f; color: white; }

.library-main-button {
    display: block;
    width: 100%;
    margin-top: 15px;
    background: rgba(255, 255, 255, 0.2);
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.4);
    font-size: 16px;
    font-weight: bold;
    min-height: 50px;
}
.highscore-display {
    margin: 15px 0;
    padding: 10px;
    background: rgba(0,0,0,0.25);
    border-radius: 12px;
    font-size: 15px;
    font-weight: bold;
    color: #ffd45c;
}

.library-modal-content {
    width: 100%;
    max-width: 500px;
    max-height: 80vh;
    padding: 20px;
    text-align: center;
    background: #18345b;
    border-radius: 18px;
    box-shadow: 0 10px 35px rgba(0,0,0,.4);
    display: flex;
    flex-direction: column;
}
.library-modal-content h2 {
    color: #ffd45c;
    margin-top: 0;
    margin-bottom: 12px;
}
.library-scroll {
    overflow-y: auto;
    text-align: left;
    background: rgba(0, 0, 0, 0.2);
    border-radius: 12px;
    padding: 12px;
    margin-bottom: 15px;
    border: 1px solid rgba(255, 255, 255, 0.15);
    flex-grow: 1;
}
.library-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(135px, 1fr));
    gap: 8px;
}
.library-item {
    display: flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.1);
    padding: 6px 10px;
    border-radius: 8px;
    font-size: 13px;
}
.library-item img {
    width: 24px;
    height: 16px;
    object-fit: cover;
    border-radius: 2px;
    flex-shrink: 0;
}

@media screen and (max-width: 600px) {
    body { padding: 12px; }
    .container { padding: 22px 15px; border-radius: 18px; }
    h1 { font-size: 30px; }
    h2 { font-size: 20px; }
    .stats { display: grid; grid-template-columns: 1fr; font-size: 14px; }
    .flag-image { height: 155px; }
    button { font-size: 14px; min-height: 55px; }
    .question { font-size: 18px; }
}
</style>
</head>
<body>
<div class="container">
<h1>🌍 GuessFlag</h1>
<h2>Tebak Bendera Negara!</h2>

<?php if (!$hasGame): ?>
<p class="subtitle">Pilih jumlah soal, lalu tebak bendera dari berbagai wilayah di dunia.</p>

<div class="highscore-display" id="menuHighScore">
    🏆 High Score: <span id="hsValue">0</span> Poin
</div>

<form method="POST">
<input type="hidden" name="action" value="start">
<div class="mode-grid">
<button class="mode-button" type="submit" name="mode" value="25">25 Soal</button>
<button class="mode-button" type="submit" name="mode" value="50">50 Soal</button>
<button class="mode-button" type="submit" name="mode" value="100">100 Soal</button>
<button class="mode-button" type="submit" name="mode" value="197">197 Soal</button>
</div>
</form>

<button class="library-main-button" type="button" onclick="openLibrary()">
    📖 Library (197 Wilayah)
</button>

<?php elseif ($isFinished): ?>
<h2>🎉 Permainan Selesai!</h2>
<div class="stats">
<span>🏆 Skor Akhir: <?= h($score) ?></span>
<span>📝 Terjawab: <?= h($answered) ?>/<?= h($mode) ?></span>
</div>

<div class="highscore-display" id="finalHighScoreNotice" style="display:none;">
    🌟 <b>Rekor Baru (High Score)!</b>
</div>

<p>Kamu telah menyelesaikan permainan GuessFlag!</p>
<form method="POST">
<button class="main-button" type="submit" name="action" value="restart">🔄 MAIN LAGI</button>
<button class="settings-button" type="submit" name="action" value="menu">🏠 KEMBALI KE MENU</button>
</form>

<?php elseif ($currentQuestion !== null): ?>
<div class="stats">
<span>🏆 Skor: <?= h($score) ?></span>
<span>📝 Soal: <?= h($currentNumber) ?>/<?= h($mode) ?></span>
</div>

<div class="progress">
<div class="progress-bar" style="width:<?= h($progress) ?>%"></div>
</div>

<?php if ($feedback === 'correct'): ?>
<div class="feedback correct">✅ Benar! Kamu mendapatkan 10 poin.</div>
<?php elseif ($feedback === 'wrong'): ?>
<div class="feedback wrong">❌ Jawaban salah! Tetap semangat.</div>
<?php endif; ?>

<p class="question">Bendera negara/wilayah manakah ini?</p>

<?php
$flagCode = strtolower((string)$currentQuestion['country'][1]);
?>

<img class="flag-image" src="https://flagcdn.com/w640/<?= h($flagCode) ?>.png" alt="Bendera wilayah" onerror="this.onerror=null;this.alt='Bendera gagal dimuat.';this.style.display='none';">

<form method="POST">
<input type="hidden" name="action" value="answer">
<div class="choices">
<?php foreach ($currentQuestion['choices'] as $index => $choice): ?>
<button class="choice-button" type="submit" name="answer_index" value="<?= $index ?>">
<?= h($choice[0]) ?>
</button>
<?php endforeach; ?>
</div>
</form>

<button class="settings-button" type="button" onclick="openSettings()">⚙️ PENGATURAN</button>
<p class="small">Jawaban benar: +10 poin. Jawaban salah: 0 poin.</p>
<?php endif; ?>
</div>

<!-- POPUP LIBRARY -->
<div class="modal" id="libraryModal">
<div class="library-modal-content">
<h2>📖 Library (197 Wilayah)</h2>
<div class="library-scroll">
    <div class="library-grid">
        <?php foreach ($countries as $c): ?>
            <div class="library-item">
                <img src="https://flagcdn.com/w40/<?= h(strtolower($c[1])) ?>.png" alt="<?= h($c[0]) ?>" loading="lazy" onerror="this.style.display='none';">
                <span><?= h($c[0]) ?></span>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<button class="setting-action close-button" type="button" onclick="closeLibrary()">Tutup</button>
</div>
</div>

<!-- POPUP PENGATURAN -->
<div class="modal" id="settingsModal">
<div class="modal-content">
<h2>⚙️ Pengaturan</h2>
<p>Apa yang ingin kamu lakukan?</p>
<form method="POST">
<button class="setting-action restart-button" type="submit" name="action" value="restart">🔄 Ulangi dari Awal</button>
<button class="setting-action menu-button" type="submit" name="action" value="menu">🏠 Kembali ke Menu</button>
</form>
<button class="setting-action close-button" type="button" onclick="closeSettings()">Tutup Pengaturan</button>
</div>
</div>

<script>
const gameFeedback = "<?= $feedback ?>";
const isFinished = <?= $isFinished ? 'true' : 'false' ?>;
const currentScore = <?= $score ?>;

window.addEventListener('DOMContentLoaded', () => {
    let highScore = localStorage.getItem('guessflag_highscore') || 0;
    
    if (isFinished) {
        if (currentScore > highScore) {
            highScore = currentScore;
            localStorage.setItem('guessflag_highscore', highScore);
            document.getElementById('finalHighScoreNotice').style.display = 'block';
        }
    }
    
    const hsElement = document.getElementById('hsValue');
    if (hsElement) {
        hsElement.textContent = highScore;
    }

    if (gameFeedback === 'correct') {
        playCorrectSound();
    } else if (gameFeedback === 'wrong') {
        playWrongSound();
    }
});

function playCorrectSound() {
    try {
        const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
        const osc = audioCtx.createOscillator();
        const gain = audioCtx.createGain();
        osc.type = 'sine';
        osc.frequency.setValueAtTime(587.33, audioCtx.currentTime);
        osc.frequency.setValueAtTime(880, audioCtx.currentTime + 0.1);
        gain.gain.setValueAtTime(0.1, audioCtx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.0001, audioCtx.currentTime + 0.3);
        osc.connect(gain);
        gain.connect(audioCtx.destination);
        osc.start();
        osc.stop(audioCtx.currentTime + 0.3);
    } catch(e) {}
}

function playWrongSound() {
    try {
        const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
        const osc = audioCtx.createOscillator();
        const gain = audioCtx.createGain();
        osc.type = 'sawtooth';
        osc.frequency.setValueAtTime(220, audioCtx.currentTime);
        osc.frequency.setValueAtTime(164.81, audioCtx.currentTime + 0.15);
        gain.gain.setValueAtTime(0.1, audioCtx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.0001, audioCtx.currentTime + 0.35);
        osc.connect(gain);
        gain.connect(audioCtx.destination);
        osc.start();
        osc.stop(audioCtx.currentTime + 0.35);
    } catch(e) {}
}

function openLibrary() {
    document.getElementById('libraryModal').style.display = 'flex';
}

function closeLibrary() {
    document.getElementById('libraryModal').style.display = 'none';
}

function openSettings() {
    document.getElementById('settingsModal').style.display = 'flex';
}

function closeSettings() {
    document.getElementById('settingsModal').style.display = 'none';
}

window.addEventListener('click', function(event) {
    const libModal = document.getElementById('libraryModal');
    const setModal = document.getElementById('settingsModal');
    if (event.target === libModal) {
        closeLibrary();
    }
    if (event.target === setModal) {
        closeSettings();
    }
});
</script>
</body>
</html>
