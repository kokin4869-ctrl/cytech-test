<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php');
    exit;
}

$keys = ['name', 'companyName', 'email', 'age', 'message'];
$data = [];
foreach ($keys as $key) {
    $raw = $_POST[$key] ?? '';
    $data[$key] = is_string($raw) ? trim($raw) : '';
    if ($data[$key] === '') {
        http_response_code(400);
        echo '<!DOCTYPE html><html lang="ja"><head><meta charset="UTF-8"><title>Error</title></head><body><p>' . '&#24517;&#38920;&#38917;&#30446;&#12364;&#26410;&#20837;&#21147;&#12391;&#12377;&#12290;&#20837;&#21147;&#20869;&#23481;&#12434;&#12372;&#30906;&#35469;&#12367;&#12384;&#12373;&#12356;&#12290;' . '</p><p><a href="contact.php">&#25147;&#12427;</a></p></body></html>';
        exit;
    }
}

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>&#12362;&#21839;&#12356;&#21512;&#12431;&#12379;&#12501;&#12457;&#12540;&#12512; - &#30906;&#35469;&#30011;&#38754;</title>
    <link rel="stylesheet" href="style.css">
    
</head>
<body>
    <header>
        <h2>&#12362;&#21839;&#12356;&#21512;&#12431;&#12379;&#12501;&#12457;&#12540;&#12512; - &#30906;&#35469;&#30011;&#38754;</h2>
    </header>
    <div class="layout">
        <aside class="sidebar">
            <ul>
                <li><a href="#">&#12488;&#12483;&#12503;&#12506;&#12540;&#12472;</a></li>
                <li><a href="#">&#20154;&#27671;&#25237;&#31295;</a></li>
                <li><a href="#">&#12456;&#12531;&#12472;&#12491;&#12450;&#12362;&#12377;&#12377;&#12417;&#21830;&#21697;</a></li>
                <li><a href="#">&#12456;&#12531;&#12472;&#12491;&#12450;&#12362;&#12377;&#12377;&#12417;&#35352;&#20107;</a></li>
                <li><a href="#">&#25237;&#31295;&#12506;&#12540;&#12472;</a></li>
            </ul>
        </aside>
        <main>
            <table class="confirm-table">
                    <tr>
                        <th>&#12362;&#21517;&#21069;</th>
                        <td><?= h($data['name']) ?></td>
                    </tr>
                    <tr>
                        <th>&#20250;&#31038;&#21517;</th>
                        <td><?= h($data['companyName']) ?></td>
                    </tr>
                    <tr>
                        <th>&#12513;&#12540;&#12523;&#12450;&#12489;&#12524;&#12473;</th>
                        <td><?= h($data['email']) ?></td>
                    </tr>
                    <tr>
                        <th>&#24180;&#40802;</th>
                        <td><?= h($data['age']) ?></td>
                    </tr>
                    <tr>
                        <th>&#12362;&#21839;&#12356;&#21512;&#12431;&#12379;&#20869;&#23481;</th>
                        <td><?= h($data['message']) ?></td>
                    </tr>
            </table>
            <div class="actions">
                <button type="button" onclick="history.back()">&#25147;&#12427;</button>
                <form action="send.php" method="post">
                    <input type="hidden" name="name" value="<?= h($data['name']) ?>">
                    <input type="hidden" name="companyName" value="<?= h($data['companyName']) ?>">
                    <input type="hidden" name="email" value="<?= h($data['email']) ?>">
                    <input type="hidden" name="age" value="<?= h($data['age']) ?>">
                    <input type="hidden" name="message" value="<?= h($data['message']) ?>">
                    <input type="submit" value="&#36865;&#20449;">
                </form>
            </div>
        </main>
    </div>
    <footer></footer>
</body>
</html>
