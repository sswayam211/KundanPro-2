// displaying nav bar when button clicked
try {
    let navButton = document.querySelector('.nav-button');
    let hideNavButton = document.querySelector('.hide-nav-button');
    let NavLinks = document.querySelector('.link-part');
    let screenWidth = window.innerWidth;
    console.log(screenWidth);

    let dropLink = document.querySelector('.drop-link > .nav-links');
    let dropMenu = document.querySelector('.drop-link .drop-menu');

    window.addEventListener('resize', () => {
        screenWidth = window.innerWidth;
        if (screenWidth >= 820) {
            NavLinks.style.display = 'flex';
        }
    });

    if (dropLink && dropMenu) {
        dropLink.addEventListener('click', (e) => {
            e.preventDefault();
            dropMenu.classList.toggle('open');
            dropLink.parentElement.classList.toggle('open');
        });
    }

    if (screenWidth >= 820) {
        NavLinks.style.display = 'flex';
    } else {
        navButton.addEventListener('click', () => {
            NavLinks.style.display = 'block';
            setTimeout(() => {
                NavLinks.style.right = '0px';
            }, 30);
        });

        hideNavButton.addEventListener('click', () => {
            NavLinks.style.right = '-100%';
            setTimeout(() => {
                NavLinks.style.display = 'none';
            }, 300);
        });
    }

} catch (err) {
    console.log(err);

}


// results counting code 
try {
    const resultsSection = document.querySelector('.results');
    const resultCounters = document.querySelectorAll('.results-container .box h2');
    let resultsAnimated = false;

    function getCounterConfig(node) {
        const storedTarget = node.getAttribute('data-target');
        const storedSuffix = node.getAttribute('data-suffix');

        if (storedTarget !== null) {
            return {
                target: parseInt(storedTarget, 10) || 0,
                suffix: storedSuffix || ''
            };
        }

        const match = node.textContent.trim().match(/^(\d+)(.*)$/);
        return {
            target: match ? parseInt(match[1], 10) : 0,
            suffix: match ? match[2] : ''
        };
    }

    function animateResultsCounters() {
        if (resultsAnimated || resultCounters.length === 0) return;
        resultsAnimated = true;

        const duration = 1500;
        const startTime = performance.now();
        const counters = Array.from(resultCounters).map((node) => {
            const { target, suffix } = getCounterConfig(node);
            return { node, target, suffix };
        });

        function step(timestamp) {
            const elapsed = Math.min(timestamp - startTime, duration);
            const progress = elapsed / duration;

            counters.forEach(({ node, target, suffix }) => {
                const current = Math.round(target * progress);
                node.textContent = `${current}${suffix}`;
            });

            if (elapsed < duration) {
                requestAnimationFrame(step);
            } else {
                counters.forEach(({ node, target, suffix }) => {
                    node.textContent = `${target}${suffix}`;
                });
            }
        }

        requestAnimationFrame(step);
    }

    if (resultsSection) {
        const observer = new IntersectionObserver((entries, observerInstance) => {
            entries.forEach((entry) => {
                if (entry.intersectionRatio >= 0.3) {
                    animateResultsCounters();
                    observerInstance.disconnect();
                }
            });
        }, {
            rootMargin: '0px 0px -50% 0px',
            threshold: [0, 0.3]
        });

        observer.observe(resultsSection);
    }
} catch (err) {
    console.log(err);

}

try {
    const formFields = document.querySelectorAll('.contact .form-group input, .contact .form-group textarea');

    formFields.forEach((field) => {
        const wrapper = field.closest('.form-group');

        const updateFilledState = () => {
            if (field.value.trim() !== '') {
                wrapper.classList.add('filled');
            } else {
                wrapper.classList.remove('filled');
            }
        };

        field.addEventListener('focus', () => wrapper.classList.add('focused'));
        field.addEventListener('blur', () => {
            wrapper.classList.remove('focused');
            updateFilledState();
        });
        field.addEventListener('input', updateFilledState);

        updateFilledState();
    });
} catch (err) {
    console.log(err);

}