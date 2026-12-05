import assert from 'node:assert/strict';
import test from 'node:test';

import {
    DISTANCE_VALIDATION,
    matchesPositionStep,
    measureFace,
    smoothFaceWidth
} from '../../resources/js/face-positioning.js';

const references = {
    frontWidth: 0.3,
    closeWidth: 0.4
};

function face(width, yaw = 0) {
    return { width, yaw };
}

test('requires the requested look direction for left and right steps', () => {
    assert.equal(matchesPositionStep('left', face(0.3, 0.22), references), true);
    assert.equal(matchesPositionStep('left', face(0.3, -0.22), references), false);
    assert.equal(matchesPositionStep('right', face(0.3, -0.22), references), true);
    assert.equal(matchesPositionStep('right', face(0.3, 0.22), references), false);
});

test('requires moving closer and returning near the original distance', () => {
    assert.equal(matchesPositionStep('closer', face(0.337), references), true);
    assert.equal(matchesPositionStep('closer', face(0.335), references), false);

    const distanceReferences = {
        frontWidth: 0.3,
        closeWidth: 0.34
    };

    assert.equal(
        matchesPositionStep('farther', face(0.306), distanceReferences),
        true
    );
    assert.equal(
        matchesPositionStep('farther', face(0.31), distanceReferences),
        false
    );
    assert.equal(
        matchesPositionStep('farther', face(0.2), distanceReferences),
        false
    );
});

test('uses short confirmation and configurable relative distance thresholds', () => {
    assert.equal(DISTANCE_VALIDATION.confirmationMs, 400);
    assert.equal(DISTANCE_VALIDATION.closerIncrease, 0.12);
    assert.equal(DISTANCE_VALIDATION.fartherDecrease, 0.10);
    assert.equal(DISTANCE_VALIDATION.faceSizeFilterAlpha, 0.75);
});

test('filters face-size noise without suppressing a real movement', () => {
    assert.equal(smoothFaceWidth(0.3, null), 0.3);
    assert.ok(smoothFaceWidth(0.36, 0.3) >= 0.3 * 1.12);
});

test('rejects missing measurements and unsupported steps', () => {
    assert.equal(matchesPositionStep('front', null, references), false);
    assert.equal(matchesPositionStep('other', face(0.3), references), false);
});

test('measures yaw and verifies that all landmarks fit inside the guide oval', () => {
    const landmarks = Array.from({ length: 478 }, () => ({
        x: 0.5,
        y: 0.5
    }));
    landmarks[1] = { x: 0.52, y: 0.48 };
    landmarks[10] = { x: 0.5, y: 0.22 };
    landmarks[33] = { x: 0.45, y: 0.4 };
    landmarks[152] = { x: 0.5, y: 0.78 };
    landmarks[234] = { x: 0.36, y: 0.5 };
    landmarks[263] = { x: 0.55, y: 0.4 };
    landmarks[454] = { x: 0.64, y: 0.5 };

    const measured = measureFace(landmarks);

    assert.ok(measured);
    assert.equal(measured.fitsOval, true);
    assert.ok(measured.yaw > 0);

    landmarks[234] = { x: 0.1, y: 0.5 };
    assert.equal(measureFace(landmarks).fitsOval, false);
});
