/* EcoThreads - Interactive Elements and Nature Particle System */

document.addEventListener("DOMContentLoaded", function() {
    
    // 1. Initialize gentle nature background
    initNatureCanvas();

    // 2. Handle the Buy Action seamlessly
    const buyForm = document.getElementById("buyForm");
    const buyBtn = document.getElementById("buyBtn");
    const bundleScene = document.getElementById("bundleScene");

    if (buyForm && buyBtn && bundleScene) {
        buyForm.addEventListener("submit", function(e) {
            e.preventDefault(); 
            
            // Add a gentle floating animation to signify processing
            bundleScene.classList.add("bundle-processing");
            
            // Update button state
            buyBtn.innerText = "Packing your eco-bundle...";
            buyBtn.style.background = "#4caf50";
            buyBtn.classList.remove("pulse-green");
            
            // Artificial delay to simulate processing before PHP refresh
            setTimeout(() => {
                buyForm.submit();
            }, 1000);
        });
    }

    // 3. Staggered reveal for the purchased items
    const resultsOverlay = document.getElementById("resultsOverlay");
    const closeResultsBtn = document.getElementById("closeResultsBtn");

    if (resultsOverlay) {
        const itemCards = resultsOverlay.querySelectorAll(".item-card");
        
        // Reveal cards one by one like unpacking
        itemCards.forEach((card, index) => {
            setTimeout(() => {
                card.classList.add("card-show");
            }, 200 * (index + 1));
        });

        // Close overlay and clean URL
        if (closeResultsBtn) {
            closeResultsBtn.addEventListener("click", function() {
                resultsOverlay.style.opacity = '0';
                resultsOverlay.style.transition = 'opacity 0.4s ease';
                
                setTimeout(() => {
                    window.location.href = 'index.php';
                }, 400);
            });
        }
    }
});

// Canvas Particle System simulating falling leaves / pollen
function initNatureCanvas() {
    const canvas = document.getElementById("natureCanvas");
    if (!canvas) return;
    const ctx = canvas.getContext("2d");

    let particles = [];
    const particleCount = 40; 

    function resize() {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
    }
    window.addEventListener("resize", resize);
    resize();

    class LeafParticle {
        constructor() {
            this.reset();
            this.y = Math.random() * canvas.height; // initial random spread
        }

        reset() {
            this.x = Math.random() * canvas.width;
            this.y = -10;
            this.size = Math.random() * 3 + 2;
            this.speedY = Math.random() * 1 + 0.5; // fall downwards
            this.speedX = Math.random() * 0.5 - 0.25; // drift left/right
            this.opacity = Math.random() * 0.5 + 0.1;
        }

        update() {
            this.y += this.speedY;
            this.x += this.speedX + Math.sin(this.y * 0.02) * 0.5; // gentle sway

            // Reset when it goes off screen
            if (this.y > canvas.height + 10) {
                this.reset();
            }
        }

        draw() {
            ctx.fillStyle = `rgba(129, 199, 132, ${this.opacity})`; // Soft green
            ctx.beginPath();
            ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
            ctx.fill();
        }
    }

    function init() {
        particles = [];
        for (let i = 0; i < particleCount; i++) {
            particles.push(new LeafParticle());
        }
    }

    function animate() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        for (let i = 0; i < particles.length; i++) {
            particles[i].update();
            particles[i].draw();
        }
        requestAnimationFrame(animate);
    }

    init();
    animate();
}