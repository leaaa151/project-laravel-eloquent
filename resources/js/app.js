import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const trail = document.createElement('div');
    trail.className = 'cursor-trail';
    document.body.appendChild(trail);

    window.addEventListener('mousemove', (event) => {
        trail.style.left = `${event.clientX}px`;
        trail.style.top = `${event.clientY}px`;
    });

    window.addEventListener('mouseout', () => {
        trail.style.opacity = '0';
    });

    window.addEventListener('mouseover', () => {
        trail.style.opacity = '0.8';
    });

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, {
        threshold: 0.2,
    });

    document.querySelectorAll('.smooth-fade').forEach((element) => {
        observer.observe(element);
    });
});
