function showSidebar(){
    const sidebar = document.querySelector('.sidebar')
    sidebar.style.display ='flex'
}
function hideSidebar(){
    const sidebar = document.querySelector('.sidebar')
    sidebar.style.display ='none'
}
/* Video-------------------------*/
const buy = document.querySelector("#buy");
const play = document.querySelector(".play");
const close = document.querySelector("#close");

 buy.addEventListener("click",()=>{
    play.style.display="block"
 })

 close.addEventListener("click",()=>{
    play.style.display="none"
 })

//  what we offer slider show


        document.addEventListener('DOMContentLoaded', function() {
            const slider = document.getElementById("slider");
            const cards = slider.querySelectorAll(".car-card");
            const prevBtn = document.querySelector(".prev");
            const nextBtn = document.querySelector(".next");
            
            let currentIndex = 0;
            let visibleCards = 3; // Default for desktop
            
            // Function to update visible cards based on screen size
            function updateVisibleCards() {
                if (window.innerWidth <= 480) {
                    visibleCards = 1;
                } else if (window.innerWidth <= 768) {
                    visibleCards = 2;
                } else {
                    visibleCards = 3;
                }
            }
            
            // Initialize
            updateVisibleCards();
            
            // Update slider position
            function updateSlider() {
                const cardWidth = 100 / visibleCards;
                const offset = -currentIndex * cardWidth;
                slider.style.transform = `translateX(${offset}%)`;
            }
            
            // Next button event
            nextBtn.addEventListener("click", () => {
                if (currentIndex < cards.length - visibleCards) {
                    currentIndex++;
                    updateSlider();
                } else {
                    // Loop back to start
                    currentIndex = 0;
                    updateSlider();
                }
            });
            
            // Previous button event
            prevBtn.addEventListener("click", () => {
                if (currentIndex > 0) {
                    currentIndex--;
                    updateSlider();
                } else {
                    // Loop to end
                    currentIndex = cards.length - visibleCards;
                    updateSlider();
                }
            });
            
            // Handle window resize
            window.addEventListener('resize', function() {
                const oldVisibleCards = visibleCards;
                updateVisibleCards();
                
                // Adjust current index if needed
                if (currentIndex > cards.length - visibleCards) {
                    currentIndex = Math.max(0, cards.length - visibleCards);
                }
                
                // Only update if visible cards count changed
                if (oldVisibleCards !== visibleCards) {
                    updateSlider();
                }
            });
            
            // Touch swipe support for mobile
            let startX = 0;
            let endX = 0;
            
            slider.addEventListener('touchstart', (e) => {
                startX = e.touches[0].clientX;
            });
            
            slider.addEventListener('touchend', (e) => {
                endX = e.changedTouches[0].clientX;
                handleSwipe();
            });
            
            function handleSwipe() {
                const swipeThreshold = 50;
                
                if (startX - endX > swipeThreshold) {
                    // Swipe left - next
                    if (currentIndex < cards.length - visibleCards) {
                        currentIndex++;
                        updateSlider();
                    }
                } else if (endX - startX > swipeThreshold) {
                    // Swipe right - previous
                    if (currentIndex > 0) {
                        currentIndex--;
                        updateSlider();
                    }
                }
            }
            
            // Auto slide (optional)
            let autoSlideInterval;
            
            function startAutoSlide() {
                autoSlideInterval = setInterval(() => {
                    if (currentIndex < cards.length - visibleCards) {
                        currentIndex++;
                    } else {
                        currentIndex = 0;
                    }
                    updateSlider();
                }, 5000); // Change slide every 5 seconds
            }
            
            function stopAutoSlide() {
                clearInterval(autoSlideInterval);
            }
            
            // Start auto slide on load
            startAutoSlide();
            
            // Pause auto slide on hover
            slider.addEventListener('mouseenter', stopAutoSlide);
            slider.addEventListener('mouseleave', startAutoSlide);
            
            // Pause auto slide on touch
            slider.addEventListener('touchstart', stopAutoSlide);
            slider.addEventListener('touchend', () => {
                setTimeout(startAutoSlide, 3000);
            });
        });

