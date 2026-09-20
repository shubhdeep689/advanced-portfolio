
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">

    <title>Paper Game</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div id="game-wrapper">

        <canvas id="gameCanvas"></canvas>

        <div id="hud">
            <div class="hud-item">
                <span>PLAYERS</span>
                <strong id="playersLeft">0</strong>
            </div>

            <div class="hud-item">
                <span>AREA</span>
                <strong id="area">0%</strong>
            </div>

            <div class="hud-item">
                <span>SCORE</span>
                <strong id="score">0</strong>
            </div>
        </div>

        <div id="message" class="hidden">
            <h1>GAME OVER</h1>
            <p id="messageText">You crashed!</p>
            <button id="restartButton">PLAY AGAIN</button>
        </div>

    </div>
    <script src="territory.js"></script>
    <script src="game.js"></script>

</body>
</html>
