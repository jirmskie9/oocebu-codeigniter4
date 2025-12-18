<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OOCEBU - Your Local Business Directory for Cebu</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/lgu.css">
    <link rel="shortcut icon" href="<?= base_url('public/assets/logo/favicon.webp') ?>" type="image/x-icon">
</head>

<body class="font-sans antialiased">
    <!-- Preloader -->
    <div id="preloader" class="preloader">
        <div class="preloader-content">
            <div class="preloader-logo">
                <img src="<?= base_url('public/assets/logo/cebuwhite.webp') ?>" alt="OOCEBU Logo" class="preloader-logo-img">
            </div>

        </div>
    </div>

    <div class="container">
        <div class="menu-overlay">
            <div class="menu-overlay__bg-container" aria-hidden="true">
                <div class="menu-overlay__bg-img">
                    <img src="https://res.cloudinary.com/dbsuruevi/image/upload/v1757434241/opxgbbzugvuyyhbzk4ws.png"
                        data-bg-for="default" alt="">
                </div>
                <div class="menu-overlay__bg-img">
                    <img src="<?= base_url('public/assets/img/sinulog.jpg') ?>" data-bg-for="home" alt="">
                </div>
                <div class="menu-overlay__bg-img">
                    <img src="https://res.cloudinary.com/dbsuruevi/image/upload/v1757434301/cc3hjrumxxq3061khxdu.png"
                        data-bg-for="about" alt="">
                </div>
                <div class="menu-overlay__bg-img">
                    <img src="https://res.cloudinary.com/dbsuruevi/image/upload/v1757434322/fgkuhyyp1f5fhx6fi8ui.png"
                        data-bg-for="explore" alt="">
                </div>
                <div class="menu-overlay__bg-img">
                    <img src="https://res.cloudinary.com/dbsuruevi/image/upload/v1757434241/n2jnauiij31xa7vqwrnx.png"
                        data-bg-for="services" alt="">
                </div>
                <div class="menu-overlay__bg-img">
                    <img src="https://res.cloudinary.com/dbsuruevi/image/upload/v1757434319/rn9dvqmdyayydlomcnp8.png"
                        data-bg-for="contact" alt="">
                </div>
            </div>

            <div class="menu-overlay__content">
                <div class="menu-overlay__links">
                    <div class="menu-overlay__main">
                        <ul>
                            <li>
                                <a href="/" data-text-anim>HOME</a>
                            </li>
                            <li>
                                <a href="/" data-text-anim>RADIO</a>
                            </li>
                            <li>
                                <a href="/" data-text-anim>MAGAZINES</a>
                            </li>
                            <li>
                                <a href="/" data-text-anim>LGU</a>
                            </li>
                        </ul>
                    </div>
                    <div class="menu-overlay__socials">
                        <ul>
                            <a href="/">Instagram</a>
                            <a href="/">TikTok</a>
                            <a href="/">Facebook</a>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <header class="navbar">
            <nav class="wrapper">
                <div class="menu-bar">
                    <div class="logo-wrapper">
                        <img src="<?= base_url('public/assets/logo/cebublack.webp') ?>" alt="" style="height: 35px; width: auto;">
                    </div>
                   
                </div>
            </nav>

        </header>

        <div class="page-content">
            <section class="hero-modern">
                <div class="wrapper hero-grid">
                    <div class="hero-copy">
                       
                        <h1 class="display">Carcar City</h1>
                        <p class="lead">Known for its heritage mansions, thriving artisan community, and the beloved
                            Carcar chicharon that put this Southern Cebu city on every foodie’s map.</p>
                        <ul class="hero-tags">
                            <li>Heritage</li>
                            <li>Food</li>
                            <li>Culture</li>
                        </ul>
                    </div>
                    <figure class="hero-media">
                        <img src="<?= base_url('public/assets/img/carcarbg.jpg') ?>" alt="Heritage homes in Carcar City">
                        <span class="media-overlay" aria-hidden="true"></span>
                        <span class="dot-grid" aria-hidden="true"></span>
                     
                    </figure>
                </div>
            </section>
            <div class="hero-marquee" aria-hidden="true">
                <div class="marquee-track">
                    <span class="marquee-text">Welcome to Carcar City &nbsp;•&nbsp; Heritage Capital of the South &nbsp;•&nbsp; Home of Chicharon &nbsp;•&nbsp; Culture &amp; Craft &nbsp;•&nbsp; Welcome to Carcar City &nbsp;•&nbsp; Heritage Capital of the South &nbsp;•&nbsp; Home of Chicharon &nbsp;•&nbsp; Culture &amp; Craft &nbsp;•&nbsp;</span>
                    <span class="marquee-text" aria-hidden="true">Welcome to Carcar City &nbsp;•&nbsp; Heritage Capital of the South &nbsp;•&nbsp; Home of Chicharon &nbsp;•&nbsp; Culture &amp; Craft &nbsp;•&nbsp; Welcome to Carcar City &nbsp;•&nbsp; Heritage Capital of the South &nbsp;•&nbsp; Home of Chicharon &nbsp;•&nbsp; Culture &amp; Craft &nbsp;•&nbsp;</span>
                    <span class="marquee-text" aria-hidden="true">Welcome to Carcar City &nbsp;•&nbsp; Heritage Capital of the South &nbsp;•&nbsp; Home of Chicharon &nbsp;•&nbsp; Culture &amp; Craft &nbsp;•&nbsp; Welcome to Carcar City &nbsp;•&nbsp; Heritage Capital of the South &nbsp;•&nbsp; Home of Chicharon &nbsp;•&nbsp; Culture &amp; Craft &nbsp;•&nbsp;</span>
                </div>
            </div>

            <section class="lgu-quick-facts">
                <div class="wrapper">
                    <div class="facts-typography">
                        <h2 class="facts-heading"><span class="stat-label">Key Facts</span></h2>
                        <ul class="facts-list">
                            <li class="stat-line"><span class="stat-label">Population:</span> 120,000 <span class="stat-note">(as of 2025)</span></li>
                            <li class="stat-line"><span class="stat-label">Region / Type:</span> Southern Cebu — Urban City</li>
                        </ul>

                        <h3 class="facts-subheading">Brief Description</h3>
                        <p class="facts-paragraph">Carcar City blends Spanish-era architecture with bustling trade hubs for footwear,
                            furniture, and delicacies. Its central rotunda is the literal crossroads for travelers
                            exploring Southern Cebu.</p>
                        <ul class="facts-bullets">
                            <li>Known for artisan shoemaking and delicacies.</li>
                            <li>Home to the historic Sta. Catalina Church.</li>
                            <li>Regional gateway for southbound adventures.</li>
                        </ul>

                        <h3 class="facts-subheading">Mini Map</h3>
                        <p class="facts-paragraph">
                            <a class="facts-link" href="https://www.google.com/maps?q=Carcar+City+Cebu" target="_blank" rel="noopener">
                                Open Directions
                            </a>
                        </p>
                        <div class="facts-map" role="img" aria-label="Map showing the location of Carcar City in Cebu">
                            <iframe src="https://www.google.com/maps?q=Carcar+City+Cebu&output=embed" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </div>
            </section>

            <section class="lgu-special">
                <div class="wrapper">
                    <div class="special-intro">
                        <p class="section-eyebrow"><span class="stat-label">What Makes It Special</span></p>
                        <h2><span class="stat-label">Signature experiences in Carcar City</span></h2>
                        <p>Every barangay has a flavor, craft, or story to share — from heirloom recipes to neo-classical
                            mansions lining the national highway.</p>
                    </div>
                    <div class="special-grid">
                        <div class="card card--lgu">
                            <div class="card-inner">
                                <div class="box">
                                    <div class="imgBox">
                                        <img src="<?= base_url('public/assets/img/food1.webp') ?>" alt="Carcar delicacies" loading="lazy">
                                    </div>
                                    <div class="icon"><span class="iconBox"></span></div>
                                </div>
                            </div>
                            <div class="content">
                                <h3>Famous Delicacies</h3>
                                <ul>
                                    <li><strong>Carcar Chicharon</strong> — crispy pork rinds sold warm at the rotunda.</li>
                                    <li><strong>Ampao &amp; Bocarillo</strong> — sweet treats made from puffed rice and coconut.</li>
                                    <li><strong>Torta de Carcar</strong> — soft sponge cakes baked with lard and tuba wine.</li>
                                </ul>
                            </div>
                        </div>
                        <div class="card card--lgu">
                            <div class="card-inner">
                                <div class="box">
                                    <div class="imgBox">
                                        <img src="<?= base_url('public/assets/img/carcarbg.jpg') ?>" alt="Carcar City tourist spots" loading="lazy">
                                    </div>
                                    <div class="icon"><span class="iconBox"></span></div>
                                </div>
                            </div>
                            <div class="content">
                                <h3>Tourist Spots</h3>
                                <ul>
                                    <li><strong>Carcar Plaza Heritage Zone</strong> — walkable strip of capiz-window homes.</li>
                                    <li><strong>Sta. Catalina Church</strong> — baroque-revival church with ornate ceilings.</li>
                                    <li><strong>Mount Kalbasaan</strong> — rolling hills for sunrise hikes and bike trails.</li>
                                </ul>
                            </div>
                        </div>
                        <div class="card card--lgu">
                            <div class="card-inner">
                                <div class="box">
                                    <div class="imgBox">
                                        <img src="<?= base_url('public/assets/img/cathedral.webp') ?>" alt="Cultural landmarks in Carcar" loading="lazy">
                                    </div>
                                    <div class="icon"><span class="iconBox"></span></div>
                                </div>
                            </div>
                            <div class="content">
                                <h3>Cultural &amp; Heritage Highlights</h3>
                                <ul>
                                    <li><strong>Carcar Rotunda</strong> — gateway landmark featuring Cebu’s historic chariot.</li>
                                    <li><strong>Mercado &amp; Noel Ancestral Houses</strong> — preserved homes turned living museums.</li>
                                    <li><strong>Traditional shoemaking &amp; weaving</strong> — micro workshops along the national road.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="lgu-festivals">
                <div class="wrapper">
                    <article class="blog-card festival-blog-card">
                        <div class="meta">
                            <div class="photo" style="background-image: url(assets/img/sinulog.jpg)"></div>
                            <ul class="details">
                                <li class="date">November 23–25</li>
                            </ul>
                         
                        </div>
                        <div class="description">
                            <p class="section-eyebrow">Festivals &amp; Events</p>
                            <h1 class="festival-title"><span class="stat-label">Kabkaban Festival</span></h1>
                            <p class="festival-desc">Kabkaban honors St. Catherine of Alexandria through street dancing,
                                cultural floats, and food fairs that celebrate Carcar’s devotion and artistry.</p>
                            <ul class="festival-list">
                                <li>Street dancing with costumes inspired by kabkab fern leaves.</li>
                                <li>Night market featuring chicharon, homemade torta, and local coffee.</li>
                                <li>Heritage tours hosted by local youth guides.</li>
                            </ul>
                        </div>
                    </article>
                </div>
            </section>

            <section class="lgu-travel">
                <div class="wrapper travel-grid">
                    <article class="travel-card travel-card--info">
                        <div>
                            <p class="section-eyebrow">How to Get There</p>
                            <h2>From Cebu City</h2>
                        </div>
                        <ol class="travel-steps">
                            <li>Ride a bus or van at the South Bus Terminal bound for Carcar City.</li>
                            <li>Expect roughly 1 hour and 30 minutes of travel time, depending on traffic.</li>
                            <li>Fare ranges from ₱100–₱120 per person.</li>
                        </ol>
                        <div class="travel-actions">
                            <a class="map-btn" href="https://www.google.com/maps?q=Carcar+City+Cebu" target="_blank"
                                rel="noopener">View on Google Maps</a>
                        </div>
                    </article>
                    <article class="travel-card travel-card--timeline">
                        <h3>Travel Snapshot</h3>
                        <ul class="travel-timeline">
                            <li>
                                <span class="timeline-label">Terminal</span>
                                <span class="timeline-detail">South Bus Terminal</span>
                            </li>
                            <li>
                                <span class="timeline-label">Duration</span>
                                <span class="timeline-detail">≈ 1 hr 30 mins</span>
                            </li>
                            <li>
                                <span class="timeline-label">Fare Range</span>
                                <span class="timeline-detail">₱100 – ₱120</span>
                            </li>
                            <li>
                                <span class="timeline-label">Best Time</span>
                                <span class="timeline-detail">Early morning departure</span>
                            </li>
                        </ul>
                    </article>
                </div>
            </section>

            <section class="lgu-cta">
                <div class="wrapper">
                    <article class="cta-card">
                        <div>
                            <p class="section-eyebrow">Plan a Visit</p>
                            <h2><span class="stat-label">Ready to explore Carcar City?</span></h2>
                            <p>Bookmark this page, share it with friends, and tap the button below to open directions or
                                message the City Tourism Office. Start with the rotunda, then let curiosity lead the way.</p>
                        </div>
                        <a class="cta-btn" href="https://www.facebook.com/CarcarCityTourism" target="_blank"
                            rel="noopener">Plan Your Visit</a>
                    </article>
                </div>
            </section>

        </div>

    </div>



    <!-- OOCEBU Video Section -->
    <section class="oocebu-video-section">
        <div class="video-container">
            <video autoplay muted loop playsinline>
                <source src="<?= base_url('public/assets/video/drone.mp4') ?>" type="video/mp4">
                Your browser does not support the video tag.
            </video>
            <div class="video-overlay">
                <div class="video-content">
                    <img src="<?= base_url('public/assets/logo/cebu.png') ?>" alt="Cebu">
                </div>
                <div class="school-marquee">
                    <div class="school-marquee__group">
                        <img src="<?= base_url('public/assets/logo/boostblackbg.webp') ?>" alt="Boost">
                        <img src="<?= base_url('public/assets/logo/coolabblackbg.webp') ?>" alt="Coolab">
                        <img src="<?= base_url('public/assets/logo/foodtripblackbackground.webp') ?>" alt="Food Trip">
                        <img src="<?= base_url('public/assets/logo/rooteblackbackground.webp') ?>" alt="Roote">
                        <img src="<?= base_url('public/assets/logo/rootsblackbg.webp') ?>" alt="Roots">
                        <img src="<?= base_url('public/assets/logo/school.webp') ?>" alt="School">
                        <img src="<?= base_url('public/assets/logo/spootlightblackbg.webp') ?>" alt="Spotlight">
                        <img src="<?= base_url('public/assets/logo/whooswhoblackbg.webp') ?>" alt="Who">
                    </div>
                    <div aria-hidden="true" class="school-marquee__group">
                        <img src="<?= base_url('public/assets/logo/boostblackbg.webp') ?>" alt="Boost">
                        <img src="<?= base_url('public/assets/logo/coolabblackbg.webp') ?>" alt="Coolab">
                        <img src="<?= base_url('public/assets/logo/foodtripblackbackground.webp') ?>" alt="Food Trip">
                        <img src="<?= base_url('public/assets/logo/rooteblackbackground.webp') ?>" alt="Roote">
                        <img src="<?= base_url('public/assets/logo/rootsblackbg.webp') ?>" alt="Roots">
                        <img src="<?= base_url('public/assets/logo/school.webp') ?>" alt="School">
                        <img src="<?= base_url('public/assets/logo/spootlightblackbg.webp') ?>" alt="Spotlight">
                        <img src="<?= base_url('public/assets/logo/whooswhoblackbg.webp') ?>" alt="Who">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Radio Player -->
    <div class="radio-player" id="radioPlayer">
        <button class="minimize-btn" id="minimizeBtn" title="Minimize">
            <p class="button__text">
                <span style="--index: 0;">H</span>
                <span style="--index: 1;">I</span>
                <span style="--index: 2;">D</span>
                <span style="--index: 3;">E</span>
                <span style="--index: 4;"> </span>
                <span style="--index: 5;">R</span>
                <span style="--index: 6;">A</span>
                <span style="--index: 7;">D</span>
                <span style="--index: 8;">I</span>
                <span style="--index: 9;">O</span>
                <span style="--index: 10;"> </span>
                <span style="--index: 11;">•</span>
                <span style="--index: 12;"> </span>
                <span style="--index: 13;">H</span>
                <span style="--index: 14;">I</span>
                <span style="--index: 15;">D</span>
                <span style="--index: 16;">E</span>
                <span style="--index: 17;"> </span>
            </p>
            <div class="button__circle">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="button__icon" width="12">
                    <path d="M19 13H5v-2h14v2z" fill="currentColor"></path>
                </svg>
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                    class="button__icon button__icon--copy" width="12">
                    <path d="M19 13H5v-2h14v2z" fill="currentColor"></path>
                </svg>
            </div>
        </button>
        <button class="expand-btn" id="expandBtn" title="Expand">
            <p class="button__text">
                <span style="--index: 0;">S</span>
                <span style="--index: 1;">H</span>
                <span style="--index: 2;">O</span>
                <span style="--index: 3;">W</span>
                <span style="--index: 4;"> </span>
                <span style="--index: 5;">R</span>
                <span style="--index: 6;">A</span>
                <span style="--index: 7;">D</span>
                <span style="--index: 8;">I</span>
                <span style="--index: 9;">O</span>
                <span style="--index: 10;"> </span>
                <span style="--index: 11;">•</span>
                <span style="--index: 12;"> </span>
                <span style="--index: 13;">S</span>
                <span style="--index: 14;">H</span>
                <span style="--index: 15;">O</span>
                <span style="--index: 16;">W</span>
                <span style="--index: 17;"> </span>
            </p>
            <div class="button__circle">
                <svg viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg" class="button__icon" width="10">
                    <path
                        d="M13.376 11.552l-.264-10.44-10.44-.24.024 2.28 6.96-.048L.2 12.56l1.488 1.488 9.432-9.432-.048 6.912 2.304.024z"
                        fill="currentColor"></path>
                </svg>
                <svg viewBox="0 0 14 15" fill="none" width="10" xmlns="http://www.w3.org/2000/svg"
                    class="button__icon button__icon--copy">
                    <path
                        d="M13.376 11.552l-.264-10.44-10.44-.24.024 2.28 6.96-.048L.2 12.56l1.488 1.488 9.432-9.432-.048 6.912 2.304.024z"
                        fill="currentColor"></path>
                </svg>
            </div>
        </button>

        <div class="radio-content">
            <div class="radio-top">
                <div class="radio-pfp">
                    <div class="radio-playing" id="radioPlaying">
                        <div class="radio-greenline radio-line-1"></div>
                        <div class="radio-greenline radio-line-2"></div>
                        <div class="radio-greenline radio-line-3"></div>
                        <div class="radio-greenline radio-line-4"></div>
                        <div class="radio-greenline radio-line-5"></div>
                    </div>
                </div>
                <div class="radio-texts">
                    <p class="radio-title-1">OOCEBU Radio</p>
                    <p class="radio-title-2">Live Stream</p>
                </div>
            </div>

            <div class="radio-controls">
                <svg class="radio-volume-button" width="24" height="20" fill="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd"
                        d="M11.26 3.691A1.2 1.2 0 0 1 12 4.8v14.4a1.199 1.199 0 0 1-2.048.848L5.503 15.6H2.4a1.2 1.2 0 0 1-1.2-1.2V9.6a1.2 1.2 0 0 1 1.2-1.2h3.103l4.449-4.448a1.2 1.2 0 0 1 1.308-.26Zm6.328-.176a1.2 1.2 0 0 1 1.697 0A11.967 11.967 0 0 1 22.8 12a11.966 11.966 0 0 1-3.515 8.485 1.2 1.2 0 0 1-1.697-1.697A9.563 9.563 0 0 0 20.4 12a9.565 9.565 0 0 0-2.812-6.788 1.2 1.2 0 0 1 0-1.697Zm-3.394 3.393a1.2 1.2 0 0 1 1.698 0A7.178 7.178 0 0 1 18 12a7.18 7.18 0 0 1-2.108 5.092 1.2 1.2 0 1 1-1.698-1.698A4.782 4.782 0 0 0 15.6 12a4.78 4.78 0 0 0-1.406-3.394 1.2 1.2 0 0 1 0-1.698Z"
                        clip-rule="evenodd"></path>
                </svg>
                <div class="radio-volume-container">
                    <div class="radio-volume">
                        <div class="radio-slider">
                            <div class="radio-green" id="radioVolumeGreen"></div>
                        </div>
                        <div class="radio-circle" id="radioVolumeCircle"></div>
                    </div>
                </div>
                <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                    id="prevBtn">
                    <path fill-rule="evenodd"
                        d="M12 21.6a9.6 9.6 0 1 0 0-19.2 9.6 9.6 0 0 0 0 19.2Zm.848-12.352a1.2 1.2 0 0 0-1.696-1.696l-3.6 3.6a1.2 1.2 0 0 0 0 1.696l3.6 3.6a1.2 1.2 0 0 0 1.696-1.696L11.297 13.2H15.6a1.2 1.2 0 1 0 0-2.4h-4.303l1.551-1.552Z"
                        clip-rule="evenodd"></path>
                </svg>
                <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                    id="playPauseBtn">
                    <path id="pauseIcon" fill-rule="evenodd"
                        d="M21.6 12a9.6 9.6 0 1 1-19.2 0 9.6 9.6 0 0 1 19.2 0ZM8.4 9.6a1.2 1.2 0 1 1 2.4 0v4.8a1.2 1.2 0 1 1-2.4 0V9.6Zm6-1.2a1.2 1.2 0 0 0-1.2 1.2v4.8a1.2 1.2 0 1 0 2.4 0V9.6a1.2 1.2 0 0 0-1.2-1.2Z"
                        clip-rule="evenodd" style="display: none;"></path>
                    <path id="playIcon" fill-rule="evenodd"
                        d="M12 21.6a9.6 9.6 0 1 0 0-19.2 9.6 9.6 0 0 0 0 19.2Zm-1.2-14.4a1.2 1.2 0 0 1 1.2 0l4.8 3.6a1.2 1.2 0 0 1 0 1.92l-4.8 3.6A1.2 1.2 0 0 1 10.8 16V8.4a1.2 1.2 0 0 1 .6-1.04Z"
                        clip-rule="evenodd"></path>
                </svg>
                <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                    id="nextBtn">
                    <path fill-rule="evenodd"
                        d="M12 21.6a9.6 9.6 0 1 0 0-19.2 9.6 9.6 0 0 0 0 19.2Zm4.448-10.448-3.6-3.6a1.2 1.2 0 0 0-1.696 1.696l1.551 1.552H8.4a1.2 1.2 0 1 0 0 2.4h4.303l-1.551 1.552a1.2 1.2 0 1 0 1.696 1.696l3.6-3.6a1.2 1.2 0 0 0 0-1.696Z"
                        clip-rule="evenodd"></path>
                </svg>
                <div class="radio-air"></div>
                <svg width="24" height="20" fill="none" stroke="currentColor" stroke-linecap="round"
                    stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                    id="likeBtn">
                    <path
                        d="M3.343 7.778a4.5 4.5 0 0 1 7.339-1.46L12 7.636l1.318-1.318a4.5 4.5 0 1 1 6.364 6.364L12 20.364l-7.682-7.682a4.501 4.501 0 0 1-.975-4.904Z">
                    </path>
                </svg>
            </div>
            <div class="radio-time">
                <div class="radio-elapsed" id="radioElapsed"></div>
            </div>
            <p class="radio-timetext radio-time-now" id="radioTimeNow">0:00</p>
            <p class="radio-timetext radio-time-full">∞</p>
        </div>
    </div>
    <div class="radio-tooltip" id="radioTooltip">
        <div class="radio-tooltip__arrow"></div>
        <div class="radio-tooltip__content">
            <p>Click this to view the Radio Player</p>
        </div>
    </div>

    <div class="cookie-banner" id="cookieBanner">
        <div class="cookie-banner-container">
            <div class="cookie-banner-content">
                <div class="cookie-icon-wrapper">
                    <svg class="cookie-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 7h2v2h-2V9zm0 4h2v2h-2v-2zm4-4h2v2h-2V9zm0 4h2v2h-2v-2z" 
                              fill="currentColor" stroke="currentColor" stroke-width="0.5"/>
                    </svg>
                </div>
                <div class="cookie-text-content">
                    <h3 class="cookie-title">We Value Your Privacy</h3>
                    <p class="cookie-message">
                        We use cookies to enhance your browsing experience, serve personalized content, and analyze our traffic. 
                        By clicking "Accept All", you consent to our use of cookies. 
                        <a href="#" target="_blank" class="cookie-link">Learn more</a>
                    </p>
                </div>
                <div class="cookie-actions">
                    <button class="cookie-btn cookie-btn--decline" onclick="declineCookies()">Decline</button>
                    <button class="cookie-btn cookie-btn--accept" onclick="acceptCookies()">Accept All</button>
                </div>
            </div>
        </div>
    </div>
    <!-- GSAP Core Library -->
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/vue@2.6.10/dist/vue.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Ionicons for YouTube Icons -->
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <div class="footer-logo">
                    <img src="<?= base_url('public/assets/logo/cebuwhite.webp') ?>" alt="OOCEBU Logo" class="footer-main-logo">
                </div>
                <p class="footer-description">
                    Your premier destination for Cebu's digital media, radio, and magazine content.
                    Connecting communities through innovative storytelling and local insights.
                </p>
            </div>

            <div class="footer-section">
                <h3 class="footer-title">Quick Links</h3>
                <ul class="footer-links">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#radio">Radio</a></li>
                    <li><a href="#magazines">Magazines</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h3 class="footer-title">Magazines</h3>
                <ul class="footer-links">
                    <li><a href="#school">SchOOl</a></li>
                    <li><a href="#boost">bOOst</a></li>
                    <li><a href="#foodtrip">fOOdtrip</a></li>
                    <li><a href="#roote">rOOte</a></li>
                    <li><a href="#spotlight">spOOtlight</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h3 class="footer-title">Connect</h3>
                <div class="social-links">
                    <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                </div>
                <div class="footer-contact">
                    <p><i class="fas fa-envelope"></i> info@oocebu.com</p>
                    <p><i class="fas fa-phone"></i> +63 32 123 4567</p>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="footer-bottom-content">
                <div class="footer-cebu-logo">
                    <img src="<?= base_url('public/assets/logo/cebu.png') ?>" alt="I Love Cebu" class="cebu-logo">
                </div>
                <div class="footer-copyright">
                    <p>&copy; 2024 OOCEBU. All rights reserved.</p>
                    <p>Proudly made in Cebu, Philippines</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Preloader JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const preloader = document.getElementById('preloader');
            const container = document.querySelector('.container');

            // Function to hide preloader and show content
            function hidePreloader() {
                preloader.classList.add('fade-out');
                container.classList.add('loaded');

                // Remove preloader from DOM after animation
                setTimeout(() => {
                    preloader.style.display = 'none';
                }, 500);
            }

            // Function to check if all assets are loaded
            function checkAssetsLoaded() {
                const images = document.querySelectorAll('img');
                const videos = document.querySelectorAll('video');
                const audios = document.querySelectorAll('audio');

                let loadedCount = 0;
                const totalAssets = images.length + videos.length + audios.length;

                // If no assets, hide preloader immediately
                if (totalAssets === 0) {
                    hidePreloader();
                    return;
                }

                // Check images
                images.forEach(img => {
                    if (img.complete) {
                        loadedCount++;
                    } else {
                        img.addEventListener('load', () => {
                            loadedCount++;
                            if (loadedCount >= totalAssets) {
                                hidePreloader();
                            }
                        });
                        img.addEventListener('error', () => {
                            loadedCount++;
                            if (loadedCount >= totalAssets) {
                                hidePreloader();
                            }
                        });
                    }
                });

                // Check videos
                videos.forEach(video => {
                    if (video.readyState >= 3) { // HAVE_FUTURE_DATA
                        loadedCount++;
                    } else {
                        video.addEventListener('canplay', () => {
                            loadedCount++;
                            if (loadedCount >= totalAssets) {
                                hidePreloader();
                            }
                        });
                        video.addEventListener('error', () => {
                            loadedCount++;
                            if (loadedCount >= totalAssets) {
                                hidePreloader();
                            }
                        });
                    }
                });

                // Check audios
                audios.forEach(audio => {
                    if (audio.readyState >= 3) { // HAVE_FUTURE_DATA
                        loadedCount++;
                    } else {
                        audio.addEventListener('canplay', () => {
                            loadedCount++;
                            if (loadedCount >= totalAssets) {
                                hidePreloader();
                            }
                        });
                        audio.addEventListener('error', () => {
                            loadedCount++;
                            if (loadedCount >= totalAssets) {
                                hidePreloader();
                            }
                        });
                    }
                });

                if (loadedCount >= totalAssets) {
                    hidePreloader();
                }
            }

            setTimeout(checkAssetsLoaded, 100);
            setTimeout(() => {
                if (preloader.style.display !== 'none') {
                    hidePreloader();
                }
            }, 5000);
        });
    </script>
    
    <!-- Bottom Navigation Bar - Mobile Only -->
    <nav class="bottom-nav" id="bottomNav">
        <div class="bottom-nav__container">
            <!-- Hero -->
            <a href="index.html#hero-section" class="bottom-nav__item" data-nav="hero">
                <div class="bottom-nav__icon">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </div>
                <span class="bottom-nav__label">Home</span>
            </a>

            <!-- Magazines -->
            <a href="index.html#magazines" class="bottom-nav__item" data-nav="magazines">
                <div class="bottom-nav__icon">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="4" y="2" width="16" height="20" rx="2" ry="2"></rect>
                        <line x1="8" y1="6" x2="16" y2="6"></line>
                        <line x1="8" y1="10" x2="16" y2="10"></line>
                        <line x1="8" y1="14" x2="14" y2="14"></line>
                    </svg>
                </div>
                <span class="bottom-nav__label">Magazines</span>
            </a>

            <!-- Radio Player - Center Floating Button -->
            <div class="bottom-nav__radio-wrapper">
                <a href="index.html#radio-section" class="bottom-nav__radio-btn" data-nav="radio-player" id="radioPlayerNavBtn">
                    <div class="bottom-nav__radio-icon">
                        <svg viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polygon points="10 8 16 12 10 16 10 8"></polygon>
                        </svg>
                    </div>
                    <span class="bottom-nav__radio-label">Radio</span>
                </a>
            </div>

            <!-- Towns -->
            <a href="index.html#lgu" class="bottom-nav__item" data-nav="towns">
                <div class="bottom-nav__icon">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                </div>
                <span class="bottom-nav__label">Towns</span>
            </a>

            <!-- Radio -->
            <a href="index.html#radio-section" class="bottom-nav__item" data-nav="radio">
                <div class="bottom-nav__icon">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="12" cy="12" r="2"></circle>
                        <path d="M16.24 7.76a6 6 0 0 1 0 8.49m-8.48-.01a6 6 0 0 1 0-8.49m11.31-2.82a10 10 0 0 1 0 14.14m-14.14 0a10 10 0 0 1 0-14.14"></path>
                    </svg>
                </div>
                <span class="bottom-nav__label">Radio</span>
            </a>
        </div>
    </nav>
</body>

</html>