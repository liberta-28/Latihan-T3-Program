// custom.js - Enhanced Baskin Robbins Effects

document.addEventListener("DOMContentLoaded", function () {
    console.log("Baskin Robbins JS Loaded!");

    // ===== NAVBAR SCROLL EFFECT =====
    const navbar = document.querySelector(".navbar");
    window.addEventListener("scroll", function () {
        if (window.scrollY > 100) {
            navbar.style.background = "linear-gradient(135deg, #D70060 0%, #0047AB 100%)";
            navbar.style.backdropFilter = "blur(10px)";
        } else {
            navbar.style.background = "";
            navbar.style.backdropFilter = "";
        }
    });

    // ===== ENHANCED MENU ITEMS INTERACTION =====
    const menuItems = document.querySelectorAll('.col-sm-4');
    
    menuItems.forEach((item, index) => {
        const img = item.querySelector('img');
        const title = item.querySelector('h2');
        const imgContainer = item.querySelector('.img-hover-zoom');
        
        // Add ice cream flavor data
        const flavors = [
            { name: "Cup", color: "#FF6B9D", emoji: "🍨" },
            { name: "Cone", color: "#4FC3F7", emoji: "🍦" },
            { name: "Sundaes", color: "#FFD54F", emoji: "🍧" }
        ];
        
        const flavor = flavors[index];
        
        // Mouse enter effect
        item.addEventListener('mouseenter', function() {
            // Scale and lift effect
            this.style.transform = 'translateY(-15px) scale(1.05)';
            this.style.boxShadow = `0 25px 50px ${flavor.color}40`;
            
            // Bounce animation for image
            img.style.animation = 'bounce 0.6s ease';
            
            // Color change for title
            title.style.color = flavor.color;
            title.style.transform = 'scale(1.1)';
            title.innerHTML = `${flavor.emoji} ${flavor.name} ${flavor.emoji}`;
            
            // Add sparkle particles
            createSparkleParticles(this, flavor.color);
            
            // Add border glow
            imgContainer.style.borderColor = flavor.color;
            imgContainer.style.boxShadow = `0 0 20px ${flavor.color}`;
        });
        
        // Mouse leave effect
        item.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
            this.style.boxShadow = '0 10px 30px rgba(215, 0, 96, 0.1)';
            
            // Reset title
            title.style.color = '';
            title.style.transform = 'scale(1)';
            title.innerHTML = flavor.name;
            
            // Remove particles
            removeParticles(this);
            
            // Reset image container
            imgContainer.style.borderColor = '';
            imgContainer.style.boxShadow = '';
        });
        
        // Click effect - Show flavor details
        item.addEventListener('click', function(e) {
            e.preventDefault();
            showFlavorDetails(flavor, index);
            
            // Add click animation
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = 'scale(1)';
            }, 150);
        });
    });

    // ===== SPARKLE PARTICLE EFFECT =====
    function createSparkleParticles(parentElement, color) {
        removeParticles(parentElement);
        
        const sparkleCount = 12;
        for (let i = 0; i < sparkleCount; i++) {
            const sparkle = document.createElement('div');
            sparkle.className = 'sparkle';
            
            const angle = (i / sparkleCount) * Math.PI * 2;
            const distance = 80;
            const x = Math.cos(angle) * distance;
            const y = Math.sin(angle) * distance;
            
            sparkle.style.cssText = `
                position: absolute;
                left: 50%;
                top: 50%;
                width: 15px;
                height: 15px;
                background: radial-gradient(circle, ${color} 0%, transparent 70%);
                border-radius: 50%;
                pointer-events: none;
                z-index: 10;
                transform: translate(-50%, -50%) translate(${x}px, ${y}px);
                animation: sparkle 1s ease-out ${i * 0.1}s forwards;
            `;
            
            parentElement.appendChild(sparkle);
        }
    }
    
    function removeParticles(parentElement) {
        const particles = parentElement.querySelectorAll('.menu-particle, .sparkle');
        particles.forEach(particle => particle.remove());
    }

    // ===== FLAVOR DETAILS MODAL =====
    function showFlavorDetails(flavor, index) {
        const flavorDetails = {
            0: {
                name: "Ice Cream Cup",
                description: "Creamy Baskin Robbins ice cream served in our signature cup. Perfect for enjoying your favorite flavors anytime!",
                flavors: ["Chocolate", "Vanilla", "Strawberry", "Mint Chocolate Chip", "Pralines 'n Cream"],
                price: "$4.99 - $8.99",
                features: ["Multiple Sizes", "Mix & Match Flavors", "Toppings Available"]
            },
            1: {
                name: "Ice Cream Cone",
                description: "Classic cone with your choice of delicious Baskin Robbins flavors. The perfect handheld treat!",
                flavors: ["Butter Pecan", "Cookies & Cream", "Pistachio Almond", "Rocky Road", "Rainbow Sherbet"],
                price: "$3.99 - $6.99",
                features: ["Sugar Cone", "Waffle Cone", "Double Scoop Option"]
            },
            2: {
                name: "Special Sundaes",
                description: "Decadent sundaes loaded with toppings, sauces, and whipped cream. A true indulgence!",
                flavors: ["Hot Fudge Brownie", "Caramel Praline", "Strawberry Shortcake", "Pineapple Coconut"],
                price: "$6.99 - $12.99",
                features: ["Hot Fudge", "Caramel Sauce", "Whipped Cream", "Cherry on Top"]
            }
        };
        
        const detail = flavorDetails[index];
        
        // Create modal
        let modal = document.getElementById('flavorModal');
        if (!modal) {
            modal = document.createElement('div');
            modal.id = 'flavorModal';
            modal.className = 'modal fade';
            modal.innerHTML = `
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content" style="border-radius: 20px; overflow: hidden;">
                        <div class="modal-header" style="background: linear-gradient(135deg, #D70060 0%, #0047AB 100%); color: white; border: none;">
                            <h5 class="modal-title" style="font-weight: bold;">${detail.name}</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body" style="background: #FFF5F9; padding: 30px;">
                            <div class="row">
                                <div class="col-md-6">
                                    <h4 style="color: #D70060; margin-bottom: 15px;">Description</h4>
                                    <p style="color: #333; line-height: 1.6;">${detail.description}</p>
                                    
                                    <h4 style="color: #D70060; margin-top: 25px; margin-bottom: 15px;">Popular Flavors</h4>
                                    <div id="modalFlavorList"></div>
                                </div>
                                <div class="col-md-6">
                                    <h4 style="color: #D70060; margin-bottom: 15px;">Features</h4>
                                    <ul style="color: #333;">
                                        ${detail.features.map(feature => `<li>${feature}</li>`).join('')}
                                    </ul>
                                    
                                    <div class="text-center mt-4">
                                        <div class="price-tag">${detail.price}</div>
                                        <button class="btn btn-primary mt-3" style="background: linear-gradient(135deg, #D70060, #0047AB); border: none; padding: 12px 30px; border-radius: 25px; font-weight: bold;">
                                            Add to Cart 🛒
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
        } else {
            // Update existing modal content
            modal.querySelector('.modal-title').textContent = detail.name;
            modal.querySelector('.modal-body p').textContent = detail.description;
            modal.querySelector('.price-tag').textContent = detail.price;
            modal.querySelector('ul').innerHTML = detail.features.map(feature => `<li>${feature}</li>`).join('');
        }

        // Update flavor badges
        const flavorList = detail.flavors.map(flav => 
            `<span class="flavor-badge">${flav}</span>`
        ).join('');
        document.getElementById('modalFlavorList').innerHTML = flavorList;
        
        // Show modal
        const bootstrapModal = new bootstrap.Modal(modal);
        bootstrapModal.show();
    }

    // ===== CONTACT FORM ENHANCEMENT =====
    const form = document.querySelector(".contact-form");
    if (form) {
        form.addEventListener("submit", function (e) {
            e.preventDefault();
            
            // Show Baskin Robbins style alert
            showBRAlert("Thank you for contacting Baskin Robbins! We'll get back to you soon with sweet deals! 🍦", "success");
            
            // Add celebration effect
            createCelebration();
            form.reset();
        });
    }

    // ===== BASKIN ROBBINS ALERT =====
    function showBRAlert(message, type) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `br-alert alert-${type}`;
        alertDiv.innerHTML = `
            <div class="br-alert-content">
                <span class="br-alert-icon">🍦</span>
                <span class="br-alert-message">${message}</span>
                <button class="br-alert-close">&times;</button>
            </div>
        `;
        
        document.body.appendChild(alertDiv);
        
        setTimeout(() => alertDiv.classList.add('show'), 100);
        
        alertDiv.querySelector('.br-alert-close').addEventListener('click', function() {
            alertDiv.classList.remove('show');
            setTimeout(() => alertDiv.remove(), 300);
        });
        
        setTimeout(() => {
            if (alertDiv.parentElement) {
                alertDiv.classList.remove('show');
                setTimeout(() => alertDiv.remove(), 300);
            }
        }, 5000);
    }

    // ===== CELEBRATION EFFECT =====
    function createCelebration() {
        const celebration = document.createElement('div');
        celebration.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 9998;
        `;
        
        document.body.appendChild(celebration);
        
        // Create multiple ice cream emojis
        for (let i = 0; i < 20; i++) {
            const emoji = document.createElement('div');
            emoji.innerHTML = '🍦';
            emoji.style.cssText = `
                position: absolute;
                font-size: 2rem;
                left: ${Math.random() * 100}%;
                top: -50px;
                animation: fall ${2 + Math.random() * 2}s ease-in forwards;
                animation-delay: ${i * 0.1}s;
            `;
            
            celebration.appendChild(emoji);
        }
        
        // Clean up after animation
        setTimeout(() => {
            celebration.remove();
        }, 3000);
    }

    // Add fall animation for celebration
    const style = document.createElement('style');
    style.textContent = `
        @keyframes fall {
            to {
                transform: translateY(100vh) rotate(360deg);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);
});