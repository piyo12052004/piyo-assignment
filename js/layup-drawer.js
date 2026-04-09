'use strict';

function LayupDrawer() {
    /**
     * Canvas element
     */
    this.canvas = null;
    this.ctx = null;
}

LayupDrawer.prototype = {
    /**
     * Configure the canvas
     *
     * @param {HTMLCanvasElement} canvas  Canvas element
     */
    init: function (canvas) {
        this.canvas = canvas;
        this.ctx = canvas.getContext('2d');
    },

    /**
     * Draw a layup configuration on the canvas
     *
     * @param {Object} layup Layup object structure
     * @param {Number} length Layup length in mm
     */
    drawLayup : function (layup, length) {
        const ctx = this.ctx;
        const canvas = this.canvas;

        ctx.clearRect(0, 0, canvas.width, canvas.height);

        // =============================
        // CONFIG
        // =============================
        const topPadding = 20;
        const bottomPadding = 60;
        const leftAxisWidth = 70;
        const rightPadding = 120;

        const yAxisPaddingTop = 100;
        const yAxisPaddingBottom = 100;

        const drawWidth = canvas.width - rightPadding;
        const drawHeight = canvas.height - topPadding - bottomPadding;

        const bottomY = topPadding + drawHeight;

        // =============================
        // STYLE
        // =============================
        ctx.font = '12px Arial';
        ctx.fillStyle = '#555';
        ctx.strokeStyle = '#ccc';
        ctx.lineWidth = 1;

        // =============================
        // ORDER LAYUP
        // =============================
        const layers = Object.values(layup);

        // total thickness
        const totalThickness = layers.reduce((sum, l) => sum + l.thickness, 0);

        // =============================
        // LOAD IMAGES
        // =============================
        const imgParallel = new Image();
        imgParallel.src = 'images/paralel-grain-0.jpg';

        const imgPerpendicular = new Image();
        imgPerpendicular.src = 'images/perpendicular-grain-90.jpg';

        let loaded = 0;
        const tryDraw = () => {
            loaded++;
            if (loaded < 2) return;

            // =============================
            // DRAW LAYERS
            // =============================
            let currentY = topPadding;

            layers.forEach((layer, index) => {

                const layerHeight = (layer.thickness / totalThickness) * drawHeight;

                const isFullSpan = (index % 2 === 0); // 0,2,4 full span

                const img = (layer.angle === 90) ? imgPerpendicular : imgParallel;

                if (isFullSpan) {
                    // =============================
                    // FULL WIDTH (like colspan)
                    // =============================
                    ctx.drawImage(
                        img,
                        leftAxisWidth,
                        currentY,
                        drawWidth - leftAxisWidth,
                        layerHeight
                    );
                } else {
                    // =============================
                    // PER CELL (gridCols)
                    // =============================
                    const gridCols = 6;
                    const cellWidth = (drawWidth - leftAxisWidth) / gridCols;

                    for (let col = 0; col < gridCols; col++) {
                        const x = leftAxisWidth + col * cellWidth;

                        ctx.drawImage(
                            img,
                            x,
                            currentY,
                            cellWidth,
                            layerHeight
                        );
                    }
                }

                // =============================
                // LABEL RIGHT SIDE
                // =============================
                const labelY = currentY + layerHeight / 2;

                ctx.fillText(
                    `${layer.label}: ${layer.thickness}mm ${layer.grade}`,
                    drawWidth + 10,
                    labelY
                );

                // =============================
                // GREEN LINE
                // =============================
                ctx.beginPath();
                ctx.moveTo(leftAxisWidth, currentY);
                ctx.lineTo(drawWidth, currentY);
                ctx.strokeStyle = '#7ed957';
                ctx.stroke();

                currentY += layerHeight;
            });

            // bottom line
            ctx.beginPath();
            ctx.moveTo(leftAxisWidth, bottomY);
            ctx.lineTo(drawWidth, bottomY);
            ctx.strokeStyle = '#7ed957';
            ctx.stroke();
        };

        imgParallel.onload = tryDraw;
        imgPerpendicular.onload = tryDraw;

        // =============================
        // LABEL Y AXIS
        // =============================
        const majorStepsY = [0, 60, 120, 180];
        const usableHeight = drawHeight - yAxisPaddingTop - yAxisPaddingBottom;
        majorStepsY.forEach((val, index) => {
            let y =
                topPadding +
                yAxisPaddingTop +
                usableHeight -
                (index / (majorStepsY.length - 1)) * usableHeight;
        
            ctx.beginPath();
            ctx.moveTo(leftAxisWidth - 10, y);
            ctx.lineTo(leftAxisWidth, y);
            ctx.stroke();
        
            ctx.fillText(val, leftAxisWidth - 40, y + 4);
        });

        // =============================
        // LABEL X AXIS
        // =============================
        const majorStepsX = [0, 30, 60, 90, 120, 150];

        const gridWidth = drawWidth - leftAxisWidth;

        majorStepsX.forEach((val, index) => {
            let x = leftAxisWidth + (index / (majorStepsX.length - 1)) * gridWidth;

            ctx.beginPath();
            ctx.moveTo(x, bottomY);
            ctx.lineTo(x, bottomY + 10);
            ctx.stroke();

            ctx.fillText(val, x - 10, bottomY + 25);
        });

        // =============================
        // AXIS LABEL
        // =============================
        ctx.save();
        ctx.translate(25, canvas.height / 2);
        ctx.rotate(-Math.PI / 2);
        ctx.fillText('Slab Thickness (mm)', 0, 0);
        ctx.restore();

        ctx.fillText(
            'Primary Direction',
            leftAxisWidth + 60,
            bottomY + 40
        );
    },

    /**
     * Add more functions as you need
     */
};