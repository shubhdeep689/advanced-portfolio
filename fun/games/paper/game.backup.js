
const canvas =
    document.getElementById(
        "gameCanvas"
    );

const ctx =
    canvas.getContext("2d");


const areaDisplay =
    document.getElementById(
        "area"
    );

const scoreDisplay =
    document.getElementById(
        "score"
    );

const playersLeftDisplay =
    document.getElementById(
        "playersLeft"
    );


const message =
    document.getElementById(
        "message"
    );

const messageText =
    document.getElementById(
        "messageText"
    );

const restartButton =
    document.getElementById(
        "restartButton"
    );


/* =========================================================
   WORLD
   ========================================================= */

const WORLD_WIDTH = 2000;
const WORLD_HEIGHT = 2000;

const GRID_SIZE = 10;


/* =========================================================
   PLAYER SETTINGS
   ========================================================= */

const PLAYER_SIZE = 14;

const PLAYER_SPEED = 3;

const BASE_SIZE = 180;

const TRAIL_WIDTH = 8;

const SELF_COLLISION_IGNORE = 10;


/* =========================================================
   DIRECTIONS
   ========================================================= */

const directions = {

    up: {
        x: 0,
        y: -1
    },

    down: {
        x: 0,
        y: 1
    },

    left: {
        x: -1,
        y: 0
    },

    right: {
        x: 1,
        y: 0
    }

};


const opposite = {

    up: "down",

    down: "up",

    left: "right",

    right: "left"
};


/* =========================================================
   PLAYERS
   ========================================================= */

let players = [];

let territoryEngine;

let gameOver = false;

let retryTimer = null;

let aiRespawnTimer = null;


/* =========================================================
   CAMERA
   ========================================================= */

let cameraX = 0;
let cameraY = 0;

let screenWidth = 0;
let screenHeight = 0;


/* =========================================================
   CREATE PLAYERS
   ========================================================= */

function createPlayers() {

    return [

        {
            id: 1,

            name: "YOU",

            x: 500,

            y: 500,

            previousX: 500,

            previousY: 500,

            direction: "right",

            nextDirection: "right",

            color: "#3478f6",

            alive: true,

            insideTerritory: true,

            trail: [],

            ai: false
        },


        {
            id: 2,

            name: "RED",

            x: 1500,

            y: 500,

            previousX: 1500,

            previousY: 500,

            direction: "left",

            nextDirection: "left",

            color: "#ef4444",

            alive: true,

            insideTerritory: true,

            trail: [],

            ai: true
        },


        {
            id: 3,

            name: "GREEN",

            x: 500,

            y: 1500,

            previousX: 500,

            previousY: 1500,

            direction: "right",

            nextDirection: "right",

            color: "#22c55e",

            alive: true,

            insideTerritory: true,

            trail: [],

            ai: true
        },


        {
            id: 4,

            name: "PURPLE",

            x: 1500,

            y: 1500,

            previousX: 1500,

            previousY: 1500,

            direction: "left",

            nextDirection: "left",

            color: "#a855f7",

            alive: true,

            insideTerritory: true,

            trail: [],

            ai: true
        }

    ];
}


/* =========================================================
   RESIZE
   ========================================================= */

function resizeCanvas() {

    screenWidth =
        window.innerWidth;

    screenHeight =
        window.innerHeight;


    const dpr =
        Math.min(

            window.devicePixelRatio || 1,

            2
        );


    canvas.width =
        screenWidth * dpr;

    canvas.height =
        screenHeight * dpr;


    canvas.style.width =
        screenWidth + "px";

    canvas.style.height =
        screenHeight + "px";


    ctx.setTransform(

        dpr,
        0,
        0,
        dpr,
        0,
        0
    );
}


/* =========================================================
   RESET
   ========================================================= */

function resetGame() {

    if (retryTimer) {
        clearTimeout(retryTimer);
        retryTimer = null;
    }

    if (aiRespawnTimer) {
        clearTimeout(aiRespawnTimer);
        aiRespawnTimer = null;
    }

    resizeCanvas();


    players =
        createPlayers();


    territoryEngine =
        new TerritoryEngine(

            WORLD_WIDTH,

            WORLD_HEIGHT,

            GRID_SIZE
        );


    /*
       Four starting territories.
    */

    for (
        const player of players
    ) {

        territoryEngine.createInitialBase(

            player.id,

            player.x,

            player.y,

            BASE_SIZE
        );
    }


    gameOver = false;


    message.classList.add(
        "hidden"
    );


    updateCamera();

    updateHUD();
}


/* =========================================================
   GET PLAYER
   ========================================================= */

function getPlayer(
    id
) {

    return players.find(

        player =>
            player.id === id
    );
}


/* =========================================================
   UPDATE CAMERA
   ========================================================= */

function updateCamera() {

    const player =
        getPlayer(1);


    if (
        !player
    ) {

        return;
    }


    cameraX =
        player.x -
        screenWidth / 2;


    cameraY =
        player.y -
        screenHeight / 2;


    if (
        WORLD_WIDTH > screenWidth
    ) {

        cameraX =
            Math.max(

                0,

                Math.min(

                    cameraX,

                    WORLD_WIDTH -
                    screenWidth
                )
            );

    } else {

        cameraX = 0;
    }


    if (
        WORLD_HEIGHT > screenHeight
    ) {

        cameraY =
            Math.max(

                0,

                Math.min(

                    cameraY,

                    WORLD_HEIGHT -
                    screenHeight
                )
            );

    } else {

        cameraY = 0;
    }
}


/* =========================================================
   BACKGROUND
   ========================================================= */

function drawBackground() {

    ctx.clearRect(

        0,

        0,

        screenWidth,

        screenHeight
    );


    ctx.fillStyle =
        "#ffffff";


    ctx.fillRect(

        0,

        0,

        screenWidth,

        screenHeight
    );
}


/* =========================================================
   WORLD
   ========================================================= */

function beginWorld() {

    ctx.save();


    ctx.translate(

        -cameraX,

        -cameraY
    );
}


function endWorld() {

    ctx.restore();
}


/* =========================================================
   WORLD BORDER
   ========================================================= */

function drawWorldBorder() {

    ctx.strokeStyle =
        "#d8d8d8";


    ctx.lineWidth = 4;


    ctx.strokeRect(

        0,

        0,

        WORLD_WIDTH,

        WORLD_HEIGHT
    );
}


/* =========================================================
   DRAW PLAYERS
   ========================================================= */

function drawPlayers() {

    for (
        const player of players
    ) {

        if (
            !player.alive
        ) {

            continue;
        }


        ctx.fillStyle =
            player.color;


        ctx.fillRect(

            player.x -
            PLAYER_SIZE / 2,

            player.y -
            PLAYER_SIZE / 2,

            PLAYER_SIZE,

            PLAYER_SIZE
        );
    }
}


/* =========================================================
   DRAW PLAYER NAMES
   ========================================================= */

function drawPlayerNames() {

    ctx.font =
        "bold 11px Arial";

    ctx.textAlign =
        "center";


    for (
        const player of players
    ) {

        if (
            !player.alive
        ) {

            continue;
        }


        ctx.fillStyle =
            player.color;


        ctx.fillText(

            player.name,

            player.x,

            player.y - 12
        );
    }
}


/* =========================================================
   DISTANCE
   ========================================================= */

function distance(
    a,
    b
) {

    const dx =
        a.x - b.x;

    const dy =
        a.y - b.y;


    return Math.sqrt(

        dx * dx +
        dy * dy
    );
}


/* =========================================================
   POINT → SEGMENT
   ========================================================= */

function pointToSegmentDistance(

    point,
    a,
    b

) {

    const dx =
        b.x - a.x;

    const dy =
        b.y - a.y;


    if (
        dx === 0 &&
        dy === 0
    ) {

        return distance(

            point,

            a
        );
    }


    const t =

        (
            (
                point.x - a.x
            ) * dx

            +

            (
                point.y - a.y
            ) * dy

        )

        /

        (
            dx * dx +
            dy * dy
        );


    const clamped =
        Math.max(

            0,

            Math.min(
                1,
                t
            )
        );


    const closest = {

        x:
            a.x +
            clamped * dx,

        y:
            a.y +
            clamped * dy
    };


    return distance(

        point,

        closest
    );
}


/* =========================================================
   CHECK TRAIL COLLISION
   ========================================================= */

function checkTrailCollision(
    player
) {

    for (
        const owner of players
    ) {

        if (
            !owner.alive
        ) {

            continue;
        }


        if (
            owner.trail.length < 2
        ) {

            continue;
        }


        /*
           Don't check the newest part
           of our own trail.
        */

        let startIndex = 0;


        if (
            owner.id === player.id
        ) {

            startIndex =
                Math.max(

                    0,

                    owner.trail.length -
                    SELF_COLLISION_IGNORE
                );
        }


        const collisionDistance =

            PLAYER_SIZE / 2 +
            TRAIL_WIDTH / 2;


        for (

            let i = 0;

            i <
            owner.trail.length - 1;

            i++

        ) {

            if (
                owner.id === player.id &&
                i >= startIndex
            ) {

                continue;
            }


            const d =

                pointToSegmentDistance(

                    player,

                    owner.trail[i],

                    owner.trail[i + 1]
                );


            if (
                d <=
                collisionDistance
            ) {

                return owner;
            }
        }
    }


    return null;
}


/* =========================================================
   PLAYER COLLISION
   ========================================================= */

function checkPlayerCollision(
    player
) {

    for (
        const other of players
    ) {

        if (
            other.id === player.id
        ) {

            continue;
        }


        if (
            !other.alive
        ) {

            continue;
        }


        if (
            distance(
                player,
                other
            ) <
            PLAYER_SIZE
        ) {

            return other;
        }
    }


    return null;
}


/* =========================================================
   ADD TRAIL
   ========================================================= */

function addTrailPoint(
    player
) {

    territoryEngine.addTrailPoint(

        player.id,

        player.x,

        player.y
    );


    const last =
        player.trail[
            player.trail.length - 1
        ];


    if (

        !last ||

        distance(
            last,
            player
        ) >= GRID_SIZE

    ) {

        player.trail.push({

            x: player.x,

            y: player.y
        });
    }
}


/* =========================================================
   CAPTURE
   ========================================================= */

function capturePlayer(
    player
) {

    if (
        player.trail.length < 2
    ) {

        territoryEngine.removeTrail(

            player.id
        );

        player.trail = [];

        return;
    }


    const oldArea =
        territoryEngine.getArea(

            player.id
        );


    territoryEngine.markTrail(

        player.id,

        player.trail
    );


    const captured =
        territoryEngine.capture(

            player.id
        );


    const newArea =
        territoryEngine.getArea(

            player.id
        );


    console.log(

        player.name +
        " captured",

        captured,

        "cells"
    );


    console.log(

        "Area:",

        oldArea,

        "→",

        newArea
    );


    player.trail = [];
}


/* =========================================================
   KILL PLAYER
   ========================================================= */

function killPlayer(

    player,

    reason

) {

    if (
        !player.alive
    ) {

        return;
    }


    player.alive = false;


    /*
       Remove exposed trail.
    */

    territoryEngine.removeTrail(

        player.id
    );


    player.trail = [];


    console.log(

        player.name +
        " eliminated:",

        reason
    );


    if (
        player.id === 1
    ) {

        endGame(
            reason
        );
    }
}


/* =========================================================
   AI
   ========================================================= */

function updateAI(player) {
    if (!player.ai || !player.alive) {
        return;
    }

    const directionsList = ["up", "down", "left", "right"];
    const safetyMargin = 100;
    const lookAhead = 180;

    const candidates = directionsList.filter(
        direction => direction !== opposite[player.direction]
    );

    function isDangerous(direction) {
        const vector = directions[direction];
        const futureX = player.x + vector.x * lookAhead;
        const futureY = player.y + vector.y * lookAhead;

        if (
            futureX < safetyMargin ||
            futureX > WORLD_WIDTH - safetyMargin ||
            futureY < safetyMargin ||
            futureY > WORLD_HEIGHT - safetyMargin
        ) {
            return true;
        }

        for (const other of players) {
            if (!other.alive) {
                continue;
            }

            for (let i = 0; i < other.trail.length - 2; i++) {
                const point = other.trail[i];
                const dx = futureX - point.x;
                const dy = futureY - point.y;
                const distance = Math.hypot(dx, dy);

                if (distance < 35) {
                    return true;
                }
            }
        }

        return false;
    }

    let safeDirections = candidates.filter(
        direction => !isDangerous(direction)
    );

    if (safeDirections.length === 0) {
        safeDirections = directionsList.filter(
            direction => !isDangerous(direction)
        );
    }

    if (safeDirections.length === 0) {
        return;
    }

    let bestDirection = player.direction;
    let bestScore = -Infinity;

    for (const direction of safeDirections) {
        const vector = directions[direction];
        const futureX = player.x + vector.x * lookAhead;
        const futureY = player.y + vector.y * lookAhead;

        let score = 0;

        const borderDistance = Math.min(
            futureX,
            WORLD_WIDTH - futureX,
            futureY,
            WORLD_HEIGHT - futureY
        );

        score += Math.min(borderDistance, 300);

        if (direction === player.direction) {
            score += 100;
        }

        if (!player.insideTerritory && direction === player.direction) {
            score += 80;
        }

        for (const other of players) {
            if (!other.alive || other.id === player.id) {
                continue;
            }

            const dx = futureX - other.x;
            const dy = futureY - other.y;
            const distance = Math.hypot(dx, dy);

            if (distance < 100) {
                score -= 250;
            } else if (distance < 200) {
                score -= 80;
            }
        }

        score += Math.random() * 5;

        if (score > bestScore) {
            bestScore = score;
            bestDirection = direction;
        }
    }

    if (bestDirection !== player.direction && Math.random() < 0.12) {
        player.nextDirection = bestDirection;
    }
}


/* =========================================================
   CHANGE DIRECTION
   ========================================================= */

function changeDirection(

    player,

    direction

) {

    if (
        opposite[
            player.direction
        ] === direction
    ) {

        return;
    }


    player.nextDirection =
        direction;
}


/* =========================================================
   UPDATE ONE PLAYER
   ========================================================= */

/* =========================================================
   PLAYER COMBAT
   ========================================================= */

/* =========================================================
   PLAYER COMBAT
   ========================================================= */

function resolvePlayerCombat() {

    const alivePlayers =
        players.filter(player => player.alive);

    for (let i = 0; i < alivePlayers.length; i++) {

        for (let j = i + 1; j < alivePlayers.length; j++) {

            const a = alivePlayers[i];
            const b = alivePlayers[j];

            if (!a.alive || !b.alive) {
                continue;
            }

            const currentDistance =
                Math.hypot(
                    a.x - b.x,
                    a.y - b.y
                );

            /*
               Players are only considered touching
               when their bodies overlap.
            */
            if (
                currentDistance >
                PLAYER_SIZE
            ) {
                continue;
            }

            /*
               Distance before this frame.
            */
            const previousDistance =
                Math.hypot(
                    a.previousX - b.previousX,
                    a.previousY - b.previousY
                );

            /*
               If they were already touching and are
               not moving toward each other, don't
               repeatedly eliminate them.
            */
            const movingTowardEachOther =
                currentDistance <
                previousDistance;

            if (!movingTowardEachOther) {
                continue;
            }

            /*
               Calculate each player's movement.
            */
            const aMoveX =
                a.x - a.previousX;

            const aMoveY =
                a.y - a.previousY;

            const bMoveX =
                b.x - b.previousX;

            const bMoveY =
                b.y - b.previousY;

            /*
               Direction from A → B.
            */
            const dx =
                b.x - a.x;

            const dy =
                b.y - a.y;

            /*
               Determine whether A is moving toward B.
            */
            const aTowardB =
                (aMoveX * dx) +
                (aMoveY * dy);

            /*
               Direction from B → A.
            */
            const bToA_X =
                a.x - b.x;

            const bToA_Y =
                a.y - b.y;

            /*
               Determine whether B is moving toward A.
            */
            const bTowardA =
                (bMoveX * bToA_X) +
                (bMoveY * bToA_Y);

            /*
               -------------------------------------------------
               CASE 1
               Both players are moving toward each other.
               -------------------------------------------------
            */

            if (
                aTowardB > 0 &&
                bTowardA > 0
            ) {

                /*
                   Head-on collision.

                   Both players lose.
                */

                killPlayer(
                    a,
                    a.name +
                    " collided with " +
                    b.name + "!"
                );

                killPlayer(
                    b,
                    b.name +
                    " collided with " +
                    a.name + "!"
                );

                continue;
            }

            /*
               -------------------------------------------------
               CASE 2
               Only A is moving into B.
               -------------------------------------------------
            */

            if (
                aTowardB > 0 &&
                bTowardA <= 0
            ) {

                killPlayer(
                    b,
                    a.name +
                    " eliminated " +
                    b.name + "!"
                );

                continue;
            }

            /*
               -------------------------------------------------
               CASE 3
               Only B is moving into A.
               -------------------------------------------------
            */

            if (
                bTowardA > 0 &&
                aTowardB <= 0
            ) {

                killPlayer(
                    a,
                    b.name +
                    " eliminated " +
                    a.name + "!"
                );

                continue;
            }

            /*
               -------------------------------------------------
               CASE 4
               Extremely close collision where neither movement
               vector clearly determines the winner.

               Use movement distance as deterministic fallback.
               -------------------------------------------------
            */

            const aMovement =
                Math.hypot(
                    aMoveX,
                    aMoveY
                );

            const bMovement =
                Math.hypot(
                    bMoveX,
                    bMoveY
                );

            if (
                aMovement >
                bMovement
            ) {

                killPlayer(
                    b,
                    a.name +
                    " eliminated " +
                    b.name + "!"
                );

            } else if (
                bMovement >
                aMovement
            ) {

                killPlayer(
                    a,
                    b.name +
                    " eliminated " +
                    a.name + "!"
                );

            } else {

                /*
                   Exact tie = both eliminated.
                */

                killPlayer(
                    a,
                    a.name +
                    " collided with " +
                    b.name + "!"
                );

                killPlayer(
                    b,
                    b.name +
                    " collided with " +
                    a.name + "!"
                );
            }
        }
    }
}


function updatePlayer(
    player
) {

    if (
        !player.alive
    ) {

        return;
    }


    player.previousX = player.x;
    player.previousY = player.y;

    player.direction =
        player.nextDirection;


    const movement =
        directions[
            player.direction
        ];


    player.x +=
        movement.x *
        PLAYER_SPEED;


    player.y +=
        movement.y *
        PLAYER_SPEED;


    /*
       Border.
    */

    if (

        player.x <=
        PLAYER_SIZE / 2 ||

        player.x >=
        WORLD_WIDTH -
        PLAYER_SIZE / 2 ||

        player.y <=
        PLAYER_SIZE / 2 ||

        player.y >=
        WORLD_HEIGHT -
        PLAYER_SIZE / 2

    ) {

        killPlayer(

            player,

            "You hit the world border!"
        );


        return;
    }


    /*
       Trail collision.
    */

    const hitTrail =
        checkTrailCollision(
            player
        );


    if (
        hitTrail
    ) {

        if (
            hitTrail.id ===
            player.id
        ) {

            killPlayer(

                player,

                "You crossed your own trail!"
            );

        } else {

            /*
               Touching another player's trail
               eliminates that opponent.
            */

            killPlayer(

                hitTrail,

                player.name +
                " eliminated " +
                hitTrail.name +
                "'s trail!"
            );
        }


        return;
    }


    const inside =
        territoryEngine.isInsideTerritory(

            player.id,

            player.x,

            player.y
        );


    /* =====================================================
       LEAVE TERRITORY
       ===================================================== */

    if (

        !inside &&

        player.insideTerritory

    ) {

        player.trail = [];


        addTrailPoint(
            player
        );


        player.insideTerritory =
            false;


        return;
    }


    /* =====================================================
       OUTSIDE
       ===================================================== */

    if (

        !inside &&

        !player.insideTerritory

    ) {

        addTrailPoint(
            player
        );


        return;
    }


    /* =====================================================
       RETURN
       ===================================================== */

    if (

        inside &&

        !player.insideTerritory

    ) {

        capturePlayer(
            player
        );


        player.insideTerritory =
            true;
    }
}


/* =========================================================
   UPDATE ALL
   ========================================================= */

function updateGame() {

    /*
       AI decisions.
    */

    for (
        const player of players
    ) {

        updateAI(
            player
        );
    }


    /*
       Update everyone.
    */

    for (
        const player of players
    ) {

        updatePlayer(
            player
        );
    }


    /*
       Resolve player-vs-player combat
       after everyone has moved.
    */

    resolvePlayerCombat();


    updateCamera();

    updateHUD();


    /*
       Do not end the game just because
       the player is the last survivor.
       Keep the match running until no players remain.
    */

    const alivePlayers =
        players.filter(
            player =>
                player.alive
        );

    if (
        getPlayer(1) &&
        getPlayer(1).alive &&
        players.filter(
            player =>
                player.ai
        ).every(
            player => !player.alive
        )
    ) {

        queueAIRespawn();
    }


    if (
        alivePlayers.length === 0
    ) {

        endGame(
            "Game Over!"
        );
    }
}


function respawnAIPlayers() {
    const aiPlayers = players.filter(player => player.ai);

    if (aiPlayers.length === 0) {
        return;
    }

    const respawnPositions = [
        { x: 1500, y: 500, dir: "left" },
        { x: 500, y: 1500, dir: "right" },
        { x: 1500, y: 1500, dir: "left" }
    ];

    let index = 0;

    for (const player of players) {
        if (!player.ai || player.alive) {
            continue;
        }

        const spawn = respawnPositions[index % respawnPositions.length];

        player.x = spawn.x;
        player.y = spawn.y;
        player.previousX = spawn.x;
        player.previousY = spawn.y;
        player.direction = spawn.dir;
        player.nextDirection = spawn.dir;
        player.alive = true;
        player.insideTerritory = true;
        player.trail = [];

        territoryEngine.createInitialBase(
            player.id,
            player.x,
            player.y,
            BASE_SIZE
        );

        index++;
    }
}

function queueAIRespawn() {
    if (aiRespawnTimer) {
        return;
    }

    aiRespawnTimer = setTimeout(() => {
        aiRespawnTimer = null;
        respawnAIPlayers();
    }, 1200);
}

/* =========================================================
   HUD
   ========================================================= */

function updateHUD() {

    const player =
        getPlayer(1);


    if (
        !player
    ) {

        return;
    }

    const alivePlayers =
        players.filter(
            entry => entry.alive
        );

    playersLeftDisplay.textContent =
        alivePlayers.length;


    const percentage =
        territoryEngine.getAreaPercent(

            1
        );


    areaDisplay.textContent =
        percentage.toFixed(1) +
        "%";


    scoreDisplay.textContent =
        Math.floor(
            percentage
        );
}


/* =========================================================
   DRAW
   ========================================================= */

function draw() {

    drawBackground();


    beginWorld();


    drawWorldBorder();


    territoryEngine.draw(

        ctx,

        players
    );


    drawPlayers();

    drawPlayerNames();


    endWorld();
}


/* =========================================================
   GAME LOOP
   ========================================================= */

function gameLoop() {

    if (
        !gameOver
    ) {

        updateGame();
    }


    draw();


    requestAnimationFrame(
        gameLoop
    );
}


/* =========================================================
   GAME OVER
   ========================================================= */

function endGame(
    reason
) {

    if (
        gameOver
    ) {

        return;
    }


    gameOver = true;


    messageText.textContent =
        reason;


    message.classList.remove(
        "hidden"
    );


    /*
       Retry automatically after a short delay
       when the player is eliminated.
    */

    if (
        getPlayer(1) &&
        !getPlayer(1).alive
    ) {

        retryTimer = setTimeout(() => {
            resetGame();
        }, 1400);
    }
}


/* =========================================================
   KEYBOARD
   ========================================================= */

window.addEventListener(

    "keydown",

    (event) => {

        const key =
            event.key.toLowerCase();


        const player =
            getPlayer(1);


        if (
            !player ||
            !player.alive
        ) {

            return;
        }


        if (
            key === "w" ||
            key === "arrowup"
        ) {

            event.preventDefault();

            changeDirection(
                player,
                "up"
            );
        }


        if (
            key === "s" ||
            key === "arrowdown"
        ) {

            event.preventDefault();

            changeDirection(
                player,
                "down"
            );
        }


        if (
            key === "a" ||
            key === "arrowleft"
        ) {

            event.preventDefault();

            changeDirection(
                player,
                "left"
            );
        }


        if (
            key === "d" ||
            key === "arrowright"
        ) {

            event.preventDefault();

            changeDirection(
                player,
                "right"
            );
        }
    }
);


/* =========================================================
   MOBILE CONTROL
   ========================================================= */

let touching = false;

let touchStartX = 0;
let touchStartY = 0;


canvas.addEventListener(

    "pointerdown",

    (event) => {

        if (
            event.pointerType !==
            "touch" &&

            event.pointerType !==
            "pen"
        ) {

            return;
        }


        touching = true;


        touchStartX =
            event.clientX;


        touchStartY =
            event.clientY;


        canvas.setPointerCapture(

            event.pointerId
        );
    }
);


canvas.addEventListener(

    "pointermove",

    (event) => {

        if (
            !touching
        ) {

            return;
        }


        if (
            event.pointerType !==
            "touch" &&

            event.pointerType !==
            "pen"
        ) {

            return;
        }


        const dx =
            event.clientX -
            touchStartX;


        const dy =
            event.clientY -
            touchStartY;


        const moved =
            Math.sqrt(

                dx * dx +
                dy * dy
            );


        if (
            moved < 20
        ) {

            return;
        }


        const player =
            getPlayer(1);


        if (
            !player
        ) {

            return;
        }


        if (
            Math.abs(dx) >
            Math.abs(dy)
        ) {

            changeDirection(

                player,

                dx > 0
                    ? "right"
                    : "left"
            );

        } else {

            changeDirection(

                player,

                dy > 0
                    ? "down"
                    : "up"
            );
        }


        touchStartX =
            event.clientX;


        touchStartY =
            event.clientY;
    }
);


canvas.addEventListener(

    "pointerup",

    (event) => {

        if (

            event.pointerType ===
            "touch" ||

            event.pointerType ===
            "pen"

        ) {

            touching = false;


            try {

                canvas.releasePointerCapture(

                    event.pointerId
                );

            } catch (error) {}
        }
    }
);


canvas.addEventListener(

    "pointercancel",

    () => {

        touching = false;
    }
);


/* =========================================================
   RESTART
   ========================================================= */

restartButton.addEventListener(

    "click",

    () => {

        resetGame();
    }
);


/* =========================================================
   RESIZE
   ========================================================= */

window.addEventListener(

    "resize",

    () => {

        resizeCanvas();

        updateCamera();
    }
);


/* =========================================================
   START
   ========================================================= */

resetGame();

gameLoop();

