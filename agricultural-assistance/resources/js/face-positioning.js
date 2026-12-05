export const DISTANCE_VALIDATION = Object.freeze({
    closerIncrease: 0.12,
    fartherDecrease: 0.10,
    confirmationMs: 400,
    faceSizeFilterAlpha: 0.75
});

export function smoothFaceWidth(currentWidth, previousWidth) {
    if (previousWidth === null) {
        return currentWidth;
    }

    return previousWidth +
        DISTANCE_VALIDATION.faceSizeFilterAlpha *
        (currentWidth - previousWidth);
}

export function measureFace(landmarks) {
    if (!Array.isArray(landmarks) || landmarks.length <= 454) {
        return null;
    }

    const xs = landmarks.map(point => point.x);
    const ys = landmarks.map(point => point.y);
    const minX = Math.min(...xs);
    const maxX = Math.max(...xs);
    const minY = Math.min(...ys);
    const maxY = Math.max(...ys);
    const fitsOval = landmarks.every(point => {
        const horizontal = (point.x - 0.5) / 0.28;
        const vertical = (point.y - 0.5) / 0.44;

        return horizontal * horizontal + vertical * vertical <= 1;
    });
    const eyeCenter = (landmarks[33].x + landmarks[263].x) / 2;
    const eyeDistance = Math.abs(landmarks[33].x - landmarks[263].x);

    if (eyeDistance === 0) {
        return null;
    }

    return {
        minX,
        maxX,
        minY,
        maxY,
        width: maxX - minX,
        centerX: (minX + maxX) / 2,
        centerY: (minY + maxY) / 2,
        fitsOval,
        yaw: (landmarks[1].x - eyeCenter) / eyeDistance
    };
}

export function matchesPositionStep(step, face, references) {
    if (!face) {
        return false;
    }

    switch (step) {
        case 'front':
            return Math.abs(face.yaw) <= 0.12 &&
                face.width >= 0.18 &&
                face.width <= 0.62;
        case 'left':
            return face.yaw >= 0.20;
        case 'right':
            return face.yaw <= -0.20;
        case 'closer':
            return Boolean(references.frontWidth) &&
                face.width >= references.frontWidth *
                    (1 + DISTANCE_VALIDATION.closerIncrease) &&
                face.width <= 0.72;
        case 'farther':
            return Boolean(references.frontWidth && references.closeWidth) &&
                face.width <= references.closeWidth *
                    (1 - DISTANCE_VALIDATION.fartherDecrease) &&
                face.width >= references.frontWidth * 0.85 &&
                face.width <= references.frontWidth * 1.15;
        default:
            return false;
    }
}
