'use strict';

/** ============================ Beam Analysis Data Type ============================ */

/**
 * Beam material specification.
 *
 * @param {String} name         Material name
 * @param {Object} properties   Material properties {EI : 0, GA : 0, ....}
 */
class Material {
    constructor(name, properties) {
        this.name = name;
        this.properties = properties;
    }
}

/**
 *
 * @param {Number} primarySpan          Beam primary span length
 * @param {Number} secondarySpan        Beam secondary span length
 * @param {Material} material           Beam material object
 */
class Beam {
    constructor(primarySpan, secondarySpan, material) {
        this.primarySpan = primarySpan;
        this.secondarySpan = secondarySpan;
        this.material = material;
    }
}

/** ============================ Beam Analysis Class ============================ */

class BeamAnalysis {
    constructor() {
        this.options = {
            condition: 'simply-supported'
        };

        this.analyzer = {
            'simply-supported': new BeamAnalysis.analyzer.simplySupported(),
            'two-span-unequal': new BeamAnalysis.analyzer.twoSpanUnequal()
        };
    }
    /**
     *
     * @param {Beam} beam
     * @param {Number} load
     */
    getDeflection(beam, load, condition) {
        var analyzer = this.analyzer[condition];

        if (analyzer) {
            return {
                beam: beam,
                load: load,
                equation: analyzer.getDeflectionEquation(beam, load)
            };
        } else {
            throw new Error('Invalid condition');
        }
    }
    getBendingMoment(beam, load, condition) {
        var analyzer = this.analyzer[condition];

        if (analyzer) {
            return {
                beam: beam,
                load: load,
                equation: analyzer.getBendingMomentEquation(beam, load)
            };
        } else {
            throw new Error('Invalid condition');
        }
    }
    getShearForce(beam, load, condition) {
        var analyzer = this.analyzer[condition];

        if (analyzer) {
            return {
                beam: beam,
                load: load,
                equation: analyzer.getShearForceEquation(beam, load)
            };
        } else {
            throw new Error('Invalid condition');
        }
    }
}




/** ============================ Beam Analysis Analyzer ============================ */

/**
 * Available analyzers for different conditions
 */
BeamAnalysis.analyzer = {};

function calculateReactions(beam, load) {
    const L1 = beam.primarySpan;
    const L2 = beam.secondarySpan;
    const w = load;

    const M1 = - (w * Math.pow(L1, 3) + w * Math.pow(L2, 3))
        / (8 * (L1 + L2));
    // const M1 = - (w * L1^3 + w * L2^3) / (8 * (L1 + L2));

    const R1 = (M1 / L1) + (w * L1 / 2);
    const R3 = (M1 / L2) + (w * L2 / 2);
    const R2 = (w * L1 + w * L2) - R1 - R3;

    return { M1, R1, R2, R3 };
}
/**
 * Calculate deflection, bending stress and shear stress for a simply supported beam
 *
 * @param {Beam}   beam   The beam object
 * @param {Number}  load    The applied load
 */
BeamAnalysis.analyzer.simplySupported = class {
    constructor(beam, load) {
        this.beam = beam;
        this.load = load;
    }
    getDeflectionEquation(beam, load) {
        const L = beam.primarySpan;
        const EI = beam.material.properties.EI;
        const w = load;

        const j2 = 2;

        return function (x) {

            // konversi EI (karena mm ke m)
            let EI_m = EI / Math.pow(1000, 3);

            let y = -1 * (w * x) / (24 * EI_m) *
                (Math.pow(L, 3) - 2 * L * Math.pow(x, 2) + Math.pow(x, 3));

            // faktor j2 dan ke mm
            y = y * j2 * 1000;

            return {
                x: x,
                y: y
            };
        };
    }
    getBendingMomentEquation(beam, load) {
        const L = beam.primarySpan;
        const w = load;

        return function (x) {
            let y = -1 * ((w * x / 2) * (L - x));

            return {
                x: x,
                y: y
            };
        };
    }
    getShearForceEquation(beam, load) {
        const L = beam.primarySpan;
        const w = load;

        return function (x) {
            let y = w * ((L / 2) - x);

            return {
                x: x,
                y: y
            };
        };
    }
};


/**
 * Calculate deflection, bending stress and shear stress for a beam with two spans of equal condition
 *
 * @param {Beam}   beam   The beam object
 * @param {Number}  load    The applied load
 */
BeamAnalysis.analyzer.twoSpanUnequal = class {
    constructor(beam, load) {
        this.beam = beam;
        this.load = load;
    }
    getDeflectionEquation(beam, load) {
        const L1 = beam.primarySpan;
        const L2 = beam.secondarySpan;
        const L = L1 + L2;
    
        const EI = beam.material.properties.EI;
        const w = load;
    
        const j2 = 2;
    
        const { R1, R2 } = calculateReactions(beam, load);
    
        return function (x) {
    
            let y;
    
            // konversi EI ke meter
            let EI_m = EI / Math.pow(1000, 3);
    
            if (x <= L1) {
    
                // 🔵 STEP 3a (kiri)
                y = (x / (24 * EI_m)) * (
                    (4 * R1 * Math.pow(x, 2)) -
                    (w * Math.pow(x, 3)) +
                    (w * Math.pow(L1, 3)) -
                    (4 * R1 * Math.pow(L1, 2))
                );
    
            } else {
    
                // sementara kosong (Step 3b nanti)
                y = 0;
            }
    
            // konversi ke mm + faktor j2
            y = y * 1000 * j2;
    
            return {
                x: x,
                y: y
            };
        };
    }
    getBendingMomentEquation(beam, load) {
        const L1 = beam.primarySpan;
        const L2 = beam.secondarySpan;
        const L = L1 + L2;
        const w = load;

        const { R1, R2 } = calculateReactions(beam, load);

        return function (x) {
            let y;

            const eps = 0.0001;

            // 🔵 x = 0 atau x = L → M = 0
            if (Math.abs(x) < eps || Math.abs(x - L) < eps) {
                y = 0;
            }

            // 🔵 x < L1
            else if (x < L1) {
                y = -((R1 * x) - (0.5 * w * Math.pow(x, 2)));
            }

            // 🔵 x > L1
            else if (x > L1) {
                y = -((R1 * x + R2 * (x - L1)) - (0.5 * w * Math.pow(x, 2)));
            }

            // 🔵 x = L1 (titik tengah)
            else {
                y = -((R1 * L1) - (0.5 * w * Math.pow(L1, 2)));
            }

            // 🔥 pembulatan seperti Excel (ROUND(...,2))
            y = Math.round(y * 100) / 100;

            return {
                x: x,
                y: y
            };
        };
    }
    getShearForceEquation(beam, load) {
        const L1 = beam.primarySpan;
        const L2 = beam.secondarySpan;
        const L = L1 + L2;
        const w = load;

        const { R1, R2 } = calculateReactions(beam, load);

        return function (x) {
            let y;

            // toleransi biar aman (floating number)
            const eps = 0.0001;

            if (Math.abs(x - 0) < eps) {
                y = R1;
            }
            else if (Math.abs(x - L) < eps) {
                y = R1 + R2 - (w * L);
            }
            else if (Math.abs(x - L1) < eps) {
                // ⚠️ ini tricky → kita kembalikan NILAI KIRI dulu
                y = R1 - (w * L1);
            }
            else if (x < L1) {
                y = R1 - (w * x);
            }
            else {
                y = R1 + R2 - (w * x);
            }

            return { x: x, y: y };
        };
    }
};
