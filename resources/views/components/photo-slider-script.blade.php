<script>
    document.addEventListener('DOMContentLoaded', () => {
        const slider = document.getElementById('photo-slider');
        const slides = slider.children;
        const slideWidth = slides[0].offsetWidth + 24; // width + margin
        let currentIndex = 0;

        let autoSlideInterval = setInterval(slideNext, 3000); // slide every 3 seconds

        function slideNext() {
            currentIndex++;
            if (currentIndex >= slides.length) {
                currentIndex = 0;
            }
            setTranslateX(-currentIndex * slideWidth);
        }

        function setTranslateX(value) {
            slider.style.transform = `translateX(${value}px)`;
        }

        // Drag support
        let isDragging = false;
        let startX = 0;
        let currentTranslate = 0;
        let prevTranslate = 0;

        slider.addEventListener('mousedown', dragStart);
        slider.addEventListener('touchstart', dragStart);

        slider.addEventListener('mousemove', dragMove);
        slider.addEventListener('touchmove', dragMove);

        slider.addEventListener('mouseup', dragEnd);
        slider.addEventListener('mouseleave', dragEnd);
        slider.addEventListener('touchend', dragEnd);

        function dragStart(event) {
            isDragging = true;
            startX = getPositionX(event);
            prevTranslate = currentTranslate;
            clearInterval(autoSlideInterval);
        }

        function dragMove(event) {
            if (!isDragging) return;
            const currentPosition = getPositionX(event);
            const deltaX = currentPosition - startX;
            currentTranslate = prevTranslate + deltaX;
            setTranslateX(currentTranslate);
        }

        function dragEnd() {
            if (!isDragging) return;
            isDragging = false;
            const movedBy = currentTranslate - prevTranslate;

            if (movedBy < -100 && currentIndex < slides.length - 1) currentIndex++;
            if (movedBy > 100 && currentIndex > 0) currentIndex--;

            setTranslateX(-currentIndex * slideWidth);
            autoSlideInterval = setInterval(slideNext, 3000);
        }

        function getPositionX(event) {
            return event.type.includes('mouse') ? event.pageX : event.touches[0].clientX;
        }
    });
</script>
