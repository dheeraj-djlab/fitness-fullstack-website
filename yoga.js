document.addEventListener('DOMContentLoaded', () => {

    const modal = document.getElementById('poseModal');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const poseImage = document.getElementById('poseImage');
    const poseName = document.getElementById('poseName');
    const poseDesc = document.getElementById('poseDesc');
    const poseHowTo = document.getElementById('poseHowTo');
    const startPoseBtn = document.getElementById('startPoseBtn');
    const timerLabel = document.getElementById('timerLabel');
    const spiralProgress = document.querySelector('.spiral-progress');

    const startAudio = document.getElementById('startAudio');
    const endAudio = document.getElementById('endAudio');
    
    // Message box with OK button
    const customMessageBox = document.getElementById('customMessageBox');
    const messageText = document.getElementById('messageText');
    const messageOkBtn = document.getElementById('messageOkBtn');

    let timerInterval = null;
    const poseDuration = 60;         // 1 minute
    const restDuration = 10;         // 10 seconds
    const circumference = 2 * Math.PI * 45;
    if (spiralProgress) {
        spiralProgress.style.strokeDasharray = circumference;
    }

    function resetTimer() {
        clearInterval(timerInterval);
        timerInterval = null;
        if (timerLabel) timerLabel.textContent = formatTime(poseDuration);
        setSpiralProgress(0);
        if (startPoseBtn) startPoseBtn.disabled = false;
    }

    window.openPoseFromCard = function(cardElement) {
        const asana = {
            name: cardElement.dataset.name,
            img: cardElement.dataset.img,
            desc: cardElement.dataset.desc,
            howTo: cardElement.dataset.howto
        };
        if (poseImage) poseImage.src = asana.img;
        if (poseName) poseName.textContent = asana.name;
        if (poseDesc) poseDesc.textContent = asana.desc;
        if (poseHowTo) poseHowTo.innerHTML = asana.howTo;
        if (modal) {
            modal.style.display = 'block';
            setTimeout(() => modal.classList.add('visible'), 10);
        }
        resetTimer();
    }

    function hideModal() {
        if (modal) {
            modal.classList.remove('visible');
            setTimeout(() => modal.style.display = 'none', 300);
        }
        resetTimer();
    }

    if (closeModalBtn) closeModalBtn.addEventListener('click', hideModal);
    if (modal) modal.addEventListener('click', (e) => {
        if (e.target === modal) hideModal();
    });

    // Function for message box with OK button
    function showMessageBox(text, callback) {
        if (messageText) messageText.textContent = text;
        if (customMessageBox) customMessageBox.style.display = 'flex';
        if (messageOkBtn) {
            messageOkBtn.onclick = () => {
                if (customMessageBox) customMessageBox.style.display = 'none';
                if (callback) callback();
            };
        }
    }

    function formatTime(seconds) {
        const minutes = Math.floor(seconds / 60);
        const remainingSeconds = seconds % 60;
        return `${minutes}:${remainingSeconds < 10 ? '0' : ''}${remainingSeconds}`;
    }

    function setSpiralProgress(percent) {
        if (spiralProgress) {
            const offset = circumference * (1 - percent);
            spiralProgress.style.strokeDashoffset = offset;
        }
    }

    function startTimer(duration, onComplete) {
        const startTime = Date.now();
        timerInterval = setInterval(() => {
            const elapsedTime = (Date.now() - startTime) / 1000;
            const remainingTime = Math.max(0, duration - elapsedTime);
            const progress = (duration - remainingTime) / duration;
            if (timerLabel) timerLabel.textContent = formatTime(Math.ceil(remainingTime));
            setSpiralProgress(progress);
            if (remainingTime <= 0) {
                clearInterval(timerInterval);
                if (endAudio) endAudio.play();
                if (onComplete) onComplete();
            }
        }, 100);
    }

    function startCountdown(seconds, callback) {
        let count = seconds;
        if (timerLabel) timerLabel.textContent = count;
        if (startAudio) startAudio.play();
        const countdownInterval = setInterval(() => {
            count--;
            if (count > 0) {
                if (timerLabel) timerLabel.textContent = count;
                if (startAudio) { startAudio.currentTime = 0; startAudio.play(); }
            } else {
                clearInterval(countdownInterval);
                if (startAudio) { startAudio.currentTime = 0; startAudio.play(); }
                callback();
            }
        }, 1000);
    }

    if (startPoseBtn) {
        startPoseBtn.addEventListener('click', () => {
            startPoseBtn.disabled = true;
            startCountdown(3, () => {
                startTimer(poseDuration, () => {
                    showMessageBox("Done with the pose. It's break time.", () => {
                        startTimer(restDuration, () => {
                            showMessageBox("Rest break complete.", () => {
                                hideModal();
                            });
                        });
                    });
                });
            });
        });
    }

    // Testimonial Slider Logic
    const testimonialSlides = document.querySelectorAll('.testimonial-slide');
    if (testimonialSlides.length > 0) {
        let testimonialIndex = 0;
        setInterval(() => {
            testimonialSlides[testimonialIndex].classList.remove('active');
            testimonialIndex = (testimonialIndex + 1) % testimonialSlides.length;
            testimonialSlides[testimonialIndex].classList.add('active');
        }, 10000);
    }

    // Note: Header scroll effect and hamburger menu are handled by header.php
});

