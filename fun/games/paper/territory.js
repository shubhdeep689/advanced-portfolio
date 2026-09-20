
/* =========================================================
   MULTIPLAYER TERRITORY ENGINE
   ========================================================= */

class TerritoryEngine {

    constructor(
        worldWidth,
        worldHeight,
        cellSize = 10
    ) {

        this.worldWidth = worldWidth;
        this.worldHeight = worldHeight;
        this.cellSize = cellSize;

        this.cols =
            Math.ceil(
                worldWidth / cellSize
            );

        this.rows =
            Math.ceil(
                worldHeight / cellSize
            );

        /*
           0  = empty

           >0 = permanent territory
                belonging to player ID

           <0 = temporary trail
                belonging to player ID
        */

        this.grid = [];

        this.createGrid();
    }


    /* =====================================================
       CREATE GRID
       ===================================================== */

    createGrid() {

        this.grid = [];

        for (
            let y = 0;
            y < this.rows;
            y++
        ) {

            this.grid.push(
                new Int8Array(
                    this.cols
                )
            );
        }
    }


    /* =====================================================
       WORLD → GRID
       ===================================================== */

    worldToGrid(x, y) {

        return {

            x: Math.max(
                0,
                Math.min(
                    this.cols - 1,
                    Math.floor(
                        x / this.cellSize
                    )
                )
            ),

            y: Math.max(
                0,
                Math.min(
                    this.rows - 1,
                    Math.floor(
                        y / this.cellSize
                    )
                )
            )
        };
    }


    /* =====================================================
       SET CELL
       ===================================================== */

    setCell(
        x,
        y,
        value
    ) {

        if (
            x < 0 ||
            x >= this.cols ||
            y < 0 ||
            y >= this.rows
        ) {

            return;
        }

        this.grid[y][x] =
            value;
    }


    /* =====================================================
       GET CELL
       ===================================================== */

    getCell(
        x,
        y
    ) {

        if (
            x < 0 ||
            x >= this.cols ||
            y < 0 ||
            y >= this.rows
        ) {

            return 0;
        }

        return this.grid[y][x];
    }


    /* =====================================================
       CREATE PLAYER BASE
       ===================================================== */

    createInitialBase(
        playerId,
        centerX,
        centerY,
        baseSize
    ) {

        const start =
            this.worldToGrid(

                centerX -
                baseSize / 2,

                centerY -
                baseSize / 2
            );


        const end =
            this.worldToGrid(

                centerX +
                baseSize / 2,

                centerY +
                baseSize / 2
            );


        for (
            let y = start.y;
            y <= end.y;
            y++
        ) {

            for (
                let x = start.x;
                x <= end.x;
                x++
            ) {

                this.grid[y][x] =
                    playerId;
            }
        }
    }


    /* =====================================================
       ADD TRAIL POINT
       ===================================================== */

    addTrailPoint(
        playerId,
        x,
        y
    ) {

        const cell =
            this.worldToGrid(
                x,
                y
            );


        /*
           Negative value = trail.
        */

        this.grid[
            cell.y
        ][
            cell.x
        ] =
            -playerId;
    }


    /* =====================================================
       MARK COMPLETE TRAIL
       ===================================================== */

    markTrail(
        playerId,
        trail
    ) {

        for (
            const point of trail
        ) {

            this.addTrailPoint(

                playerId,

                point.x,

                point.y
            );
        }
    }


    /* =====================================================
       CHECK PLAYER TERRITORY
       ===================================================== */

    isInsideTerritory(
        playerId,
        x,
        y
    ) {

        const cell =
            this.worldToGrid(
                x,
                y
            );

        const value =
            this.grid[
                cell.y
            ][
                cell.x
            ];

        /*
           Only permanent territory counts as
           'inside your own territory'.

           Trails and enemy territory are NOT
           treated as home territory.
        */

        return (
            value === playerId
        );
    }


    /* =====================================================
       GET OWNER AT POSITION
       ===================================================== */

    getOwnerAt(
        x,
        y
    ) {

        const cell =
            this.worldToGrid(
                x,
                y
            );

        const value =
            this.grid[
                cell.y
            ][
                cell.x
            ];

        if (
            value > 0
        ) {

            return value;
        }

        if (
            value < 0
        ) {

            return Math.abs(value);
        }

        return 0;
    }


    /* =====================================================
       FLOOD FILL OUTSIDE
       ===================================================== */

    /* =====================================================
       FLOOD FILL OUTSIDE CAPTURE AREA

       IMPORTANT:

       Own territory:
           BLOCKED

       Own trail:
           BLOCKED

       Enemy territory:
           CAN BE CAPTURED

       Enemy trail:
           CAN BE CAPTURED

       Empty:
           CAN BE CAPTURED
       ===================================================== */

    floodFillOutside(playerId) {

        const visited = [];

        for (
            let y = 0;
            y < this.rows;
            y++
        ) {

            visited.push(
                new Uint8Array(this.cols)
            );
        }

        const queue = [];

        /* =================================================
           START FROM ALL WORLD EDGES
           ================================================= */

        for (
            let x = 0;
            x < this.cols;
            x++
        ) {

            this.addFloodStartForCapture(
                x,
                0,
                playerId,
                visited,
                queue
            );

            this.addFloodStartForCapture(
                x,
                this.rows - 1,
                playerId,
                visited,
                queue
            );
        }

        for (
            let y = 0;
            y < this.rows;
            y++
        ) {

            this.addFloodStartForCapture(
                0,
                y,
                playerId,
                visited,
                queue
            );

            this.addFloodStartForCapture(
                this.cols - 1,
                y,
                playerId,
                visited,
                queue
            );
        }

        /* =================================================
           FLOOD OUTSIDE AREA
           ================================================= */

        let index = 0;

        while (
            index < queue.length
        ) {

            const cell =
                queue[index++];

            const neighbors = [

                {
                    x: cell.x + 1,
                    y: cell.y
                },

                {
                    x: cell.x - 1,
                    y: cell.y
                },

                {
                    x: cell.x,
                    y: cell.y + 1
                },

                {
                    x: cell.x,
                    y: cell.y - 1
                }

            ];

            for (
                const neighbor of neighbors
            ) {

                if (
                    neighbor.x < 0 ||
                    neighbor.x >= this.cols ||
                    neighbor.y < 0 ||
                    neighbor.y >= this.rows
                ) {

                    continue;
                }

                if (
                    visited[
                        neighbor.y
                    ][
                        neighbor.x
                    ]
                ) {

                    continue;
                }

                const value =
                    this.grid[
                        neighbor.y
                    ][
                        neighbor.x
                    ];

                /*
                   ONLY OUR TERRITORY AND OUR TRAIL
                   ARE WALLS.

                   Enemy territory is NOT a wall.
                   Therefore it can be captured.
                */

                if (
                    value === playerId ||
                    value === -playerId
                ) {

                    continue;
                }

                visited[
                    neighbor.y
                ][
                    neighbor.x
                ] = 1;

                queue.push({

                    x: neighbor.x,

                    y: neighbor.y
                });
            }
        }

        return visited;
    }

    /* =====================================================
       FLOOD START FOR CAPTURE
       ===================================================== */

    addFloodStartForCapture(

        x,
        y,
        playerId,
        visited,
        queue

    ) {

        if (
            x < 0 ||
            x >= this.cols ||
            y < 0 ||
            y >= this.rows
        ) {

            return;
        }

        if (
            visited[y][x]
        ) {

            return;
        }

        const value =
            this.grid[y][x];

        /*
           Own territory and own trail form
           the player's boundary.
        */

        if (
            value === playerId ||
            value === -playerId
        ) {

            return;
        }

        visited[y][x] = 1;

        queue.push({

            x: x,

            y: y
        });
    }


    /* =====================================================
       CAPTURE PLAYER AREA
       ===================================================== */

    /* =====================================================
       CAPTURE PLAYER AREA

       When the player returns to their territory:

       - Own territory stays owned
       - Own trail becomes territory
       - Empty cells inside become territory
       - Enemy territory inside becomes territory
       - Enemy trails inside become territory
       - Everything outside stays untouched
       ===================================================== */

    capture(playerId) {

        const outside =
            this.floodFillOutside(playerId);

        let captured = 0;

        /*
           Convert everything INSIDE the player's
           closed boundary.

           outside[y][x] !== 0 means this cell
           can reach the world border without
           crossing our territory/trail.
        */

        for (
            let y = 0;
            y < this.rows;
            y++
        ) {

            for (
                let x = 0;
                x < this.cols;
                x++
            ) {

                if (
                    outside[y][x] !== 0
                ) {

                    continue;
                }

                const oldValue =
                    this.grid[y][x];

                if (
                    oldValue === playerId
                ) {

                    continue;
                }

                /*
                   Anything else inside the
                   closed area belongs to us now.

                   This includes:

                   0    = empty
                   -2   = RED trail
                   -3   = GREEN trail
                   -4   = PURPLE trail
                   2    = RED territory
                   3    = GREEN territory
                   4    = PURPLE territory
                */

                this.grid[y][x] =
                    playerId;

                captured++;
            }
        }

        return captured;
    }


    /* =====================================================
       REMOVE PLAYER TRAIL
       ===================================================== */

    removeTrail(
        playerId
    ) {

        const trailValue =
            -playerId;


        for (
            let y = 0;
            y < this.rows;
            y++
        ) {

            for (
                let x = 0;
                x < this.cols;
                x++
            ) {

                if (
                    this.grid[y][x] ===
                    trailValue
                ) {

                    this.grid[y][x] =
                        0;
                }
            }
        }
    }


    /* =====================================================
       GET PLAYER AREA
       ===================================================== */

    getArea(
        playerId
    ) {

        let cells = 0;


        for (
            let y = 0;
            y < this.rows;
            y++
        ) {

            for (
                let x = 0;
                x < this.cols;
                x++
            ) {

                if (
                    this.grid[y][x] ===
                    playerId
                ) {

                    cells++;
                }
            }
        }


        return (

            cells *
            this.cellSize *
            this.cellSize

        );
    }


    /* =====================================================
       GET PLAYER AREA %
       ===================================================== */

    getAreaPercent(
        playerId
    ) {

        const worldArea =
            this.worldWidth *
            this.worldHeight;


        return (

            this.getArea(
                playerId
            ) /

            worldArea

        ) * 100;
    }


    /* =====================================================
       DRAW TERRITORIES
       ===================================================== */

    draw(
        ctx,
        players
    ) {

        for (
            let y = 0;
            y < this.rows;
            y++
        ) {

            for (
                let x = 0;
                x < this.cols;
                x++
            ) {

                const value =
                    this.grid[y][x];


                if (
                    value === 0
                ) {

                    continue;
                }


                const playerId =
                    value > 0
                        ? value
                        : Math.abs(value);


                const player =
                    players.find(
                        p =>
                            p.id ===
                            playerId
                    );


                if (
                    !player
                ) {

                    continue;
                }


                ctx.globalAlpha = 1;

                ctx.fillStyle =
                    player.color;


                if (
                    value > 0
                ) {

                    /*
                       Permanent territory.
                    */

                    ctx.globalAlpha =
                        0.20;

                } else {

                    /*
                       Trail.
                    */

                    ctx.globalAlpha =
                        0.75;
                }


                ctx.fillRect(

                    x *
                    this.cellSize,

                    y *
                    this.cellSize,

                    this.cellSize + 1,

                    this.cellSize + 1
                );
            }
        }


        ctx.globalAlpha = 1;
    }
}

