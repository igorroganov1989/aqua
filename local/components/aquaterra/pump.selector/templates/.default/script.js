(function () {
    'use strict';

    const LPS_TO_M3H = 3.6;
    const ECHARTS_CDN = 'https://cdn.jsdelivr.net/npm/echarts@5.5.1/dist/echarts.min.js';
    let echartsLoadPromise = null;

    function loadEcharts() {
        if (window.echarts) {
            return Promise.resolve(window.echarts);
        }
        if (echartsLoadPromise) {
            return echartsLoadPromise;
        }

        echartsLoadPromise = new Promise((resolve, reject) => {
            const existing = document.querySelector(`script[src="${ECHARTS_CDN}"]`);
            if (existing) {
                existing.addEventListener('load', () => {
                    if (window.echarts) {
                        resolve(window.echarts);
                    } else {
                        reject(new Error('ECharts не инициализировался.'));
                    }
                });
                existing.addEventListener('error', () => {
                    reject(new Error('Не удалось загрузить ECharts.'));
                });
                return;
            }

            const script = document.createElement('script');
            script.src = ECHARTS_CDN;
            script.async = true;
            script.onload = () => {
                if (window.echarts) {
                    resolve(window.echarts);
                } else {
                    reject(new Error('ECharts не инициализировался.'));
                }
            };
            script.onerror = () => {
                echartsLoadPromise = null;
                reject(new Error('Не удалось загрузить ECharts.'));
            };
            document.head.appendChild(script);
        });

        return echartsLoadPromise;
    }

    function number(value, fallback = null) {
        if (value === '' || value === null || value === undefined) {
            return fallback;
        }
        const parsed = Number(value);
        return Number.isFinite(parsed) ? parsed : fallback;
    }

    function format(value) {
        if (!Number.isFinite(Number(value))) {
            return '—';
        }
        return Number(value).toLocaleString('ru-RU', {maximumFractionDigits: 1});
    }

    function interpolate(points, x) {
        if (!Array.isArray(points) || points.length === 0) {
            return null;
        }
        const sorted = points.slice().sort((left, right) => left[0] - right[0]);
        if (x <= sorted[0][0]) {
            return sorted[0][1];
        }
        if (x >= sorted[sorted.length - 1][0]) {
            return sorted[sorted.length - 1][1];
        }
        for (let index = 0; index < sorted.length - 1; index += 1) {
            const [x1, y1] = sorted[index];
            const [x2, y2] = sorted[index + 1];
            if (x >= x1 && x <= x2) {
                return y1 + ((x - x1) / (x2 - x1)) * (y2 - y1);
            }
        }
        return null;
    }

    function roundCurveValue(value) {
        return Math.round(value * 100) / 100;
    }

    function expandRpmValues(config, pump) {
        const baseRpm = Number(config.base_rpm || pump.rpm || 1450);
        const existing = Array.isArray(config.rpm_values)
            ? config.rpm_values.map(Number).filter((rpm) => Number.isFinite(rpm) && rpm > 0)
            : [];

        if (existing.length >= 2) {
            return [...new Set(existing)].sort((left, right) => left - right);
        }

        // Для расчётных моделей в каталоге только одна частота.
        // Добавляем соседние rpm по законам подобия (ориентировочно, как при ЧРП).
        const low = Math.max(300, Math.round((baseRpm * 0.72) / 10) * 10);
        const high = Math.round((baseRpm * 1.08) / 10) * 10;
        return [...new Set([low, baseRpm, high])].sort((left, right) => left - right);
    }

    function buildApproximateCurves(pump) {
        const config = pump.approximation;
        if (!config) {
            return;
        }

        const designQ = config.design_q;
        const designH = config.design_h;
        const baseRpm = config.base_rpm;
        const shutoffHead = config.shutoff_head;
        const curveQMax = config.curve_q_max;
        const bepQ = config.bep_q;
        const bepEff = config.bep_eff;
        const npshrBase = config.npshr_base;
        const npshrAtDesign = config.npshr_at_design;
        const rpmValues = expandRpmValues(config, pump);

        // Та же аппроксимация, что в демо js/app.js.
        const headFactor = (shutoffHead - designH) / (designQ * designQ);
        const qValues = Array.from({length: 14}, (_, index) => index * (curveQMax / 13));
        if (!qValues.some((q) => Math.abs(q - designQ) < 0.01)) {
            qValues.push(designQ);
            qValues.sort((left, right) => left - right);
        }

        const baseCurve = {
            h_q: qValues.map((q) => [
                roundCurveValue(q),
                roundCurveValue(Math.max(0, shutoffHead - headFactor * q * q)),
            ]),
            eff_q: qValues.map((q) => {
                const distance = (q - bepQ) / (bepQ * 0.82);
                return [
                    roundCurveValue(q),
                    roundCurveValue(Math.max(0, bepEff * (1 - distance * distance))),
                ];
            }),
            npshr_q: qValues.map((q) => [
                roundCurveValue(q),
                roundCurveValue(
                    npshrBase + (npshrAtDesign - npshrBase) * ((q / designQ) ** 2)
                ),
            ]),
        };

        baseCurve.power_q = qValues.map((q, index) => {
            const head = baseCurve.h_q[index][1];
            const efficiency = baseCurve.eff_q[index][1] / 100;
            const power = efficiency > 0 ? (q * head) / (367 * efficiency) : 0;
            return [roundCurveValue(q), roundCurveValue(power)];
        });

        pump.curves_by_rpm = {};
        rpmValues.forEach((rpm) => {
            const ratio = rpm / baseRpm;
            pump.curves_by_rpm[String(rpm)] = {
                h_q: baseCurve.h_q.map(([q, head]) => [
                    roundCurveValue(q * ratio),
                    roundCurveValue(head * ratio * ratio),
                ]),
                eff_q: baseCurve.eff_q.map(([q, efficiency]) => [
                    roundCurveValue(q * ratio),
                    efficiency,
                ]),
                power_q: baseCurve.power_q.map(([q, power]) => [
                    roundCurveValue(q * ratio),
                    roundCurveValue(power * ratio * ratio * ratio),
                ]),
                npshr_q: baseCurve.npshr_q.map(([q, npshr]) => [
                    roundCurveValue(q * ratio),
                    roundCurveValue(npshr * ratio * ratio),
                ]),
            };
        });
    }

    function buildSystemCurve(qDesign, hDesign, maxQ) {
        const coefficient = hDesign / (qDesign * qDesign);
        return Array.from({length: 51}, (_, index) => {
            const q = maxQ * index / 50;
            return [q, coefficient * q * q];
        });
    }

    function systemHeadAt(qDesign, hDesign, q) {
        if (qDesign <= 0) {
            return hDesign;
        }
        return (hDesign / (qDesign * qDesign)) * q * q;
    }

    /**
     * Рабочая точка = пересечение H(Q) насоса и характеристики сети,
     * проходящей через заданные Design point (qDesign, hDesign).
     */
    function findOperatingPoint(hQPoints, qDesign, hDesign) {
        if (!Array.isArray(hQPoints) || hQPoints.length === 0 || qDesign <= 0 || hDesign <= 0) {
            return {q: qDesign, h: hDesign, intersected: false};
        }

        const sorted = hQPoints.slice().sort((left, right) => left[0] - right[0]);
        let bestQ = sorted[0][0];
        let bestDiff = Infinity;

        for (let index = 0; index < sorted.length - 1; index += 1) {
            const [q1, h1] = sorted[index];
            const [q2, h2] = sorted[index + 1];
            const delta1 = h1 - systemHeadAt(qDesign, hDesign, q1);
            const delta2 = h2 - systemHeadAt(qDesign, hDesign, q2);
            const abs1 = Math.abs(delta1);

            if (abs1 < bestDiff) {
                bestDiff = abs1;
                bestQ = q1;
            }

            if (delta1 === 0) {
                return {q: q1, h: h1, intersected: true};
            }

            if (delta1 * delta2 < 0) {
                const t = delta1 / (delta1 - delta2);
                const q = q1 + (q2 - q1) * t;
                const h = systemHeadAt(qDesign, hDesign, q);
                return {q, h, intersected: true};
            }
        }

        const [qLast, hLast] = sorted[sorted.length - 1];
        const deltaLast = Math.abs(hLast - systemHeadAt(qDesign, hDesign, qLast));
        if (deltaLast < bestDiff) {
            bestQ = qLast;
        }

        return {
            q: bestQ,
            h: interpolate(sorted, bestQ),
            intersected: false,
        };
    }

    function lineSeries(points, options) {
        return {
            type: 'line',
            data: points,
            showSymbol: false,
            smooth: false,
            ...options,
        };
    }

    function addCrosshair(series, q, h, xMax, hMax, z) {
        const xArm = xMax * 0.045;
        const xGap = xMax * 0.006;
        const yArm = hMax * 0.075;
        const yGap = hMax * 0.008;

        series.push({
            type: 'line',
            data: [],
            xAxisIndex: 0,
            yAxisIndex: 0,
            z,
            silent: true,
            markLine: {
                symbol: 'none',
                lineStyle: {color: '#d32f2f', width: 2.5},
                data: [
                    [{coord: [q - xArm, h]}, {coord: [q - xGap, h]}],
                    [{coord: [q + xGap, h]}, {coord: [q + xArm, h]}],
                    [{coord: [q, h - yArm]}, {coord: [q, h - yGap]}],
                    [{coord: [q, h + yGap]}, {coord: [q, h + yArm]}],
                ],
            },
        });
    }

    function addCurveLabel(series, point, text, color, position) {
        if (!point) {
            return;
        }

        series.push({
            type: 'scatter',
            xAxisIndex: 0,
            yAxisIndex: 0,
            data: [point],
            symbolSize: 1,
            silent: true,
            z: 8,
            itemStyle: {color: 'transparent'},
            label: {
                show: true,
                formatter: text,
                position: position || 'top',
                distance: 4,
                color,
                fontSize: 12,
                fontWeight: 600,
                backgroundColor: 'rgba(255,255,255,0.9)',
                borderRadius: 3,
                padding: [2, 4],
            },
        });
    }

    function buildOperatingZone(pump) {
        const rpmKeys = Object.keys(pump.curves_by_rpm || {}).sort((a, b) => Number(a) - Number(b));
        if (rpmKeys.length < 2) {
            return pump.operating_zone || [];
        }

        const minFlowQ = number(pump.min_flow_q, pump.q_min);
        const maxQ = number(pump.q_max, minFlowQ);
        const bottomCurve = pump.curves_by_rpm[rpmKeys[0]].h_q;
        const topCurve = pump.curves_by_rpm[rpmKeys[rpmKeys.length - 1]].h_q;
        const samples = 40;
        const qValues = Array.from({length: samples + 1}, (_, index) => (
            minFlowQ + ((maxQ - minFlowQ) * index) / samples
        ));
        const forward = qValues.map((q) => [q, interpolate(topCurve, q)]);
        const backward = qValues.slice().reverse().map((q) => [q, interpolate(bottomCurve, q)]);
        return [...forward, ...backward];
    }

    function getChartLimits(pump, q, h) {
        const chart = pump.chart || {};
        let xMax = chart.x_max != null ? Number(chart.x_max) : Math.max(q * 1.4, number(pump.q_max, q));
        let hMax = chart.h_max != null ? Number(chart.h_max) : Math.max(h * 1.5, number(pump.h_max, h));

        Object.values(pump.curves_by_rpm || {}).forEach((curve) => {
            (curve.h_q || []).forEach(([curveQ, curveH]) => {
                xMax = Math.max(xMax, Number(curveQ) * 1.05);
                hMax = Math.max(hMax, Number(curveH) * 1.08);
            });
        });

        return {
            style: chart.style || 'simple',
            xMax,
            hMax,
            npshrMax: chart.npshr_max != null ? Number(chart.npshr_max) : 15,
            minFlowQ: pump.min_flow_q != null
                ? Number(pump.min_flow_q)
                : Math.round(number(pump.q_min, 0) * 0.4),
            effIsolines: chart.eff_isolines || [],
            powerIsolines: chart.power_isolines || [],
        };
    }

    function buildReferenceSeries(pump, designQ, designH, operating, limits) {
        const system = buildSystemCurve(designQ, designH, limits.xMax);
        const activeRpm = String(pump.rpm);
        const zone = buildOperatingZone(pump);
        const opQ = operating.q;
        const opH = operating.h;
        const series = [];

        if (zone.length) {
            series.push(lineSeries([...zone, zone[0]], {
                xAxisIndex: 0,
                yAxisIndex: 0,
                z: 1,
                silent: true,
                lineStyle: {opacity: 0},
                areaStyle: {color: 'rgba(255, 235, 59, 0.42)'},
            }));
        }

        const efficiencyLabelIndexes = [1, 3, 1, 2, 1, 2];
        const efficiencyLabelPositions = ['left', 'right', 'left', 'left', 'top', 'right'];
        limits.effIsolines.forEach((iso, index) => {
            series.push(lineSeries(iso.points, {
                xAxisIndex: 0,
                yAxisIndex: 0,
                z: 2,
                silent: true,
                lineStyle: {color: '#168449', width: 1.7, opacity: 0.78},
            }));
            const labelIndex = Math.min(
                efficiencyLabelIndexes[index] ?? Math.floor(iso.points.length / 2),
                iso.points.length - 1
            );
            addCurveLabel(
                series,
                iso.label_point || iso.points[labelIndex],
                iso.label,
                '#116b3a',
                efficiencyLabelPositions[index] || 'top'
            );
        });

        const powerLabelIndexes = [2, 3, 2, 3, 2, 3, 2, 3];
        const powerLabelPositions = ['bottom', 'bottom', 'bottom', 'bottom', 'top', 'top', 'top', 'right'];
        limits.powerIsolines.forEach((iso, index) => {
            series.push(lineSeries(iso.points, {
                xAxisIndex: 0,
                yAxisIndex: 0,
                z: 2,
                silent: true,
                lineStyle: {color: '#8d6e63', width: 1.35, type: 'dashed', opacity: 0.62},
            }));
            const labelIndex = Math.min(
                powerLabelIndexes[index] ?? iso.points.length - 1,
                iso.points.length - 1
            );
            addCurveLabel(
                series,
                iso.label_point || iso.points[labelIndex],
                iso.label,
                '#6d4c41',
                powerLabelPositions[index] || 'right'
            );
        });

        Object.entries(pump.curves_by_rpm)
            .sort(([a], [b]) => Number(b) - Number(a))
            .forEach(([rpm, curve]) => {
                const isActive = rpm === activeRpm;
                series.push(lineSeries(curve.h_q, {
                    xAxisIndex: 0,
                    yAxisIndex: 0,
                    z: isActive ? 5 : 4,
                    silent: true,
                    lineStyle: {
                        color: isActive ? '#111' : '#4b5563',
                        width: isActive ? 4 : 1.8,
                        opacity: isActive ? 1 : 0.72,
                    },
                }));
                const labelQ = Math.max(20, limits.xMax * 0.035);
                addCurveLabel(
                    series,
                    [labelQ, interpolate(curve.h_q, labelQ)],
                    `${rpm} rpm`,
                    isActive ? '#000' : '#374151',
                    'right'
                );
            });

        series.push(lineSeries(system, {
            xAxisIndex: 0,
            yAxisIndex: 0,
            z: 4,
            silent: true,
            lineStyle: {color: '#111', width: 2.2},
        }));

        series.push({
            type: 'line',
            data: [],
            xAxisIndex: 0,
            yAxisIndex: 0,
            z: 5,
            silent: true,
            markLine: {
                symbol: 'none',
                lineStyle: {color: '#d32f2f', width: 3},
                data: [[{coord: [limits.minFlowQ, 0]}, {coord: [limits.minFlowQ, limits.hMax]}]],
            },
        });

        addCrosshair(series, opQ, opH, limits.xMax, limits.hMax, 10);
        addCurveLabel(
            series,
            [opQ, opH],
            `Рабочая точка · ${pump.rpm} rpm`,
            '#b91c1c',
            'bottom'
        );

        Object.entries(pump.curves_by_rpm).forEach(([rpm, curve]) => {
            const isActive = rpm === activeRpm;
            series.push(lineSeries(curve.npshr_q, {
                xAxisIndex: 1,
                yAxisIndex: 1,
                z: isActive ? 4 : 3,
                silent: true,
                lineStyle: {color: '#0d47a1', width: isActive ? 3.2 : 2},
            }));
        });

        const activeCurve = pump.curves_by_rpm[activeRpm];
        if (activeCurve) {
            const npshr = interpolate(activeCurve.npshr_q, opQ);
            series.push({
                type: 'scatter',
                xAxisIndex: 1,
                yAxisIndex: 1,
                z: 10,
                data: [[opQ, npshr]],
                symbol: 'circle',
                symbolSize: 7,
                itemStyle: {color: '#d32f2f'},
            });
        }

        return series;
    }

    function buildSimpleSeries(pump, curve, designQ, designH, operating, limits) {
        const system = buildSystemCurve(designQ, designH, limits.xMax);
        const activeRpm = String(pump.rpm);
        const zone = buildOperatingZone(pump);
        const activeCurve = pump.curves_by_rpm[activeRpm] || curve;
        const opQ = operating.q;
        const opH = operating.h;
        const npshr = interpolate(activeCurve.npshr_q, opQ);
        const series = [];

        if (zone.length) {
            series.push(lineSeries([...zone, zone[0]], {
                xAxisIndex: 0,
                yAxisIndex: 0,
                z: 1,
                silent: true,
                lineStyle: {opacity: 0},
                areaStyle: {color: 'rgba(255, 235, 59, 0.35)'},
            }));
        }

        Object.entries(pump.curves_by_rpm)
            .sort(([left], [right]) => Number(right) - Number(left))
            .forEach(([rpm, rpmCurve]) => {
                const isActive = rpm === activeRpm;
                series.push(lineSeries(rpmCurve.h_q, {
                    xAxisIndex: 0,
                    yAxisIndex: 0,
                    z: isActive ? 5 : 4,
                    silent: true,
                    lineStyle: {
                        color: isActive ? '#111' : '#4b5563',
                        width: isActive ? 3.5 : 1.7,
                        opacity: isActive ? 1 : 0.72,
                    },
                }));
                const labelQ = Math.max(20, limits.xMax * 0.035);
                addCurveLabel(
                    series,
                    [labelQ, interpolate(rpmCurve.h_q, labelQ)],
                    `${rpm} rpm`,
                    isActive ? '#000' : '#374151',
                    'right'
                );
            });

        series.push(lineSeries(system, {
            xAxisIndex: 0,
            yAxisIndex: 0,
            z: 4,
            silent: true,
            lineStyle: {color: '#111', width: 2},
        }));

        series.push({
            type: 'line',
            data: [],
            xAxisIndex: 0,
            yAxisIndex: 0,
            z: 5,
            silent: true,
            markLine: {
                symbol: 'none',
                lineStyle: {color: '#d32f2f', width: 2.5},
                data: [[{coord: [limits.minFlowQ, 0]}, {coord: [limits.minFlowQ, limits.hMax]}]],
            },
        });

        addCrosshair(series, opQ, opH, limits.xMax, limits.hMax, 10);
        addCurveLabel(
            series,
            [opQ, opH],
            `Рабочая точка · ${pump.rpm} rpm`,
            '#b91c1c',
            'bottom'
        );

        Object.entries(pump.curves_by_rpm).forEach(([rpm, rpmCurve]) => {
            const isActive = rpm === activeRpm;
            series.push(lineSeries(rpmCurve.npshr_q, {
                xAxisIndex: 1,
                yAxisIndex: 1,
                z: isActive ? 4 : 3,
                silent: true,
                lineStyle: {color: '#0d47a1', width: isActive ? 2.8 : 1.6},
            }));
        });

        series.push({
            type: 'scatter',
            xAxisIndex: 1,
            yAxisIndex: 1,
            z: 10,
            data: [[opQ, npshr]],
            symbol: 'circle',
            symbolSize: 7,
            itemStyle: {color: '#d32f2f'},
        });

        return series;
    }

    function getActiveCurve(pump) {
        const rpmKey = String(pump.rpm);
        if (pump.curves_by_rpm && pump.curves_by_rpm[rpmKey]) {
            return pump.curves_by_rpm[rpmKey];
        }
        const curves = pump.curves_by_rpm ? Object.values(pump.curves_by_rpm) : [];
        return curves[0] || null;
    }

    function calculateBepPercent(effPoints, currentEff) {
        if (!Array.isArray(effPoints) || effPoints.length === 0 || currentEff == null) {
            return null;
        }
        const maxEff = Math.max(...effPoints.map((point) => point[1]));
        if (!maxEff) {
            return null;
        }
        return (currentEff / maxEff) * 100;
    }

    /**
     * Для расчётных моделей подгоняем частоту по законам подобия,
     * чтобы кривая насоса проходила через Design point — тогда
     * пересечение с сетью совпадает с заданной точкой.
     */
    function fitEstimatedPumpToDesign(pump, qDesign, hDesign) {
        if ((pump.chart && pump.chart.style) === 'reference') {
            return;
        }
        if (!pump.rpm_estimated && !pump.estimated) {
            return;
        }

        const curve = getActiveCurve(pump);
        if (!curve || qDesign <= 0 || hDesign <= 0) {
            return;
        }

        let ratio = 1;
        for (let step = 0; step < 10; step += 1) {
            const headOnBase = interpolate(curve.h_q, qDesign / ratio);
            if (!headOnBase || headOnBase <= 0) {
                return;
            }
            const nextRatio = Math.sqrt(hDesign / headOnBase);
            if (!Number.isFinite(nextRatio) || nextRatio <= 0) {
                return;
            }
            if (Math.abs(nextRatio - ratio) < 1e-4) {
                ratio = nextRatio;
                break;
            }
            ratio = nextRatio;
        }

        if (!Number.isFinite(ratio) || ratio <= 0 || Math.abs(ratio - 1) < 0.002) {
            return;
        }

        const nextCurves = {};
        Object.entries(pump.curves_by_rpm).forEach(([rpm, rpmCurve]) => {
            const nextRpm = String(Math.max(1, Math.round(Number(rpm) * ratio)));
            nextCurves[nextRpm] = {
                h_q: rpmCurve.h_q.map(([q, head]) => [
                    roundCurveValue(q * ratio),
                    roundCurveValue(head * ratio * ratio),
                ]),
                eff_q: rpmCurve.eff_q.map(([q, efficiency]) => [
                    roundCurveValue(q * ratio),
                    efficiency,
                ]),
                power_q: rpmCurve.power_q.map(([q, power]) => [
                    roundCurveValue(q * ratio),
                    roundCurveValue(power * ratio * ratio * ratio),
                ]),
                npshr_q: rpmCurve.npshr_q.map(([q, npshr]) => [
                    roundCurveValue(q * ratio),
                    roundCurveValue(npshr * ratio * ratio),
                ]),
            };
        });

        pump.curves_by_rpm = nextCurves;
        pump.rpm = Math.max(1, Math.round(Number(pump.rpm) * ratio));
        pump.rpm_fitted_to_duty = true;
    }

    function preparePumpForDuty(pump, qDesign, hDesign) {
        if (pump.rpm_original == null) {
            pump.rpm_original = pump.rpm;
        } else {
            pump.rpm = pump.rpm_original;
        }
        pump.rpm_fitted_to_duty = false;

        buildApproximateCurves(pump);
        fitEstimatedPumpToDesign(pump, qDesign, hDesign);
        const curve = getActiveCurve(pump);
        if (!curve) {
            return {
                curve: null,
                operating: {q: qDesign, h: hDesign, intersected: false},
                metrics: {
                    head: null,
                    eff: null,
                    power: null,
                    npshr: null,
                    bep: null,
                    q: qDesign,
                    h: hDesign,
                    intersected: false,
                },
            };
        }

        const operating = findOperatingPoint(curve.h_q, qDesign, hDesign);
        const eff = interpolate(curve.eff_q, operating.q);
        const power = interpolate(curve.power_q, operating.q);
        const npshr = interpolate(curve.npshr_q, operating.q);
        const bep = pump.bep_percent != null
            ? Number(pump.bep_percent)
            : calculateBepPercent(curve.eff_q, eff);

        return {
            curve,
            operating,
            metrics: {
                q: operating.q,
                h: operating.h,
                head: operating.h,
                eff,
                power,
                npshr,
                bep,
                intersected: operating.intersected,
            },
        };
    }

    function sortByDutyQuality(pumps, q, h) {
        return pumps.slice().sort((left, right) => {
            const leftMetrics = preparePumpForDuty(left, q, h).metrics;
            const rightMetrics = preparePumpForDuty(right, q, h).metrics;
            const leftScore = (leftMetrics.bep ?? 0) * 1000 + (leftMetrics.eff ?? 0);
            const rightScore = (rightMetrics.bep ?? 0) * 1000 + (rightMetrics.eff ?? 0);
            return rightScore - leftScore;
        });
    }

    function createCell(content, className) {
        const cell = document.createElement('td');
        if (className) {
            cell.className = className;
        }
        if (content instanceof Node) {
            cell.appendChild(content);
        } else {
            cell.textContent = content === null || content === undefined || content === ''
                ? '—'
                : String(content);
        }
        return cell;
    }

    const TABLE_COLUMNS = [
        {key: 'preview', title: 'Preview'},
        {key: 'type', title: 'Type'},
        {key: 'size', title: 'Size'},
        {key: 'brand', title: 'Brand'},
        {key: 'speed', title: 'Speed, rpm'},
        {key: 'head', title: 'Head, m'},
        {key: 'eff', title: 'Eff, %'},
        {key: 'bep', title: 'BEP, %'},
        {key: 'npshr', title: 'NPSHr, m'},
        {key: 'power', title: 'Power, kW'},
        {key: 'motor', title: 'Motor'},
        {key: 'minFlow', title: 'Min flow, m³/h'},
        {key: 'stock', title: 'Наличие'},
    ];

    function buildRowValues(pump, metrics, previewNode, stockNode) {
        const speedNote = pump.rpm_fitted_to_duty
            ? ' (под точку)'
            : (pump.rpm_estimated ? ' (расч.)' : '');
        return {
            preview: previewNode,
            type: pump.type || 'Clear liquids',
            size: pump.size || '—',
            brand: pump.brand || '—',
            speed: `${pump.rpm}${speedNote}`,
            head: format(metrics.head),
            eff: format(metrics.eff),
            bep: format(metrics.bep),
            npshr: format(metrics.npshr),
            power: format(metrics.power),
            motor: pump.motor || (pump.power_max ? `${format(pump.power_max)} kW` : '—'),
            minFlow: format(pump.min_flow_q ?? pump.q_min),
            stock: stockNode,
        };
    }

    class PumpSelector {
        constructor(root) {
            this.root = root;
            this.form = root.querySelector('.aq-pump-selector__form');
            this.results = root.querySelector('.aq-pump-selector__results');
            this.error = root.querySelector('.aq-pump-selector__error');
            this.detail = root.querySelector('.aq-pump-selector__detail');
            this.chartElement = root.querySelector('.aq-pump-selector__chart');
            this.signedParameters = root.dataset.signedParameters;
            this.chart = null;
            this.criteria = null;
            this.previewCharts = new Map();
            this.selectedPumpId = null;

            this.form.addEventListener('submit', (event) => this.submit(event));
            this.form.addEventListener('reset', () => {
                window.setTimeout(() => this.submit(), 0);
            });
            this.submit();
        }

        getCriteria() {
            const data = new FormData(this.form);
            let q = number(data.get('q'), 0);
            if (data.get('qUnit') === 'lps') {
                q *= LPS_TO_M3H;
            }

            return {
                q,
                h: number(data.get('h'), 0),
                rpm: number(data.get('rpm')),
                powerMax: number(data.get('powerMax')),
                dn: number(data.get('dn')),
                brands: data.getAll('brands[]'),
                // Строка Y/N: bool false в Bitrix AJAX часто превращается в true.
                inStockOnly: data.get('inStockOnly') === 'Y' ? 'Y' : 'N',
            };
        }

        submit(event) {
            if (event) {
                event.preventDefault();
            }
            this.criteria = this.getCriteria();
            this.showError('');

            if (this.criteria.q <= 0 || this.criteria.h <= 0) {
                this.showError('Укажите положительные значения расхода и напора.');
                return;
            }

            BX.ajax.runComponentAction('aquaterra:pump.selector', 'select', {
                mode: 'class',
                signedParameters: this.signedParameters,
                data: this.criteria,
            }).then(
                (response) => this.render(response.data),
                (response) => {
                    const message = response.errors && response.errors[0]
                        ? response.errors[0].message
                        : 'Не удалось выполнить подбор.';
                    this.showError(message);
                }
            );
        }

        showError(message) {
            this.error.textContent = message;
            this.error.hidden = message === '';
        }

        render(data) {
            const q = data.designPoint.q;
            const h = data.designPoint.h;
            const exact = sortByDutyQuality(Array.isArray(data.exact) ? data.exact : [], q, h);
            const close = sortByDutyQuality(Array.isArray(data.close) ? data.close : [], q, h);

            this.results.hidden = false;
            this.root.querySelector('.aq-pump-selector__design-point').textContent =
                `Design point: ${format(q)} м³/ч, ${format(h)} м`;

            this.destroyPreviewCharts();
            this.renderGroup('exact', exact);
            this.renderGroup('close', close);

            const empty = exact.length === 0 && close.length === 0;
            this.root.querySelector('.aq-pump-selector__empty').hidden = !empty;
            if (empty) {
                this.detail.hidden = true;
                this.selectedPumpId = null;
                return;
            }

            this.selectPump(exact[0] || close[0]);
        }

        destroyPreviewCharts() {
            this.previewCharts.forEach((chart) => chart.dispose());
            this.previewCharts.clear();
        }

        renderTableHead(group) {
            const headRow = group.querySelector('thead tr');
            headRow.replaceChildren();
            TABLE_COLUMNS.forEach((column) => {
                const cell = document.createElement('th');
                cell.textContent = column.title;
                headRow.appendChild(cell);
            });
        }

        renderGroup(type, pumps) {
            const group = this.root.querySelector(`.aq-pump-selector__group--${type}`);
            const body = group.querySelector('tbody');
            group.hidden = pumps.length === 0;
            this.renderTableHead(group);
            body.replaceChildren();

            const q = this.criteria.q;
            const h = this.criteria.h;

            pumps.forEach((pump) => {
                const prepared = preparePumpForDuty(pump, q, h);
                const metrics = prepared.metrics;
                const row = document.createElement('tr');
                row.dataset.pumpId = String(pump.id);
                if (String(pump.id) === String(this.selectedPumpId)) {
                    row.classList.add('is-selected');
                }

                const preview = document.createElement('div');
                preview.className = 'aq-pump-selector__preview';
                preview.dataset.previewId = `${type}-${pump.id}`;

                const stock = document.createElement('span');
                stock.className = pump.in_stock
                    ? 'aq-pump-selector__badge aq-pump-selector__badge--stock'
                    : 'aq-pump-selector__badge aq-pump-selector__badge--order';
                stock.textContent = pump.in_stock ? 'В наличии' : 'Под заказ';

                const values = buildRowValues(pump, metrics, preview, stock);
                TABLE_COLUMNS.forEach((column) => {
                    const className = column.key === 'preview' ? 'aq-pump-selector__preview-cell' : '';
                    row.appendChild(createCell(values[column.key], className));
                });

                row.addEventListener('click', () => {
                    this.root.querySelectorAll('tbody tr').forEach((item) => {
                        item.classList.remove('is-selected');
                    });
                    row.classList.add('is-selected');
                    this.selectPump(pump);
                });
                body.appendChild(row);
                this.renderPreviewChart(preview, pump, q, h, prepared.operating);
            });
        }

        renderPreviewChart(element, pump, designQ, designH, operating) {
            loadEcharts()
                .then((echartsLib) => {
                    if (!element.isConnected) {
                        return;
                    }

                    const existing = this.previewCharts.get(element);
                    if (existing) {
                        existing.dispose();
                    }

                    const chart = echartsLib.init(element);
                    this.previewCharts.set(element, chart);

                    const curve = getActiveCurve(pump);
                    if (!curve) {
                        return;
                    }

                    const zone = buildOperatingZone(pump);
                    const opQ = operating.q;
                    const opH = operating.h;
                    const xMax = Math.max(designQ * 1.35, number(pump.q_max, designQ), opQ * 1.2);
                    const system = buildSystemCurve(designQ, designH, xMax);
                    const series = [];

                    if (zone.length) {
                        series.push({
                            type: 'line',
                            data: [...zone, zone[0]],
                            showSymbol: false,
                            silent: true,
                            lineStyle: {opacity: 0},
                            areaStyle: {color: 'rgba(255, 235, 59, 0.35)'},
                        });
                    }

                    series.push(
                        {
                            type: 'line',
                            data: curve.h_q,
                            showSymbol: false,
                            lineStyle: {width: 1.5, color: '#111'},
                        },
                        {
                            type: 'line',
                            data: system,
                            showSymbol: false,
                            lineStyle: {width: 1, color: '#666'},
                        },
                        {
                            type: 'scatter',
                            data: [[opQ, opH]],
                            symbol: 'cross',
                            symbolSize: 10,
                            itemStyle: {color: '#e53935'},
                        }
                    );

                    chart.setOption({
                        animation: false,
                        grid: {left: 4, right: 4, top: 4, bottom: 4},
                        xAxis: {type: 'value', show: false, min: 0},
                        yAxis: {type: 'value', show: false, min: 0},
                        series,
                    });
                })
                .catch(() => {
                    // Preview необязателен, если CDN недоступен.
                });
        }

        selectPump(pump) {
            const designQ = this.criteria.q;
            const designH = this.criteria.h;
            const prepared = preparePumpForDuty(pump, designQ, designH);
            if (!prepared.curve) {
                this.detail.hidden = true;
                return;
            }

            this.selectedPumpId = pump.id;
            const metrics = prepared.metrics;
            const operating = prepared.operating;

            this.detail.hidden = false;
            this.detail.querySelector('h3').textContent =
                `${pump.model || `${pump.brand} ${pump.size}`} · ${pump.rpm} rpm`;
            const captionParts = [
                pump.estimated ? 'Ориентировочный расчёт' : 'График',
                `Design point ${format(designQ)} м³/ч / ${format(designH)} м`,
                `рабочая точка (пересечение) ${format(operating.q)} м³/ч / ${format(operating.h)} м`,
                `КПД ${format(metrics.eff)}%`,
                `BEP ${format(metrics.bep)}%`,
                `мощность ${format(metrics.power)} кВт`,
                `NPSHr ${format(metrics.npshr)} м`,
            ];
            if (pump.rpm_fitted_to_duty) {
                captionParts.push(`частота ${pump.rpm} об/мин подобрана под Design point`);
            } else if (pump.rpm_estimated) {
                captionParts.push(`частота ${pump.rpm} об/мин расчётная`);
            }
            this.detail.querySelector('p').textContent = captionParts.join(' · ');

            this.renderChart(pump, prepared.curve, operating);
        }

        renderChart(pump, curve, operating) {
            const requestId = (this.chartRequestId = (this.chartRequestId || 0) + 1);

            loadEcharts()
                .then((echartsLib) => {
                    if (requestId !== this.chartRequestId) {
                        return;
                    }

                    if (this.chart) {
                        this.chart.dispose();
                        this.chart = null;
                    }
                    this.chart = echartsLib.init(this.chartElement);

                    const designQ = this.criteria.q;
                    const designH = this.criteria.h;
                    const limits = getChartLimits(pump, designQ, designH);
                    const isReference = limits.style === 'reference';
                    const series = isReference
                        ? buildReferenceSeries(pump, designQ, designH, operating, limits)
                        : buildSimpleSeries(pump, curve, designQ, designH, operating, limits);

                    // Разметка осей/сетки — как в демо js/app.js.
                    this.chart.setOption({
                        animation: false,
                        backgroundColor: '#fff',
                        legend: {show: false},
                        tooltip: {show: !isReference, trigger: 'item'},
                        grid: [
                            {left: 82, right: 70, top: 28, height: '64%'},
                            {left: 82, right: 70, top: '76%', height: '17%'},
                        ],
                        axisPointer: {link: [{xAxisIndex: [0, 1]}]},
                        xAxis: [
                            {
                                type: 'value',
                                gridIndex: 0,
                                min: 0,
                                max: limits.xMax,
                                interval: 100,
                                axisLine: {lineStyle: {color: '#555', width: 1.5}},
                                splitLine: {lineStyle: {color: '#c8d0d8', width: 1.2}},
                                axisLabel: {show: false},
                            },
                            {
                                type: 'value',
                                gridIndex: 1,
                                min: 0,
                                max: limits.xMax,
                                interval: 100,
                                name: 'm³/hr',
                                nameLocation: 'middle',
                                nameGap: 30,
                                axisLine: {lineStyle: {color: '#555', width: 1.5}},
                                splitLine: {lineStyle: {color: '#c8d0d8', width: 1.2}},
                                axisLabel: {fontSize: 13},
                            },
                        ],
                        yAxis: [
                            {
                                type: 'value',
                                gridIndex: 0,
                                min: 0,
                                max: limits.hMax,
                                interval: 20,
                                name: 'Head - m',
                                nameLocation: 'middle',
                                nameGap: 54,
                                nameTextStyle: {fontSize: 14, fontWeight: 600},
                                axisLine: {lineStyle: {color: '#555', width: 1.5}},
                                splitLine: {lineStyle: {color: '#c8d0d8', width: 1.2}},
                                axisLabel: {fontSize: 13},
                            },
                            {
                                type: 'value',
                                gridIndex: 1,
                                min: 0,
                                max: limits.npshrMax,
                                interval: 5,
                                name: 'NPSHr - m',
                                nameLocation: 'middle',
                                nameGap: 48,
                                nameTextStyle: {fontSize: 14, fontWeight: 600},
                                axisLine: {lineStyle: {color: '#555', width: 1.5}},
                                splitLine: {lineStyle: {color: '#c8d0d8', width: 1.2}},
                                axisLabel: {fontSize: 13},
                            },
                        ],
                        series,
                    }, true);
                    this.chart.resize();
                })
                .catch(() => {
                    this.showError(
                        'Библиотека графиков не загружена. Проверьте доступ к CDN или CSP сайта.'
                    );
                });
        }
    }

    function initialize() {
        loadEcharts().catch(() => {
            // Ошибку покажем при попытке построить график.
        });

        document.querySelectorAll('.aq-pump-selector').forEach((root) => {
            if (!root.dataset.initialized) {
                root.dataset.initialized = 'Y';
                new PumpSelector(root);
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initialize);
    } else {
        initialize();
    }

    window.addEventListener('resize', () => {
        document.querySelectorAll('.aq-pump-selector__chart, .aq-pump-selector__preview').forEach((element) => {
            const chart = window.echarts && window.echarts.getInstanceByDom(element);
            if (chart) {
                chart.resize();
            }
        });
    });
}());

