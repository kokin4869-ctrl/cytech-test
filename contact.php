<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>&#12362;&#21839;&#12356;&#21512;&#12431;&#12379;&#12501;&#12457;&#12540;&#12512;</title>
    <link rel="stylesheet" href="style.css">
    <script src="style.js" defer></script>
</head>
<body>
    <header>
        <h2>&#12362;&#21839;&#12356;&#21512;&#12431;&#12379;&#12501;&#12457;&#12540;&#12512;</h2>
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
            <form id="contactForm" action="confirm.php" method="post" novalidate>
                <table class="contact-table">
                    <tr>
                        <th><label for="name">&#12362;&#21517;&#21069;</label></th>
                        <td><input type="text" id="name" name="name" size="40"></td>
                    </tr>
                    <tr>
                        <th><label for="companyName">&#20250;&#31038;&#21517;</label></th>
                        <td><input type="text" id="companyName" name="companyName" size="40"></td>
                    </tr>
                    <tr>
                        <th><label for="email">&#12513;&#12540;&#12523;&#12450;&#12489;&#12524;&#12473;</label></th>
                        <td><input type="text" id="email" name="email" size="40"></td>
                    </tr>
                    <tr>
                        <th><label for="age">&#24180;&#40802;</label></th>
                        <td><input type="text" id="age" name="age" size="40"></td>
                    </tr>
                    <tr>
                        <th><label for="message">&#12362;&#21839;&#12356;&#21512;&#12431;&#12379;&#20869;&#23481;</label></th>
                        <td><textarea id="message" name="message" rows="6" cols="40" placeholder="&#12362;&#21839;&#12356;&#21512;&#12431;&#12379;&#20869;&#23481;"></textarea></td>
                    </tr>
                </table>
                <input type="submit" value="&#36865;&#20449;">
            </form>
        </main>
    </div>
    <footer>
        <p>&#27178;&#12398;&#12508;&#12479;&#12531;&#12434;&#25276;&#12377;&#12392;footer&#12398;&#32972;&#26223;&#33394;&#12364;&#22793;&#12431;&#12426;&#12414;&#12377;&#12290;</p>
        <button type="button" id="colorButton">&#25276;&#12375;&#12390;&#12415;&#12390;&#12397;&#65281;</button>
    </footer>
</body>
</html>
