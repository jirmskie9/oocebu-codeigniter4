  // Custom text split function (free alternative to SplitText)
  function splitTextIntoChars(element) {
    const text = element.textContent;
    element.innerHTML = '';

    const chars = [];
    for (let char of text) {
        const span = document.createElement('span');
        span.style.display = 'inline-block';
        span.style.position = 'relative';
        span.textContent = char === ' ' ? '\u00A0' : char; // Preserve spaces
        element.appendChild(span);
        chars.push(span);
    }

    return { chars, element };
}

// Apply native lazy-loading hints and async decoding as soon as possible
document.addEventListener('DOMContentLoaded', () => {
    const criticalSelectors = ['.preloader-logo-img', '.logo-wrapper img'];
    const criticalImages = new Set();
    criticalSelectors.forEach(selector => {
        document.querySelectorAll(selector).forEach(img => criticalImages.add(img));
    });

    document.querySelectorAll('img').forEach(img => {
        if (!img.hasAttribute('decoding')) {
            img.setAttribute('decoding', 'async');
        }

        if (criticalImages.has(img)) {
            img.setAttribute('loading', img.getAttribute('loading') || 'eager');
        } else if (!img.hasAttribute('loading')) {
            img.setAttribute('loading', 'lazy');
        }
    });
});

document.addEventListener("DOMContentLoaded", () => {
    const items = document.querySelectorAll(".menu-overlay__main ul li");
    const bgImgs = document.querySelectorAll(".menu-overlay__bg-img img");
    const menuOverlay = document.querySelector(".menu-overlay");
    const pageContent = document.querySelector(".page-content");
    const toggleButton = document.querySelector("#menu-toggle");

    // 	====menu overlay background animation====

    // Show first image by default
    gsap.set(bgImgs[0], { opacity: 1 });

    items.forEach((item, index) => {
        item.addEventListener("mouseenter", () => {
            // Fade out all images
            gsap.to(bgImgs, {
                opacity: 0,
                duration: 0.5,
                ease: "power2.inOut"
            });

            // Fade in corresponding image
            gsap.to(bgImgs[index + 1], {
                opacity: 1,
                scale: 1.18,
                duration: 0.5,
                ease: "power3.inOut"
            });
        });

        item.addEventListener("mouseleave", () => {
            // Reset to default (first image)
            gsap.to(bgImgs, {
                opacity: 0,
                duration: 0.5,
                ease: "power2.inOut",
                scale: 1
            });
            gsap.to(bgImgs[0], {
                opacity: 1,
                duration: 0.5,
                ease: "power3.inOut"
            });
        });
    });

    // 	====menu overlay oepning/closing animation====
    let menuTimeline = gsap.timeline({ paused: true });

    // Check if mobile
    const isMobile = window.innerWidth <= 768;

    // === OPEN ANIMATION ===
    menuTimeline
        // Animate menu overlay clip-path open
        .to(
            menuOverlay,
            {
                clipPath: "polygon(0% 0%, 100% 0%, 100% 120%, 0% 100%)",
                duration: 0.8,
                ease: "power3.inOut",
                onStart: () => {
                    menuOverlay.style.pointerEvents = "none";
                },
                onComplete: () => {
                    menuOverlay.style.clipPath = "none";
                    menuOverlay.style.pointerEvents = "auto";
                }
            },
            0
        )

        // Animate page content (adjusted for mobile)
        .to(
            pageContent,
            {
                yPercent: isMobile ? 10 : 20,
                rotation: isMobile ? 0 : 18,
                scale: isMobile ? 0.95 : 1.3,
                transformOrigin: "left top",
                duration: 0.8,
                ease: "power3.inOut"
            },
            0
        )
        // 	Animate background zoom
        .to(
            ".menu-overlay__bg-img img",
            {
                scale: 1.1,
                duration: 1,
                ease: "power3.inOut"
            },
            0
        )
        // Animate menu links in
        .add(() => {
            const linkTexts = document.querySelectorAll("[data-text-anim]");

            linkTexts.forEach((el) => {
                gsap.set(el, { visibility: "visible" });

                // Use custom split function instead of SplitText
                const split = splitTextIntoChars(el);

                menuTimeline.fromTo(
                    split.chars,
                    { yPercent: -200 },
                    { yPercent: 0, ease: "power2.inOut", duration: 0.5, stagger: 0.01 },
                    0.2
                );
            });
        }, 0)
        // Animate toggle button
        .to(
            ".toggle-line-top",
            {
                transformOrigin: "center",
                y: 4,
                scaleX: 0.8,
                rotation: 45,
                duration: 0.4,
                ease: "back.out(1.5)"
            },
            0.2
        )
        .to(
            ".toggle-line-bottom",
            {
                transformOrigin: "center",
                y: -4,
                scaleX: 0.8,
                rotation: -45,
                duration: 0.4,
                ease: "back.out(1.5)"
            },
            0.2
        );

    // === CLOSE ANIMATION (just reverse the timeline) ===

    if (toggleButton) {
        toggleButton.addEventListener("click", () => {
        if (menuTimeline.progress() === 1) {
            // Menu is open, close it
            menuTimeline.reverse();
            menuTimeline.eventCallback("onReverseComplete", () => {
                menuOverlay.style.pointerEvents = "none";
            });
        } else {
            // Menu is closed, open it
            menuTimeline.play();
        }
        });
    }
});
// Vertical Carousel for Verified Listings
document.addEventListener("DOMContentLoaded", () => {
    const listingCards = document.querySelectorAll(".listing-card");
    const carouselDots = document.querySelectorAll(".carousel-dot");
    const navUp = document.querySelector(".carousel-nav.nav-up");
    const navDown = document.querySelector(".carousel-nav.nav-down");

    if (!listingCards.length) return;

    let currentListingIndex = 0;
    let isCarouselAnimating = false;
    let autoPlayInterval = null;
    let inactivityTimeout = null;
    let isAutoPlaying = false;

    function updateListingCarousel(newIndex, isAutoPlay = false) {
        if (isCarouselAnimating) return;
        isCarouselAnimating = true;

        currentListingIndex = (newIndex + listingCards.length) % listingCards.length;

        listingCards.forEach((card, i) => {
            const offset = (i - currentListingIndex + listingCards.length) % listingCards.length;

            card.classList.remove("center", "up-1", "up-2", "down-1", "down-2", "hidden");

            if (offset === 0) {
                card.classList.add("center");
            } else if (offset === 1) {
                card.classList.add("down-1");
            } else if (offset === 2) {
                card.classList.add("down-2");
            } else if (offset === listingCards.length - 1) {
                card.classList.add("up-1");
            } else if (offset === listingCards.length - 2) {
                card.classList.add("up-2");
            } else {
                card.classList.add("hidden");
            }
        });

        carouselDots.forEach((dot, i) => {
            dot.classList.toggle("active", i === currentListingIndex);
        });

        setTimeout(() => {
            isCarouselAnimating = false;
        }, 800);

        // If it's a manual interaction, reset autoplay
        if (!isAutoPlay) {
            resetAutoPlay();
        }
    }

    // Start autoplay - move to next card every 1.2 seconds (faster than before)
    // Autoplay works on both desktop and mobile
    function startAutoPlay() {
        if (isAutoPlaying) return;
        
        isAutoPlaying = true;
        autoPlayInterval = setInterval(() => {
            updateListingCarousel(currentListingIndex + 1, true);
        }, 1200);
    }

    // Stop autoplay
    function stopAutoPlay() {
        isAutoPlaying = false;
        if (autoPlayInterval) {
            clearInterval(autoPlayInterval);
            autoPlayInterval = null;
        }
    }

    // Reset autoplay - stop current autoplay and schedule new one after 3 seconds
    function resetAutoPlay() {
        stopAutoPlay();

        // Clear existing inactivity timeout
        if (inactivityTimeout) {
            clearTimeout(inactivityTimeout);
        }

        // Start autoplay after 3 seconds of inactivity
        inactivityTimeout = setTimeout(() => {
            startAutoPlay();
        }, 3000);
    }

    // Navigation buttons
    if (navUp) {
        navUp.addEventListener("click", () => {
            updateListingCarousel(currentListingIndex - 1);
        });
    }

    if (navDown) {
        navDown.addEventListener("click", () => {
            updateListingCarousel(currentListingIndex + 1);
        });
    }

    // Dots navigation
    carouselDots.forEach((dot, i) => {
        dot.addEventListener("click", () => {
            updateListingCarousel(i);
        });
    });

    // Card click navigation
    listingCards.forEach((card, i) => {
        card.addEventListener("click", () => {
            updateListingCarousel(i);
        });
    });

    // Keyboard navigation
    document.addEventListener("keydown", (e) => {
        if (e.key === "ArrowUp") {
            e.preventDefault();
            updateListingCarousel(currentListingIndex - 1);
        } else if (e.key === "ArrowDown") {
            e.preventDefault();
            updateListingCarousel(currentListingIndex + 1);
        }
    });

    // Touch/Swipe support
    let touchStartY = 0;
    let touchEndY = 0;
    let touchStartX = 0;
    let isScrolling = false;

    const carouselContainer = document.querySelector(".listings-carousel-container");
    if (carouselContainer) {
        carouselContainer.addEventListener("touchstart", (e) => {
            touchStartY = e.changedTouches[0].screenY;
            touchStartX = e.changedTouches[0].screenX;
            isScrolling = false;
        }, { passive: true });

        carouselContainer.addEventListener("touchmove", (e) => {
            const touchY = e.changedTouches[0].screenY;
            const touchX = e.changedTouches[0].screenX;
            const diffY = Math.abs(touchY - touchStartY);
            const diffX = Math.abs(touchX - touchStartX);
            
            // If horizontal movement is greater, it's likely a scroll, not a swipe
            if (diffX > diffY || diffY > 10) {
                isScrolling = true;
            }
        }, { passive: true });

        carouselContainer.addEventListener("touchend", (e) => {
            if (!isScrolling) {
                touchEndY = e.changedTouches[0].screenY;
                handleSwipe();
            }
            // Reset scrolling flag after touch ends
            setTimeout(() => {
                isScrolling = false;
            }, 100);
        }, { passive: true });

        function handleSwipe() {
            const swipeThreshold = 80;
            const diff = touchStartY - touchEndY;

            // Only trigger if it's a significant vertical swipe and not a scroll
            if (Math.abs(diff) > swipeThreshold && !isScrolling) {
                if (diff > 0) {
                    updateListingCarousel(currentListingIndex + 1);
                } else {
                    updateListingCarousel(currentListingIndex - 1);
                }
            }
        }

        // Pause autoplay when hovering over carousel
        carouselContainer.addEventListener("mouseenter", () => {
            stopAutoPlay();
            if (inactivityTimeout) {
                clearTimeout(inactivityTimeout);
            }
        });

        // Resume autoplay schedule when leaving carousel
        carouselContainer.addEventListener("mouseleave", () => {
            resetAutoPlay();
        });
    }

    // Initialize carousel and start autoplay immediately
    updateListingCarousel(0);
    startAutoPlay(); // Start autoplay immediately
});

// Cookie Consent Functionality
function acceptCookies() {
    const cookieBanner = document.getElementById('cookieBanner');
    cookieBanner.classList.add('hidden');

    // Store acceptance in localStorage
    localStorage.setItem('cookiesAccepted', 'true');
}

function declineCookies() {
    const cookieBanner = document.getElementById('cookieBanner');
    cookieBanner.classList.add('hidden');

    // Store decline in localStorage
    localStorage.setItem('cookiesAccepted', 'false');
}

// Check if cookies were already accepted
document.addEventListener('DOMContentLoaded', () => {
    const cookiesAccepted = localStorage.getItem('cookiesAccepted');
    if (cookiesAccepted === 'true' || cookiesAccepted === 'false') {
        const cookieBanner = document.getElementById('cookieBanner');
        cookieBanner.classList.add('hidden');
    }
});

// Scroll-triggered animations for OOCEBU Radio section
const observerOptions = {
    threshold: 0.2, // Trigger when 20% of the section is visible
    rootMargin: '0px 0px -100px 0px' // Start animation a bit before reaching the viewport
};

const animateOnScroll = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            // Animate text
            const radioText = entry.target.querySelector('.radio-main-text');
            if (radioText) {
                radioText.classList.add('animate');
            }

            // Animate button
            const radioButton = entry.target.querySelector('.radio-button-wrapper');
            if (radioButton) {
                radioButton.classList.add('animate');
            }

            // Animate music player with a slight delay
            const musicPlayer = entry.target.querySelector('.music-player-container');
            if (musicPlayer) {
                setTimeout(() => {
                    musicPlayer.classList.add('animate');
                }, 200);
            }

            // Optional: Unobserve after animation to only animate once
            animateOnScroll.unobserve(entry.target);
        }
    });
}, observerOptions);

// Observe the radio section
const radioSection = document.querySelector('.oocebu-radio');
if (radioSection) {
    animateOnScroll.observe(radioSection);
}

// Scroll-triggered animations for Features section
const animateFeaturesOnScroll = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            // Animate text from right
            const featuresText = entry.target.querySelector('.features-main-text');
            if (featuresText) {
                featuresText.classList.add('animate');
            }

            // Animate button
            const featuresButton = entry.target.querySelector('.features-button-wrapper');
            if (featuresButton) {
                featuresButton.classList.add('animate');
            }

            // Animate grid from left
            const featuresGrid = entry.target.querySelector('.features-grid');
            if (featuresGrid) {
                featuresGrid.classList.add('animate');
            }

            animateFeaturesOnScroll.unobserve(entry.target);
        }
    });
}, observerOptions);

// Observe the features section
const featuresSection = document.querySelector('.oocebu-features');
if (featuresSection) {
    animateFeaturesOnScroll.observe(featuresSection);
}

// Features marquee (from test.html) - Mobile optimized
document.addEventListener('DOMContentLoaded', () => {
    const marquee = document.querySelector('.oocebu-features .marquee-inner');
    if (!marquee) return;

    // Adjust speed based on screen size
    const isMobile = window.innerWidth <= 768;
    const speed = isMobile ? 0.5 : 1;
    let scrollAmount = 0;
    let isHovered = false;
    let isTouched = false;

    const marqueeContent = marquee.innerHTML;
    marquee.innerHTML += marqueeContent;

    const startScrolling = () => {
        if (!isHovered && !isTouched) {
            scrollAmount -= speed;
            if (Math.abs(scrollAmount) >= marquee.scrollWidth / 2) {
                scrollAmount = 0;
            }
            marquee.style.transform = `translateX(${scrollAmount}px)`;
        }
        requestAnimationFrame(startScrolling);
    };

    // Mouse events
    marquee.addEventListener('mouseover', () => { isHovered = true; });
    marquee.addEventListener('mouseout', () => { isHovered = false; });

    // Touch events for mobile
    let touchStartX = 0;
    let touchEndX = 0;

    marquee.addEventListener('touchstart', (e) => {
        isTouched = true;
        touchStartX = e.touches[0].clientX;
    });

    marquee.addEventListener('touchend', (e) => {
        touchEndX = e.changedTouches[0].clientX;
        // Resume scrolling after a short delay
        setTimeout(() => {
            isTouched = false;
        }, 1000);
    });

    startScrolling();
});

// Sync Music Player with Radio Player
setTimeout(() => {
    const playButton = document.querySelector('.control-play');
    const musicPlayerContainer = document.querySelector('.music-player-container');
    const radioPlayPauseBtn = document.getElementById('playPauseBtn');

    console.log('Music Player Sync initialized:', {
        playButton: !!playButton,
        musicPlayerContainer: !!musicPlayerContainer,
        radioPlayPauseBtn: !!radioPlayPauseBtn
    });

    let isSyncing = false; // Prevent double-triggering

    // Sync music player controls with radio player
    if (playButton && musicPlayerContainer && radioPlayPauseBtn) {
        playButton.addEventListener('click', (e) => {
            if (isSyncing) return;

            console.log('Music player play button clicked - triggering radio player');
            isSyncing = true;

            // Trigger the radio player's play/pause by dispatching a click event
            const clickEvent = new MouseEvent('click', {
                view: window,
                bubbles: true,
                cancelable: true
            });
            radioPlayPauseBtn.dispatchEvent(clickEvent);

            setTimeout(() => {
                isSyncing = false;
            }, 100);
        });

        console.log('Music player sync event listener added successfully');
    } else {
        // Silently fail - these elements don't exist on all pages
        // console.debug('Music player sync failed - missing elements');
    }

    // Sync other music player controls
    const controlBack = document.querySelector('.control-back');
    const controlForwards = document.querySelector('.control-forwards');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');

    if (controlBack && prevBtn) {
        controlBack.addEventListener('click', () => {
            console.log('Music player back button clicked');
            const clickEvent = new MouseEvent('click', {
                view: window,
                bubbles: true,
                cancelable: true
            });
            prevBtn.dispatchEvent(clickEvent);
        });
    }

    if (controlForwards && nextBtn) {
        controlForwards.addEventListener('click', () => {
            console.log('Music player forward button clicked');
            const clickEvent = new MouseEvent('click', {
                view: window,
                bubbles: true,
                cancelable: true
            });
            nextBtn.dispatchEvent(clickEvent);
        });
    }
}, 500);
new Vue({
    el: "#radioApp",
    data() {
        return {
            audio: null,
            circleLeft: null,
            barWidth: null,
            duration: null,
            currentTime: null,
            isTimerPlaying: false,
            tracks: [
                {
                    name: "Sun Sathiya",
                    artist: "Priya Saraiya, Divya Kumar",
                    cover: "https://iili.io/HDjIDep.png",
                    source: "https://audio.jukehost.co.uk/m9rKFdjU7Zy3j29TTv96fwSiFCLd4DJt",
                    url: "https://www.youtube.com/watch?v=TGpG56pg3UU",
                    favorited: false
                },
                {
                    name: "Kill This Love 💔",
                    artist: "BlackPink",
                    cover: "https://iili.io/H1hGdV2.jpg",
                    source: "https://audio.jukehost.co.uk/XMq8hSwgPKbHkY4srMhPWEFqHSigxcNQ",
                    url: "https://www.youtube.com/watch?v=2S24-y0Ij3Y&ab_channel=BLACKPINK",
                    favorited: false
                },
                {
                    name: "DDU DU DDU DU 🔫",
                    artist: "BlackPink",
                    cover: "https://iili.io/H1hGJol.jpg",
                    source: "https://audio.jukehost.co.uk/FamrE48qfWUNWmskzgBfiFW5mbaSUCG7",
                    url: "https://www.youtube.com/watch?v=IHNzOHi8sJs&ab_channel=BLACKPINK",
                    favorited: true
                },
                {
                    name: "Lovesick Girls",
                    artist: "BlackPink",
                    cover: "https://iili.io/H1hEyNf.jpg",
                    source: "https://audio.jukehost.co.uk/kmMdEcT0mVFDBlkcf1ZoydqaM19deMJ1",
                    url: "https://www.youtube.com/watch?v=dyRsYk0LyA8&ab_channel=BLACKPINK",
                    favorited: false
                },
                {
                    name: "Playing With Fire 🔥",
                    artist: "BlackPink",
                    cover: "https://iili.io/H1hGFK7.jpg",
                    source: "https://audio.jukehost.co.uk/9t8OuMg1bqsR0JtyADcqKaXbTaLvGOkl",
                    url: "https://www.youtube.com/watch?v=9pdj4iJD08s&ab_channel=BLACKPINK",
                    favorited: false
                },
                {
                    name: "As If It's Your Last",
                    artist: "BlackPink",
                    cover: "https://iili.io/H1hGKl9.jpg",
                    source: "https://audio.jukehost.co.uk/cXSnf1QxAl4N7keT52hTID5wZC8Nmfu1",
                    url: "https://www.youtube.com/watch?v=Amq-qlqbjYA&ab_channel=BLACKPINK",
                    favorited: true
                }
            ],
            currentTrack: null,
            currentTrackIndex: 0,
            transitionName: null
        };
    },
    methods: {
        play() {
            if (this.audio.paused) {
                this.audio.play();
                this.isTimerPlaying = true;
            } else {
                this.audio.pause();
                this.isTimerPlaying = false;
            }
        },
        generateTime() {
            let width = (100 / this.audio.duration) * this.audio.currentTime;
            this.barWidth = width + "%";
            this.circleLeft = width + "%";
            let durmin = Math.floor(this.audio.duration / 60);
            let dursec = Math.floor(this.audio.duration - durmin * 60);
            let curmin = Math.floor(this.audio.currentTime / 60);
            let cursec = Math.floor(this.audio.currentTime - curmin * 60);
            if (durmin < 10) {
                durmin = "0" + durmin;
            }
            if (dursec < 10) {
                dursec = "0" + dursec;
            }
            if (curmin < 10) {
                curmin = "0" + curmin;
            }
            if (cursec < 10) {
                cursec = "0" + cursec;
            }
            this.duration = durmin + ":" + dursec;
            this.currentTime = curmin + ":" + cursec;
        },
        updateBar(x) {
            let progress = this.$refs.progress;
            let maxduration = this.audio.duration;
            let position = x - progress.offsetLeft;
            let percentage = (100 * position) / progress.offsetWidth;
            if (percentage > 100) {
                percentage = 100;
            }
            if (percentage < 0) {
                percentage = 0;
            }
            this.barWidth = percentage + "%";
            this.circleLeft = percentage + "%";
            this.audio.currentTime = (maxduration * percentage) / 100;
            this.audio.play();
        },
        clickProgress(e) {
            this.isTimerPlaying = true;
            this.audio.pause();
            this.updateBar(e.pageX);
        },
        prevTrack() {
            this.transitionName = "scale-in";
            this.isShowCover = false;
            if (this.currentTrackIndex > 0) {
                this.currentTrackIndex--;
            } else {
                this.currentTrackIndex = this.tracks.length - 1;
            }
            this.currentTrack = this.tracks[this.currentTrackIndex];
            this.resetPlayer();
        },
        nextTrack() {
            this.transitionName = "scale-out";
            this.isShowCover = false;
            if (this.currentTrackIndex < this.tracks.length - 1) {
                this.currentTrackIndex++;
            } else {
                this.currentTrackIndex = 0;
            }
            this.currentTrack = this.tracks[this.currentTrackIndex];
            this.resetPlayer();
        },
        resetPlayer() {
            this.barWidth = 0;
            this.circleLeft = 0;
            this.audio.currentTime = 0;
            this.audio.src = this.currentTrack.source;
            setTimeout(() => {
                if (this.isTimerPlaying) {
                    this.audio.play();
                } else {
                    this.audio.pause();
                }
            }, 300);
        },
        favorite() {
            this.tracks[this.currentTrackIndex].favorited = !this.tracks[
                this.currentTrackIndex
            ].favorited;
        }
    },
    created() {
        let vm = this;
        this.currentTrack = this.tracks[0];
        this.audio = new Audio();
        this.audio.src = this.currentTrack.source;
        this.audio.ontimeupdate = function () {
            vm.generateTime();
        };
        this.audio.onloadedmetadata = function () {
            vm.generateTime();
        };
        this.audio.onended = function () {
            vm.nextTrack();
            this.isTimerPlaying = true;
        };
    }
});
document.addEventListener('DOMContentLoaded', function () {
    const progress = document.getElementById("progress");
    const song = document.getElementById("song");
    const controlIcon = document.getElementById("controlIcon");
    const playPauseButton = document.querySelector(".play-pause-btn");
    const nextButton = document.querySelector(".controls button.forward");
    const prevButton = document.querySelector(".controls button.backward");
    const songName = document.querySelector(".music-player h1");
    const artistName = document.querySelector(".music-player p");

    const songs = [
        {
            title: "Symphony",
            name: "Clean Bandit ft. Zara Larsson",
            source: "https://github.com/ecemgo/mini-samples-great-tricks/raw/main/song-list/Clean-Bandit-Symphony.mp3",
        },
        {
            title: "Pawn It All",
            name: "Alicia Keys",
            source: "https://github.com/ecemgo/mini-samples-great-tricks/raw/main/song-list/Pawn-It-All.mp3",
        },
        {
            title: "Seni Dert Etmeler",
            name: "Madrigal",
            source: "https://github.com/ecemgo/mini-samples-great-tricks/raw/main/song-list/Madrigal-Seni-Dert-Etmeler.mp3",
        },
        {
            title: "Instant Crush",
            name: "Daft Punk ft. Julian Casablancas",
            source: "https://github.com/ecemgo/mini-samples-great-tricks/raw/main/song-list/Daft-Punk-Instant-Crush.mp3",
        },
        {
            title: "As It Was",
            name: "Harry Styles",
            source: "https://github.com/ecemgo/mini-samples-great-tricks/raw/main/song-list/Harry-Styles-As-It-Was.mp3",
        },
        {
            title: "Physical",
            name: "Dua Lipa",
            source: "https://github.com/ecemgo/mini-samples-great-tricks/raw/main/song-list/Dua-Lipa-Physical.mp3",
        },
        {
            title: "Delicate",
            name: "Taylor Swift",
            source: "https://github.com/ecemgo/mini-samples-great-tricks/raw/main/song-list/Taylor-Swift-Delicate.mp3",
        },
    ];

    let currentSongIndex = 3;

    function updateSongInfo() {
        songName.textContent = songs[currentSongIndex].title;
        artistName.textContent = songs[currentSongIndex].name;
        song.src = songs[currentSongIndex].source;
    }

    song.addEventListener("timeupdate", () => {
        if (!song.paused) {
            progress.value = song.currentTime;
        }
    });

    song.addEventListener("loadedmetadata", () => {
        progress.max = song.duration;
        progress.value = song.currentTime;
    });

    song.addEventListener("ended", () => {
        currentSongIndex = (swiper.activeIndex + 1) % songs.length;
        updateSongInfo();
        swiper.slideTo(currentSongIndex);
        playSong();
    });

    function pauseSong() {
        song.pause();
        controlIcon.classList.remove("fa-pause");
        controlIcon.classList.add("fa-play");
    }

    function playSong() {
        song.play();
        controlIcon.classList.add("fa-pause");
        controlIcon.classList.remove("fa-play");
    }

    function playPause() {
        if (song.paused) {
            playSong();
        } else {
            pauseSong();
        }
    }

    playPauseButton.addEventListener("click", playPause);

    progress.addEventListener("input", () => {
        song.currentTime = progress.value;
    });

    progress.addEventListener("change", () => {
        playSong();
    });

    nextButton.addEventListener("click", () => {
        currentSongIndex = (currentSongIndex + 1) % songs.length;
        updateSongInfo();
        playPause();
    });

    prevButton.addEventListener("click", () => {
        currentSongIndex = (currentSongIndex - 1 + songs.length) % songs.length;
        updateSongInfo();
        playPause();
    });

    updateSongInfo();

    var swiper = new Swiper(".swiper", {
        effect: "coverflow",
        centeredSlides: true,
        initialSlide: 3,
        slidesPerView: "auto",
        grabCursor: true,
        spaceBetween: 40,
        coverflowEffect: {
            rotate: 25,
            stretch: 0,
            depth: 50,
            modifier: 1,
            slideShadows: false,
        },
        navigation: {
            nextEl: ".forward",
            prevEl: ".backward",
        },
    });

    swiper.on("slideChange", () => {
        currentSongIndex = swiper.activeIndex;
        updateSongInfo();
        playPause();
    });
});

// Featured LGU carousel interactions
// LGU Festival calendar + upcoming list
document.addEventListener('DOMContentLoaded', () => {
    const calendar = document.querySelector('[data-lgu-calendar]');
    const upcomingList = document.querySelector('[data-upcoming-events]');
    if (!calendar || !upcomingList) return;

    const events = [
        { date: '2024-11-15', title: 'Kabkaban Festival', location: 'Carcar City' },
        { date: '2024-12-03', title: 'Pasko sa Sugbo', location: 'Cebu City' },
        { date: '2025-01-15', title: 'Sinulog Grand Parade', location: 'Cebu Province' }
    ];

    const today = new Date();
    const normalizedToday = new Date(today.getFullYear(), today.getMonth(), today.getDate());

    const monthLabel = calendar.querySelector('[data-calendar-month]');
    const yearLabel = calendar.querySelector('[data-calendar-year]');
    const todayLabel = calendar.querySelector('[data-calendar-today]');
    const grid = calendar.querySelector('[data-calendar-grid]');

    const formatISO = (dateObj) =>
        `${dateObj.getFullYear()}-${String(dateObj.getMonth() + 1).padStart(2, '0')}-${String(dateObj.getDate()).padStart(2, '0')}`;

    const eventMap = events.reduce((map, evt) => {
        map[evt.date] = evt;
        return map;
    }, {});

    monthLabel.textContent = normalizedToday.toLocaleString('default', { month: 'long' });
    yearLabel.textContent = normalizedToday.getFullYear();
    todayLabel.textContent = normalizedToday.toLocaleDateString('en-US', {
        weekday: 'short',
        month: 'short',
        day: 'numeric'
    });

    const buildCalendar = (month, year) => {
        grid.innerHTML = '';
        const firstDayIndex = new Date(year, month, 1).getDay();
        const totalDays = new Date(year, month + 1, 0).getDate();

        for (let i = 0; i < firstDayIndex; i++) {
            const emptySpot = document.createElement('div');
            emptySpot.className = 'lgu-calendar-day is-empty';
            grid.appendChild(emptySpot);
        }

        for (let day = 1; day <= totalDays; day++) {
            const dateObj = new Date(year, month, day);
            const dateKey = formatISO(dateObj);
            const dayBtn = document.createElement('button');
            dayBtn.className = 'lgu-calendar-day';
            dayBtn.type = 'button';
            dayBtn.innerHTML = `<span>${day}</span>`;

            if (dateKey === formatISO(normalizedToday)) {
                dayBtn.classList.add('is-today');
                dayBtn.setAttribute('aria-current', 'date');
            }

            if (eventMap[dateKey]) {
                dayBtn.classList.add('has-event');
                dayBtn.title = `${eventMap[dateKey].title} — ${eventMap[dateKey].location}`;
            }

            grid.appendChild(dayBtn);
        }
    };

    buildCalendar(normalizedToday.getMonth(), normalizedToday.getFullYear());

    const formatListDate = (iso) => {
        const dateObj = new Date(iso);
        return dateObj.toLocaleDateString('en-US', {
            month: 'short',
            day: 'numeric'
        });
    };

    upcomingList.innerHTML = '';
    events
        .sort((a, b) => new Date(a.date) - new Date(b.date))
        .forEach((event) => {
            const li = document.createElement('li');
            li.innerHTML = `
                <span class="lgu-date">${formatListDate(event.date)}</span>
                <div>
                    <strong>${event.title}</strong>
                    <p>${event.location}</p>
                </div>
            `;
            upcomingList.appendChild(li);
        });
});

// Features Carousel for Mobile
document.addEventListener('DOMContentLoaded', () => {
    const carouselWrapper = document.querySelector('.features-carousel-wrapper');
    const carouselTrack = document.querySelector('.features-carousel-track');
    const prevBtn = document.querySelector('.feature-carousel-btn--prev');
    const nextBtn = document.querySelector('.feature-carousel-btn--next');
    const featureCards = document.querySelectorAll('.features-carousel-track .feature-card');

    if (!carouselWrapper || !carouselTrack || !prevBtn || !nextBtn || featureCards.length === 0) {
        return;
    }

    // Only enable carousel on mobile
    const isMobile = () => window.innerWidth <= 768;

    let currentIndex = 0;
    const totalCards = featureCards.length;

    // Function to update carousel position
    const updateCarousel = () => {
        if (!isMobile()) {
            // Reset transform on desktop
            carouselTrack.style.transform = 'translateX(0)';
            currentIndex = 0;
            return;
        }

        // Get the wrapper width and gap
        const wrapperWidth = carouselWrapper.getBoundingClientRect().width;
        if (wrapperWidth === 0) return;
        
        // Get computed gap (1rem = 16px typically)
        const gap = 16; // 1rem gap
        
        // Calculate translateX: each card is wrapper width, plus gap between cards
        const translateX = -(currentIndex * (wrapperWidth + gap));
        carouselTrack.style.transform = `translateX(${translateX}px)`;
        
        // Update button states
        prevBtn.disabled = currentIndex === 0;
        nextBtn.disabled = currentIndex === totalCards - 1;
    };

    // Previous button handler
    prevBtn.addEventListener('click', () => {
        if (currentIndex > 0) {
            currentIndex--;
            updateCarousel();
        }
    });

    // Next button handler
    nextBtn.addEventListener('click', () => {
        if (currentIndex < totalCards - 1) {
            currentIndex++;
            updateCarousel();
        }
    });

    // Initialize on load - wait for images to load
    const initCarousel = () => {
        // Small delay to ensure layout is calculated
        setTimeout(() => {
            updateCarousel();
        }, 100);
    };

    // Wait for all images to load
    const images = carouselTrack.querySelectorAll('img');
    let loadedImages = 0;
    const totalImages = images.length;

    if (totalImages === 0) {
        initCarousel();
    } else {
        images.forEach(img => {
            if (img.complete) {
                loadedImages++;
                if (loadedImages === totalImages) {
                    initCarousel();
                }
            } else {
                img.addEventListener('load', () => {
                    loadedImages++;
                    if (loadedImages === totalImages) {
                        initCarousel();
                    }
                });
            }
        });
    }

    // Update on window resize (in case of orientation change)
    let resizeTimeout;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(() => {
            if (isMobile()) {
                // Reset to first card on resize to avoid issues
                currentIndex = 0;
            }
            updateCarousel();
        }, 250);
    });

    // Touch/swipe support for mobile
    let touchStartX = 0;
    let touchEndX = 0;

    carouselTrack.addEventListener('touchstart', (e) => {
        touchStartX = e.changedTouches[0].screenX;
    }, { passive: true });

    carouselTrack.addEventListener('touchend', (e) => {
        touchEndX = e.changedTouches[0].screenX;
        handleSwipe();
    }, { passive: true });

    const handleSwipe = () => {
        const swipeThreshold = 50;
        const diff = touchStartX - touchEndX;

        if (Math.abs(diff) > swipeThreshold) {
            if (diff > 0 && currentIndex < totalCards - 1) {
                // Swipe left - next
                currentIndex++;
                updateCarousel();
            } else if (diff < 0 && currentIndex > 0) {
                // Swipe right - previous
                currentIndex--;
                updateCarousel();
            }
        }
    };
});

// Hide mobile header and search bar when scrolling on mobile, show again when scrolling stops
document.addEventListener('DOMContentLoaded', () => {
    const mobileHeader = document.querySelector('.hero__header--mobile');
    const mobileSearchBar = document.querySelector('.hero-search-bar--mobile');
    const navbar = document.querySelector('.navbar');
    
    if (!mobileHeader || !mobileSearchBar || !navbar) return;
    
    let lastScrollTop = 0;
    let scrollThreshold = 50; // Hide after scrolling 50px
    let scrollTimeout;
    let isScrolling = false;
    
    function handleScroll() {
        // Only apply on mobile view (max-width: 768px)
        if (window.innerWidth > 768) {
            navbar.classList.remove('scrolled');
            return;
        }
        
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        // Clear existing timeout
        clearTimeout(scrollTimeout);
        
        // If scrolled past threshold, hide elements
        if (scrollTop > scrollThreshold) {
            navbar.classList.add('scrolled');
            isScrolling = true;
            
            // Show again when scrolling stops (after 300ms of no scrolling)
            scrollTimeout = setTimeout(() => {
                navbar.classList.remove('scrolled');
                isScrolling = false;
            }, 300);
        } else {
            // Always show when near the top
            navbar.classList.remove('scrolled');
            isScrolling = false;
        }
        
        lastScrollTop = scrollTop;
    }
    
    // Throttle scroll events for better performance
    let ticking = false;
    window.addEventListener('scroll', () => {
        if (!ticking) {
            window.requestAnimationFrame(() => {
                handleScroll();
                ticking = false;
            });
            ticking = true;
        }
    }, { passive: true });
    
    // Handle resize to check if we're still on mobile
    window.addEventListener('resize', () => {
        if (window.innerWidth > 768) {
            navbar.classList.remove('scrolled');
            clearTimeout(scrollTimeout);
        }
    });
});

// Mobile Bottom Navigation
document.addEventListener('DOMContentLoaded', () => {
    const bottomNav = document.getElementById('bottomNav');
    if (!bottomNav) return;
    
    const navItems = bottomNav.querySelectorAll('.bottom-nav__item');
    const radioPlayerBtn = bottomNav.querySelector('.bottom-nav__radio-btn');
    const allNavItems = [...navItems, radioPlayerBtn].filter(Boolean);
    
    // Get radio player element
    const radioPlayer = document.getElementById('radioPlayer');
    
    // Handle navigation item clicks (including radio player button)
    allNavItems.forEach(item => {
        if (!item) return;
        
        item.addEventListener('click', (e) => {
            // Special handling for radio player button
            if (item === radioPlayerBtn && window.innerWidth <= 768) {
                e.preventDefault();
                
                // Toggle radio player visibility
                if (radioPlayer) {
                    if (radioPlayer.classList.contains('mobile-visible') && !radioPlayer.classList.contains('minimized')) {
                        // If visible and expanded, minimize it
                        radioPlayer.classList.add('minimized');
                        radioPlayer.classList.remove('mobile-visible');
                    } else if (radioPlayer.classList.contains('minimized')) {
                        // If minimized, expand it
                        radioPlayer.classList.remove('minimized');
                        radioPlayer.classList.add('mobile-visible');
                    } else {
                        // If hidden, show and expand it
                        radioPlayer.classList.add('mobile-visible');
                        radioPlayer.classList.remove('minimized');
                    }
                    
                    // Update button active state
                    item.classList.toggle('active');
                }
                return;
            }
            
            // For other nav items, hide radio player if it's visible
            if (radioPlayer && window.innerWidth <= 768) {
                radioPlayer.classList.remove('mobile-visible');
                if (!radioPlayer.classList.contains('minimized')) {
                    radioPlayer.classList.add('minimized');
                }
            }
            
            // Remove active class from all items
            allNavItems.forEach(nav => {
                if (nav) nav.classList.remove('active');
            });
            
            // Add active class to clicked item
            item.classList.add('active');
            
            // Handle smooth scroll for anchor links
            const href = item.getAttribute('href');
            if (href && href.startsWith('#')) {
                e.preventDefault();
                const targetId = href.substring(1);
                const targetElement = document.getElementById(targetId) || document.querySelector(`[data-section="${targetId}"]`);
                
                if (targetElement) {
                    const offsetTop = targetElement.offsetTop - 80; // Account for bottom nav height
                    window.scrollTo({
                        top: offsetTop,
                        behavior: 'smooth'
                    });
                }
            }
        });
    });
    
    // Set active nav item based on scroll position
    const sections = ['hero-section', 'magazines', 'lgu', 'radio-section'];
    const navMap = {
        'hero-section': 'hero',
        'magazines': 'magazines',
        'lgu': 'towns',
        'radio-section': 'radio'
    };
    
    function updateActiveNav() {
        if (window.innerWidth > 768) return;
        
        const scrollPos = window.scrollY + 200;
        let activeSection = null;
        
        sections.forEach(sectionId => {
            const section = document.getElementById(sectionId);
            if (section) {
                const sectionTop = section.offsetTop;
                const sectionBottom = sectionTop + section.offsetHeight;
                
                if (scrollPos >= sectionTop && scrollPos < sectionBottom) {
                    activeSection = sectionId;
                }
            }
        });
        
        // Update active states
        if (activeSection) {
            const navKey = navMap[activeSection];
            
            allNavItems.forEach(item => {
                if (!item) return;
                
                // For radio-section, activate both radio buttons
                if (activeSection === 'radio-section') {
                    if (item.dataset.nav === 'radio' || item.dataset.nav === 'radio-player') {
                        item.classList.add('active');
                    } else {
                        item.classList.remove('active');
                    }
                } else {
                    if (item.dataset.nav === navKey) {
                        item.classList.add('active');
                    } else {
                        item.classList.remove('active');
                    }
                }
            });
        }
    }
    
    // Update active nav on scroll
    let scrollTimeout;
    window.addEventListener('scroll', () => {
        clearTimeout(scrollTimeout);
        scrollTimeout = setTimeout(updateActiveNav, 100);
    });
    
    // Set initial active item
    updateActiveNav();
    
    // Hide radio player by default on mobile
    if (radioPlayer && window.innerWidth <= 768) {
        radioPlayer.classList.remove('mobile-visible');
        if (!radioPlayer.classList.contains('minimized')) {
            radioPlayer.classList.add('minimized');
        }
    }
    
    // Handle window resize to show/hide radio player appropriately
    window.addEventListener('resize', () => {
        const radioPlayerNavBtn = bottomNav?.querySelector('.bottom-nav__radio-btn');
        if (window.innerWidth > 768) {
            // Desktop: ensure radio player is visible
            if (radioPlayer) {
                radioPlayer.classList.add('mobile-visible');
            }
        } else {
            // Mobile: hide radio player if not explicitly shown
            if (radioPlayer && !radioPlayerNavBtn?.classList.contains('active')) {
                radioPlayer.classList.remove('mobile-visible');
            }
        }
        updateActiveNav();
    });
    
    // Handle radio player in bottom nav - expand/collapse functionality (mobile only)
    const radioPlayerMobile = document.getElementById('radioPlayerMobile') || document.getElementById('radioPlayer');
    if (radioPlayerMobile) {
        const radioWrapper = radioPlayerMobile.closest('.bottom-nav__radio-wrapper');
        const mobileOverlay = document.getElementById('mobileRadioOverlay');
        const minimizeBtnMobile = document.getElementById('minimizeBtnMobile');
        let isExpanded = false;
        
        // Check if mobile view
        function isMobileView() {
            return window.innerWidth <= 768;
        }
        
        // Expand radio player
        function expandRadioPlayer() {
            if (!isMobileView() || isExpanded) return;
            
            radioPlayerMobile.classList.add('expanded');
            if (mobileOverlay) {
                mobileOverlay.classList.add('active');
            }
            isExpanded = true;
            document.body.style.overflow = 'hidden';
        }
        
        // Collapse radio player
        function collapseRadioPlayer() {
            if (!isExpanded) return;
            
            radioPlayerMobile.classList.remove('expanded');
            if (mobileOverlay) {
                mobileOverlay.classList.remove('active');
            }
            isExpanded = false;
            document.body.style.overflow = '';
        }
        
        // Click on radio wrapper to expand (mobile only)
        radioWrapper?.addEventListener('click', (e) => {
            if (!isMobileView()) return;
            
            // Don't expand if clicking on minimize button
            if (e.target.closest('.minimize-btn')) {
                return;
            }
            
            e.preventDefault();
            e.stopPropagation();
            
            if (!isExpanded) {
                expandRadioPlayer();
            }
        });
        
        // Click minimize button to collapse
        if (minimizeBtnMobile) {
            minimizeBtnMobile.addEventListener('click', (e) => {
                if (!isMobileView()) return;
                
                e.preventDefault();
                e.stopPropagation();
                collapseRadioPlayer();
            });
        }
        
        // Click overlay to collapse
        if (mobileOverlay) {
            mobileOverlay.addEventListener('click', (e) => {
                if (e.target === mobileOverlay && isMobileView()) {
                    collapseRadioPlayer();
                }
            });
        }
        
        // Prevent scrolling when expanded
        radioPlayerMobile.addEventListener('touchmove', (e) => {
            if (isExpanded && isMobileView()) {
                e.stopPropagation();
            }
        }, { passive: false });
        
        // Collapse on window resize if switching to desktop
        window.addEventListener('resize', () => {
            if (!isMobileView() && isExpanded) {
                collapseRadioPlayer();
            }
        });
    }
});