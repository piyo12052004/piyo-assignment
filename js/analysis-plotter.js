'use strict';

/**
 * Plot result from the beam analysis calculation into a graph
 */
class AnalysisPlotter {
    constructor(container) {
        this.ctx = document.getElementById(container).getContext('2d');
        this.chart = null;
    }

    /**
     * Plot equation.
     *
     * @param {Object{beam : Beam, load : float, equation: Function}}  The equation data
     */
    plot(data) {
        const eq = data.equation;

        const L1 = data.beam.primarySpan;
        const L2 = data.beam.secondarySpan;
        const L = L2 ? (L1 + L2) : L1;

        const isTwoSpan = data.condition === 'two-span-unequal';
        const isMoment = data.type === 'moment';

        let points = [];

        for (let x = 0; x <= L; x += L / 50) {

            // 🔥 loncatan hanya untuk shear
            if (isTwoSpan && !isMoment && Math.abs(x - L1) < (L / 50)) {

                let left = eq(L1 - 0.0001);
                points.push({ x: L1, y: left.y });

                let right = eq(L1 + 0.0001);
                points.push({ x: L1, y: right.y });

            } else {
                let result = eq(x);
                points.push({
                    x: result.x,
                    y: result.y
                });
            }
        }

        // =========================
        // 🔥 FIX ERROR DI SINI
        // =========================
        const existingChart = Chart.getChart(this.ctx.canvas);
        if (existingChart) {
            existingChart.destroy();
        }

        // =========================
        // CREATE CHART
        // =========================
        if (isTwoSpan) {

            this.chart = new Chart(this.ctx, {
                type: 'line',
                data: {
                    datasets: [{
                        label: 'Two Span',
                        data: points,
                        borderWidth: 2,
                        fill: false,
                        tension: 0
                    }]
                },
                options: {
                    scales: {
                        x: {
                            type: 'linear',
                            min: 0,
                            max: L,
                            ticks: {
                                stepSize: L / 4,
                                callback: v => v.toFixed(2).replace('.00', '')
                            }
                        },
                        y: {
                            min: -90,
                            max: 90,
                            ticks: {
                                stepSize: 22.5,
                                callback: v => v.toFixed(2)
                            }
                        }
                    }
                }
            });

        } else {

            this.chart = new Chart(this.ctx, {
                type: 'line',
                data: {
                    datasets: [{
                        label: 'Simply Supported',
                        data: points,
                        borderWidth: 2,
                        fill: false
                    }]
                },
                options: {
                    scales: {
                        x: {
                            type: 'linear'
                        },
                        y: {}
                    }
                }
            });
        }
    }
}