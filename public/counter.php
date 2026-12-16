<?php
// 訪問者数のカウンター（本番 iCLUSTA+ で動く。トップページの下の帯から呼ぶ）
// - POST で呼ぶと 1 増やして、今の数を返す。GET で呼ぶと、今の数を返すだけ
// - 数は同じフォルダの visitor-count.txt に記録する。本番用の zip にこのファイルは入らないので、
//   本番に送り直しても数は消えない（サーバーの visitor-count.txt は消さないこと）
// - 記録のファイルがまだないときは START（前のサイトの数。運営者によると約7,000）から始める
// - サーバーの PHP の版が分からないので、古い PHP でも動く書き方にしている
define('COUNTER_START', 7000);
define('COUNTER_FILE', dirname(__FILE__) . '/visitor-count.txt');

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

function counter_fail($reason)
{
    http_response_code(500);
    echo json_encode(array('error' => $reason));
    exit;
}

$method = isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : 'GET';
if ($method !== 'GET' && $method !== 'POST') {
    http_response_code(405);
    header('Allow: GET, POST');
    echo json_encode(array('error' => 'method'));
    exit;
}
$countUp = ($method === 'POST');

$fp = @fopen(COUNTER_FILE, 'c+');
if (!$fp) {
    counter_fail('open');
}
// 同時に来ても数がずれないよう、読み書きの間はファイルに鍵をかける
if (!flock($fp, $countUp ? LOCK_EX : LOCK_SH)) {
    fclose($fp);
    counter_fail('lock');
}

$raw = trim(stream_get_contents($fp));
if ($raw === '') {
    $count = COUNTER_START;
} elseif (ctype_digit($raw)) {
    $count = (int) $raw;
} else {
    // 中身が数字でなければ、上書きして数を失わないよう、何もせずに止める
    flock($fp, LOCK_UN);
    fclose($fp);
    counter_fail('data');
}

if ($countUp) {
    $count++;
    rewind($fp);
    if (!ftruncate($fp, 0) || fwrite($fp, (string) $count) === false) {
        flock($fp, LOCK_UN);
        fclose($fp);
        counter_fail('write');
    }
    fflush($fp);
}

flock($fp, LOCK_UN);
fclose($fp);

echo json_encode(array('count' => $count));
