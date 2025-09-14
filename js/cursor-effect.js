const canvas = document.createElement('canvas');
canvas.id = 'drawingCanvas';
document.body.appendChild(canvas);

const ctx = canvas.getContext('2d');

function resizeCanvas() {
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
}
resizeCanvas();
window.addEventListener('resize', resizeCanvas);

const strokes = [];
let lastX = null;
let lastY = null;

function addStroke(x, y) {
    const now = Date.now();
    if (lastX !== null && lastY !== null) {
        strokes.push({ x1: lastX, y1: lastY, x2: x, y2: y, time: now });
    }
    lastX = x;
    lastY = y;
}

document.addEventListener('DOMContentLoaded', function() {
    // Only enable cursor effect if not a touch device
    if (!('ontouchstart' in window) && !navigator.maxTouchPoints) {
        document.addEventListener('mousemove', (e) => {
            addStroke(e.clientX, e.clientY);
        });

        document.addEventListener('mouseleave', () => {
            lastX = null;
            lastY = null;
        });
    }
});

document.addEventListener('touchmove', (e) => {
    e.preventDefault(); // Prevent scrolling
    const touch = e.touches[0];
    addStroke(touch.clientX, touch.clientY);
}, { passive: false });

document.addEventListener('touchend', () => {
    lastX = null;
    lastY = null;
});

function drawAndFade() {
    const now = Date.now();
    const lifetime = 4000;
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    for (let stroke of strokes) {
        const age = now - stroke.time;
        if (age > lifetime) continue;
        const opacity = 1 - (age / lifetime);
        ctx.strokeStyle = `rgba(128, 0, 128, ${opacity})`;
        ctx.lineWidth = 2;
        ctx.lineCap = 'round';
        ctx.beginPath();
        ctx.moveTo(stroke.x1, stroke.y1);
        ctx.lineTo(stroke.x2, stroke.y2);
        ctx.stroke();
    }

    // Clean up old strokes
    while (strokes.length > 0 && now - strokes[0].time > lifetime) {
        strokes.shift();
    }

    requestAnimationFrame(drawAndFade);
}

drawAndFade();
