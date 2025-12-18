<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Permissions-Policy" content="unload=*, encrypted-media=*, autoplay=*">
    <title>OOCEBU - Your Local Business Directory for Cebu</title>
    <link rel="stylesheet" href="<?= base_url('public/css/style.css') ?>">
    <link rel="shortcut icon" href="<?= base_url('public/assets/logo/favicon.webp') ?>" type="image/x-icon">
    <style>
        :root {
            --bg-wallpaper: url('<?= base_url('public/assets/img/wallpaper.webp') ?>');
            --bg-mobile: url('<?= base_url('public/assets/img/mobilebackground.png') ?>');
        }
    </style>
</head>

<body>
    <!-- Preloader -->
    <div id="preloader" class="preloader">
        <div class="preloader-content">
            <div class="preloader-logo">
                <img src="<?= base_url('public/assets/logo/cebuwhite.webp') ?>" alt="OOCEBU Logo"
                    class="preloader-logo-img" loading="eager" fetchpriority="high">
            </div>

        </div>
    </div>

    <div class="container">
        <div class="menu-overlay">
            <div class="menu-overlay__bg-container" aria-hidden="true">
                <div class="menu-overlay__bg-img">
                    <img src="https://res.cloudinary.com/dbsuruevi/image/upload/v1757434241/opxgbbzugvuyyhbzk4ws.png"
                        data-bg-for="default" alt="" loading="lazy" decoding="async">
                </div>
                <div class="menu-overlay__bg-img">
                    <img src="<?= base_url('public/assets/img/sinulog.jpg') ?>" data-bg-for="home" alt="" loading="lazy"
                        decoding="async">
                </div>
                <div class="menu-overlay__bg-img">
                    <img src="https://res.cloudinary.com/dbsuruevi/image/upload/v1757434301/cc3hjrumxxq3061khxdu.png"
                        data-bg-for="about" alt="" loading="lazy" decoding="async">
                </div>
                <div class="menu-overlay__bg-img">
                    <img src="https://res.cloudinary.com/dbsuruevi/image/upload/v1757434322/fgkuhyyp1f5fhx6fi8ui.png"
                        data-bg-for="explore" alt="" loading="lazy" decoding="async">
                </div>
                <div class="menu-overlay__bg-img">
                    <img src="https://res.cloudinary.com/dbsuruevi/image/upload/v1757434241/n2jnauiij31xa7vqwrnx.png"
                        data-bg-for="services" alt="" loading="lazy" decoding="async">
                </div>
                <div class="menu-overlay__bg-img">
                    <img src="https://res.cloudinary.com/dbsuruevi/image/upload/v1757434319/rn9dvqmdyayydlomcnp8.png"
                        data-bg-for="contact" alt="" loading="lazy" decoding="async">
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
                                <a href="/" data-text-anim>Town</a>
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
                        <img src="<?= base_url('public/assets/logo/cebuwhite.webp') ?>" alt=""
                            style="height: 35px; width: auto;" loading="eager" fetchpriority="high">
                    </div>
                    <h1 class="hero__header hero__header--mobile">Find what you need</h1>

                    <div class="hero-search-bar hero-search-bar--mobile">
                        <svg class="hero-search-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.35-4.35"></path>
                        </svg>
                        <input type="text" placeholder="Find here" class="hero-search-input" id="mobile-search-input">

                    </div>
                </div>
            </nav>

        </header>

        <div class="page-content">

            <section id="hero-section">
                <div class="wrapper">
                    <div class="hero__main-content">
                        <h1 class="hero__header hero__header--desktop">Find what you need</h1>

                        <!-- Search Bar -->
                        <div class="hero__search">
                            <div class="hero-search-bar hero-search-bar--desktop">
                                <svg class="hero-search-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <path d="m21 21-4.35-4.35"></path>
                                </svg>
                                <input type="text" placeholder="Find here" class="hero-search-input">

                            </div>


                            <!-- Trending Keywords -->
                            <div class="trending-keywords">
                                <span class="trending-label">Trending:</span>
                                <div class="keyword-marquee">
                                    <div class="keyword-tags">
                                        <a href="#" class="keyword-tag keyword-tag--primary">
                                            <span class="keyword-tag__icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="6 9 6 2 18 2 18 9"></polyline>
                                                    <path
                                                        d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2">
                                                    </path>
                                                    <rect x="6" y="14" width="12" height="8"></rect>
                                                </svg>
                                            </span>
                                            <span class="keyword-tag__text">Printing Services</span>
                                        </a>
                                        <a href="#" class="keyword-tag keyword-tag--secondary">
                                            <span class="keyword-tag__icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"></path>
                                                    <path d="M7 2v20"></path>
                                                    <path d="M21 15V2v0a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"></path>
                                                </svg>
                                            </span>
                                            <span class="keyword-tag__text">Restaurants</span>
                                        </a>
                                        <a href="#" class="keyword-tag keyword-tag--tertiary">
                                            <span class="keyword-tag__icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M17 8h1a4 4 0 1 1 0 8h-1"></path>
                                                    <path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z"></path>
                                                    <line x1="6" y1="2" x2="6" y2="8"></line>
                                                    <line x1="10" y1="2" x2="10" y2="8"></line>
                                                    <line x1="14" y1="2" x2="14" y2="8"></line>
                                                </svg>
                                            </span>
                                            <span class="keyword-tag__text">Coffee Shops</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Featured Sections -->
                        <div class="hero__features">
                            <div class="features-carousel-wrapper">
                                <div class="features-carousel-track">
                                    <!-- Featured Business 1 -->
                                    <div class="feature-card">
                                        <div class="feature-top-section">
                                            <div class="feature-border"></div>
                                            <img src="https://images.unsplash.com/photo-1554469384-e58fac16e23a?w=800&q=80"
                                                alt="Printing Business" loading="lazy" decoding="async">
                                        </div>
                                        <div class="feature-bottom-section">
                                            <span class="feature-title ribbon">PrintHub Cebu</span>
                                            <p class="feature-description">
                                                Professional printing services for all your business needs. Quality
                                                prints, fast
                                                turnaround, affordable rates.
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Featured Business 2 -->
                                    <div class="feature-card">
                                        <div class="feature-top-section">
                                            <div class="feature-border"></div>
                                            <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=800&q=80"
                                                alt="Restaurant" loading="lazy" decoding="async">
                                        </div>
                                        <div class="feature-bottom-section">
                                            <span class="feature-title ribbon">Casa Verde Restaurant</span>
                                            <p class="feature-description">
                                                Cebu's favorite dining destination. Serving delicious Filipino and
                                                international
                                                cuisine since 2008.
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Featured Business 3 -->
                                    <div class="feature-card">
                                        <div class="feature-top-section">
                                            <div class="feature-border"></div>
                                            <img src="<?= base_url('public/assets/img/sinulog.jpg') ?>"
                                                alt="Sinulog Festival" loading="lazy" decoding="async">
                                        </div>
                                        <div class="feature-bottom-section">
                                            <span class="feature-title ribbon">Sinulog Festival</span>
                                            <p class="feature-description">
                                                Cebu's grandest celebration honoring the Santo Niño. Join the colorful
                                                street
                                                dancing and cultural festivities every January.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="features-carousel-nav">
                                    <button class="feature-carousel-btn feature-carousel-btn--prev"
                                        aria-label="Previous card">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2">
                                            <path d="M15 18l-6-6 6-6" />
                                        </svg>
                                    </button>
                                    <button class="feature-carousel-btn feature-carousel-btn--next"
                                        aria-label="Next card">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2">
                                            <path d="M9 18l6-6-6-6" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Verified Listings Carousel -->
                    <div class="listings-carousel-container">
                        <div class="carousel-header">
                            <h2 class="carousel-title">Featured Businesses</h2>

                        </div>

                        <button class="carousel-nav nav-up">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24"
                                fill="none" stroke="#000000" stroke-width="3" stroke-linecap="round">
                                <path d="M18 15l-6-6-6 6" />
                            </svg>
                        </button>

                        <div class="carousel-track">
                            <div class="listing-card" data-index="0">
                                <img src="https://images.unsplash.com/photo-1554469384-e58fac16e23a?w=800"
                                    alt="Printing Shop" loading="lazy" decoding="async">
                                <div class="listing-overlay">
                                    <div class="listing-info">
                                        <div class="listing-name">PrintHub Cebu</div>
                                        <div class="listing-category">Printing Services</div>
                                    </div>
                                    <button class="listing-btn">Details</button>
                                </div>
                            </div>
                            <div class="listing-card" data-index="1">
                                <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=800"
                                    alt="Restaurant" loading="lazy" decoding="async">
                                <div class="listing-overlay">
                                    <div class="listing-info">
                                        <div class="listing-name">Casa Verde</div>
                                        <div class="listing-category">Restaurant</div>
                                    </div>
                                    <button class="listing-btn">Details</button>
                                </div>
                            </div>
                            <div class="listing-card" data-index="2">
                                <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=800"
                                    alt="Coffee Shop" loading="lazy" decoding="async">
                                <div class="listing-overlay">
                                    <div class="listing-info">
                                        <div class="listing-name">Bo's Coffee</div>
                                        <div class="listing-category">Coffee Shop</div>
                                    </div>
                                    <button class="listing-btn">Details</button>
                                </div>
                            </div>
                            <div class="listing-card" data-index="3">
                                <img src="https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=800"
                                    alt="Auto Repair" loading="lazy" decoding="async">
                                <div class="listing-overlay">
                                    <div class="listing-info">
                                        <div class="listing-name">AutoCare Center</div>
                                        <div class="listing-category">Auto Repair</div>
                                    </div>
                                    <button class="listing-btn">Details</button>
                                </div>
                            </div>
                            <div class="listing-card" data-index="4">
                                <img src="https://images.unsplash.com/photo-1560066984-138dadb4c035?w=800" alt="Salon"
                                    loading="lazy" decoding="async">
                                <div class="listing-overlay">
                                    <div class="listing-info">
                                        <div class="listing-name">Azta Urban Salon</div>
                                        <div class="listing-category">Salon & Spa</div>
                                    </div>
                                    <button class="listing-btn">Details</button>
                                </div>
                            </div>
                            <div class="listing-card" data-index="5">
                                <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=800" alt="Gym"
                                    loading="lazy" decoding="async">
                                <div class="listing-overlay">
                                    <div class="listing-info">
                                        <div class="listing-name">Anytime Fitness</div>
                                        <div class="listing-category">Gym & Fitness</div>
                                    </div>
                                    <button class="listing-btn">Details</button>
                                </div>
                            </div>
                        </div>

                        <button class="carousel-nav nav-down">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24"
                                fill="none" stroke="#000000" stroke-width="3" stroke-linecap="round">
                                <path d="M6 9l6 6 6-6" />
                            </svg>
                        </button>

                        <div class="carousel-dots">
                            <div class="carousel-dot active" data-index="0"></div>
                            <div class="carousel-dot" data-index="1"></div>
                            <div class="carousel-dot" data-index="2"></div>
                            <div class="carousel-dot" data-index="3"></div>
                            <div class="carousel-dot" data-index="4"></div>
                            <div class="carousel-dot" data-index="5"></div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Magazines Section -->
            <section class="magazines-section" id="magazines">
                <div class="wrapper">
                    <div class="magazines-header">
                        <h2 class="magazines-title">Magazines</h2>

                    </div>

                    <!-- Enhanced Filters Section -->
                    <div class="magazines-content-wrapper">
                        <div class="magazines-filters">

                            <div class="category-filters">

                                <div class="filter-buttons-wrapper">
                                    <div class="filter-buttons-container">
                                        <div class="filter-buttons-scroll">
                                            <button class="filter-btn active" data-category="all">All</button>
                                            <button class="filter-btn" data-category="school">Sch<svg width="1.3em"
                                                    height="1.3em" viewBox="0 0 12 12"
                                                    style="display: inline-block; vertical-align: middle; margin: 0 1px;">
                                                    <circle cx="4" cy="6" r="3" fill="white" />
                                                    <circle cx="8" cy="6" r="3" fill="white" />
                                                </svg>l</button>
                                            <button class="filter-btn" data-category="boost">B<svg width="1.3em"
                                                    height="1.3em" viewBox="0 0 12 12"
                                                    style="display: inline-block; vertical-align: middle; margin: 0 1px;">
                                                    <circle cx="4" cy="6" r="3" fill="white" />
                                                    <circle cx="8" cy="6" r="3" fill="white" />
                                                </svg>st</button>
                                            <button class="filter-btn" data-category="foodtrip">F<svg width="1.3em"
                                                    height="1.3em" viewBox="0 0 12 12"
                                                    style="display: inline-block; vertical-align: middle; margin: 0 1px;">
                                                    <circle cx="4" cy="6" r="3" fill="white" />
                                                    <circle cx="8" cy="6" r="3" fill="white" />
                                                </svg>dTrip</button>
                                            <button class="filter-btn" data-category="roote">R<svg width="1.3em"
                                                    height="1.3em" viewBox="0 0 12 12"
                                                    style="display: inline-block; vertical-align: middle; margin: 0 1px;">
                                                    <circle cx="4" cy="6" r="3" fill="white" />
                                                    <circle cx="8" cy="6" r="3" fill="white" />
                                                </svg>te</button>
                                            <button class="filter-btn" data-category="spotlight">Sp<svg width="1.3em"
                                                    height="1.3em" viewBox="0 0 12 12"
                                                    style="display: inline-block; vertical-align: middle; margin: 0 1px;">
                                                    <circle cx="4" cy="6" r="3" fill="white" />
                                                    <circle cx="8" cy="6" r="3" fill="white" />
                                                </svg>tlight</button>
                                            <button class="filter-btn" data-category="whoswho">Wh<svg width="1.3em"
                                                    height="1.3em" viewBox="0 0 12 12"
                                                    style="display: inline-block; vertical-align: middle; margin: 0 1px;">
                                                    <circle cx="4" cy="6" r="3" fill="white" />
                                                    <circle cx="8" cy="6" r="3" fill="white" />
                                                </svg>'s Who</button>
                                            <button class="filter-btn" data-category="roots">R<svg width="1.3em"
                                                    height="1.3em" viewBox="0 0 12 12"
                                                    style="display: inline-block; vertical-align: middle; margin: 0 1px;">
                                                    <circle cx="4" cy="6" r="3" fill="white" />
                                                    <circle cx="8" cy="6" r="3" fill="white" />
                                                </svg>ts</button>
                                            <button class="filter-btn" data-category="coolab">C<svg width="1.3em"
                                                    height="1.3em" viewBox="0 0 12 12"
                                                    style="display: inline-block; vertical-align: middle; margin: 0 1px;">
                                                    <circle cx="4" cy="6" r="3" fill="white" />
                                                    <circle cx="8" cy="6" r="3" fill="white" />
                                                </svg>lab</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="magazines-grid">

                            <div class="magazine-card">
                                <div class="magazine-thumbnail">
                                    <a href="school.html"><img src="<?= base_url('public/assets/img/school.jpg') ?>"
                                            alt="School Magazine" loading="lazy" decoding="async"></a>
                                    <span class="category-tag">SchOOl</span>
                                </div>
                                <div class="magazine-content">
                                    <h4 class="magazine-title-text"><a href="school.html">Campus Life</a></h4>
                                    <p class="magazine-description">Latest updates from educational institutions across
                                        Cebu.
                                        Academic achievements, student activities, and campus news.</p>
                                    <div class="magazine-meta">
                                        <span class="timestamp">
                                            <i class="far fa-eye"></i> 1.2K Views
                                        </span>
                                        <span class="read-more">
                                            <a href="school.html">Read More</a>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Boost Magazine -->
                            <div class="magazine-card">
                                <div class="magazine-thumbnail">
                                    <a href="boost.html"><img src="<?= base_url('public/assets/img/opening.jpg') ?>"
                                            alt="Boost Magazine" loading="lazy" decoding="async"></a>
                                    <span class="category-tag">bOOst</span>
                                </div>
                                <div class="magazine-content">
                                    <h4 class="magazine-title-text"><a href="boost.html">Success Stories</a></h4>
                                    <p class="magazine-description">Business insights, startup stories, and
                                        entrepreneurial
                                        success
                                        in Cebu's growing economy.</p>
                                    <div class="magazine-meta">
                                        <span class="timestamp">
                                            <i class="far fa-eye"></i> 856 Views
                                        </span>
                                        <span class="read-more">
                                            <a href="boost.html">Read More</a>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Foodtrip Magazine -->
                            <div class="magazine-card">
                                <div class="magazine-thumbnail">
                                    <a href="foodtrip.html"><img src="<?= base_url('public/assets/img/eat.jpg') ?>"
                                            alt="Foodtrip Magazine" loading="lazy" decoding="async"></a>
                                    <span class="category-tag">fOOdtrip</span>
                                </div>
                                <div class="magazine-content">
                                    <h4 class="magazine-title-text"><a href="foodtrip.html">Cebu Flavors</a></h4>
                                    <p class="magazine-description">Cebu's culinary scene, restaurant reviews, and food
                                        culture.
                                        Discover the best dining experiences in the city.</p>
                                    <div class="magazine-meta">
                                        <span class="timestamp">
                                            <i class="far fa-eye"></i> 2.4K Views
                                        </span>
                                        <span class="read-more">
                                            <a href="foodtrip.html">Read More</a>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Roote Magazine -->
                            <div class="magazine-card">
                                <div class="magazine-thumbnail">
                                    <a href="roote.html"><img src="<?= base_url('public/assets/img/gym.jpg') ?>"
                                            alt="Roote Magazine" loading="lazy" decoding="async"></a>
                                    <span class="category-tag">rOOte</span>
                                </div>
                                <div class="magazine-content">
                                    <h4 class="magazine-title-text"><a href="roote.html">Modern Living</a></h4>
                                    <p class="magazine-description">Lifestyle and culture magazine featuring local
                                        stories,
                                        traditions, and modern Cebuano life.</p>
                                    <div class="magazine-meta">
                                        <span class="timestamp">
                                            <i class="far fa-eye"></i> 1.8K Views
                                        </span>
                                        <span class="read-more">

                                            <a href="roote.html">Read More</a>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Spotlight Magazine -->
                            <div class="magazine-card">
                                <div class="magazine-thumbnail">
                                    <a href="spootlight.html"><img src="<?= base_url('public/assets/img/spot.jpg') ?>"
                                            alt="Spotlight Magazine" loading="lazy" decoding="async"></a>
                                    <span class="category-tag">spOOtlight</span>
                                </div>
                                <div class="magazine-content">
                                    <h4 class="magazine-title-text"><a href="spootlight.html">Star News</a></h4>
                                    <p class="magazine-description">Entertainment news, celebrity features, and cultural
                                        events
                                        happening in Cebu.</p>
                                    <div class="magazine-meta">
                                        <span class="timestamp">
                                            <i class="far fa-eye"></i> 3.1K Views
                                        </span>
                                        <span class="read-more">
                                            <a href="spootlight.html">Read More</a>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Who's Who Magazine -->
                            <div class="magazine-card">
                                <div class="magazine-thumbnail">
                                    <a href="whoos-who.html"><img src="<?= base_url('public/assets/img/people.jpg') ?>"
                                            alt="Who's Who Magazine" loading="lazy" decoding="async"></a>
                                    <span class="category-tag">WhOO's Who</span>
                                </div>
                                <div class="magazine-content">
                                    <h4 class="magazine-title-text"><a href="whoos-who.html">People of Cebu</a></h4>
                                    <p class="magazine-description">Profiles of influential people, leaders, and
                                        personalities
                                        making an impact in Cebu.</p>
                                    <div class="magazine-meta">
                                        <span class="timestamp">
                                            <i class="far fa-eye"></i> 945 Views
                                        </span>
                                        <span class="read-more">
                                            <a href="whoos-who.html">Read More</a>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Roots Magazine -->
                            <div class="magazine-card">
                                <div class="magazine-thumbnail">
                                    <a href="roots.html"><img src="<?= base_url('public/assets/img/sinulogfes.jpg') ?>"
                                            alt="Roots Magazine" loading="lazy" decoding="async"></a>
                                    <span class="category-tag">rOOts</span>
                                </div>
                                <div class="magazine-content">
                                    <h4 class="magazine-title-text"><a href="roots.html">Cultural Heritage</a></h4>
                                    <p class="magazine-description">Exploring Cebu's rich history, heritage sites, and
                                        cultural
                                        preservation efforts.</p>
                                    <div class="magazine-meta">
                                        <span class="timestamp">
                                            <i class="far fa-eye"></i> 4.2K Views
                                        </span>
                                        <span class="read-more">
                                            <a href="roots.html">Read More</a>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Coolab Magazine -->
                            <div class="magazine-card">
                                <div class="magazine-thumbnail">
                                    <a href="coolab.html"><img src="<?= base_url('public/assets/img/innovative.png') ?>"
                                            alt="Coolab Magazine" loading="lazy" decoding="async"></a>
                                    <span class="category-tag">cOOlab</span>
                                </div>
                                <div class="magazine-content">
                                    <h4 class="magazine-title-text"><a href="coolab.html">Tech Innovation</a></h4>
                                    <p class="magazine-description">Tech innovation, digital trends, and startup culture
                                        in
                                        Cebu's
                                        growing tech ecosystem.</p>
                                    <div class="magazine-meta">
                                        <span class="timestamp">
                                            <i class="far fa-eye"></i> 1.5K Views
                                        </span>
                                        <span class="read-more">
                                            <a href="coolab.html">Read More</a>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div class="magazines-pagination">
                        <button class="pagination-btn prev-btn" disabled>
                            <i class="fas fa-chevron-left"></i>
                            Previous
                        </button>

                        <div class="pagination-numbers">
                            <button class="pagination-number active">1</button>
                            <button class="pagination-number">2</button>
                            <button class="pagination-number">3</button>
                            <span class="pagination-dots">...</span>
                            <button class="pagination-number">8</button>
                        </div>

                        <button class="pagination-btn next-btn">
                            Next
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </section>

            <!-- Town Explorer Section -->
            <section class="lgu-section" id="lgu">
                <div class="wrapper">
                    <div class="lgu-section-header">
                        <h2>Discover Cebu, One Town at a Time</h2>
                        <p>Find festivals, insights, and must-visit spots effortlessly.</p>
                    </div>

                    <div class="lgu-grid">
                        <div class="lgu-featured-wrapper">
                            <div class="lgu-filter-buttons" role="group" aria-label="Town filter buttons">
                                <button class="lgu-filter-btn">North</button>
                                <button class="lgu-filter-btn">South</button>
                                <button class="lgu-filter-btn">Island</button>
                                <button class="lgu-filter-btn">Metro</button>
                            </div>

                            <div class="lgu-featured-carousel" data-featured-carousel>
                                <div class="lgu-carousel-bg">
                                    <img data-lgu-bg src="<?= base_url('public/assets/img/carcarbg.jpg') ?>"
                                        alt="Featured Town scenic background" loading="lazy" decoding="async">
                                </div>
                                <div class="lgu-carousel-main">
                                    <img data-lgu-main src="<?= base_url('public/assets/img/carcarimg.jpg') ?>"
                                        alt="Featured Town highlight" loading="lazy" decoding="async">
                                </div>
                                <div class="lgu-carousel-overlay"></div>
                                <div class="lgu-carousel-content">
                                    <p class="lgu-eyebrow">Featured Town</p>
                                    <div class="lgu-carousel-title">
                                        <h3 data-lgu-title>This Week’s Highlight — Argao</h3>
                                    </div>
                                    <p class="lgu-featured-copy" data-lgu-desc>Coastal heritage town famous for its
                                        historic
                                        church,
                                        torta pastries, and warm hospitality.</p>
                                    <div class="lgu-featured-stats lgu-featured-stats--carousel">
                                        <div>
                                            <span class="lgu-stat-label">Population</span>
                                            <strong data-lgu-pop>78,200</strong>
                                        </div>
                                        <div>
                                            <span class="lgu-stat-label">Founded</span>
                                            <strong data-lgu-founded>1608</strong>
                                        </div>
                                        <div>
                                            <span class="lgu-stat-label">Barangays</span>
                                            <strong data-lgu-barangays>45</strong>
                                        </div>
                                    </div>
                                    <a class="lgu-btn" data-lgu-link href="lgu.html"
                                        aria-label="Learn more about featured Town">Learn
                                        More</a>
                                    <div class="lgu-carousel-counter" data-lgu-counter>01 / 03</div>
                                </div>
                                <div class="lgu-carousel-nav">
                                    <button class="lgu-carousel-btn" data-lgu-prev aria-label="Previous featured Town">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2">
                                            <path d="M6 9l6-6 6 6" />
                                            <path d="M12 3v18" />
                                        </svg>
                                    </button>
                                    <button class="lgu-carousel-btn" data-lgu-next aria-label="Next featured Town">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2">
                                            <path d="m18 15-6 6-6-6" />
                                            <path d="M12 21V3" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="lgu-secondary-grid">
                        <div class="lgu-card">
                            <div class="lgu-card-header">
                                <p class="lgu-eyebrow">Festival Calendar</p>
                                <h3>Upcoming Celebrations</h3>
                            </div>
                            <ul class="lgu-festival-list" data-upcoming-events></ul>
                            <div class="lgu-calendar" data-lgu-calendar>
                                <div class="lgu-calendar-header">
                                    <div>
                                        <span class="lgu-calendar-month" data-calendar-month>Month</span>
                                        <small data-calendar-year>Year</small>
                                    </div>
                                    <div class="lgu-calendar-today">
                                        <span>Today</span>
                                        <strong data-calendar-today>-</strong>
                                    </div>
                                </div>
                                <div class="lgu-calendar-grid">
                                    <div class="lgu-calendar-weekdays">
                                        <span>Sun</span>
                                        <span>Mon</span>
                                        <span>Tue</span>
                                        <span>Wed</span>
                                        <span>Thu</span>
                                        <span>Fri</span>
                                        <span>Sat</span>
                                    </div>
                                    <div class="lgu-calendar-days" data-calendar-grid></div>
                                </div>
                            </div>

                        </div>

                        <div class="lgu-card lgu-card--population">
                            <div class="lgu-card-header">
                                <p class="lgu-eyebrow">Population Overview</p>
                                <h3>Top 5 Most Populated Towns</h3>
                            </div>
                            <ol class="lgu-population-list">
                                <li>
                                    <div class="lgu-population-row">
                                        <span>Cebu City</span>
                                        <strong>1.0M</strong>
                                    </div>
                                    <div class="lgu-progress" style="--progress: 100%"></div>
                                </li>
                                <li>
                                    <div class="lgu-population-row">
                                        <span>Lapu-Lapu City</span>
                                        <strong>497K</strong>
                                    </div>
                                    <div class="lgu-progress" style="--progress: 50%"></div>
                                </li>
                                <li>
                                    <div class="lgu-population-row">
                                        <span>Mandaue City</span>
                                        <strong>364K</strong>
                                    </div>
                                    <div class="lgu-progress" style="--progress: 36%"></div>
                                </li>
                                <li>
                                    <div class="lgu-population-row">
                                        <span>Talisay City</span>
                                        <strong>263K</strong>
                                    </div>
                                    <div class="lgu-progress" style="--progress: 26%"></div>
                                </li>
                                <li>
                                    <div class="lgu-population-row">
                                        <span>Toledo City</span>
                                        <strong>207K</strong>
                                    </div>
                                    <div class="lgu-progress" style="--progress: 21%"></div>
                                </li>
                            </ol>
                        </div>
                    </div>

                    <div class="lgu-map-section">
                        <div class="lgu-map-card">
                            <div class="lgu-map-media">
                                <iframe title="Discover Cebu Interactive Map"
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d125683.84311715726!2d123.54853992201896!3d10.130149885059339!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33a97d63ec16b44d%3A0x1a5067f9598bfbec!2sCarcar%2C%20Cebu!5e0!3m2!1sen!2sph!4v1763180583790!5m2!1sen!2sph"
                                    style="width: 100%; height: 100%; border: 0; border-radius: 16px;" allowfullscreen
                                    loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                            <div class="lgu-map-content">
                                <p class="lgu-eyebrow">Discover Cebu Map</p>
                                <h3>Interactive Town Explorer</h3>
                                <p>Hover or tap on each pin to preview the Town, view a snapshot, and jump straight to
                                    its detail
                                    page.</p>
                                <ul class="lgu-map-legend">
                                    <li><span class="legend-pin north"></span>North Cebu Highlights</li>
                                    <li><span class="legend-pin south"></span>South Cebu Trail</li>
                                    <li><span class="legend-pin island"></span>Island Municipalities</li>
                                </ul>
                                <button class="lgu-btn ghost">Explore the Map</button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>



            <!-- Radio Section -->
            <section class="radio-section" id="radio-section">
                <!-- Camera Viewfinder Corner Borders -->
                <div class="corner-border top-left-h"></div>
                <div class="corner-border top-left-v"></div>
                <div class="corner-border top-right-h"></div>
                <div class="corner-border top-right-v"></div>
                <div class="corner-border bottom-left-h"></div>
                <div class="corner-border bottom-left-v"></div>
                <div class="corner-border bottom-right-h"></div>
                <div class="corner-border bottom-right-v"></div>

                <div class="wrapper">
                    <div class="radio-section-header">
                        <h2 class="radio-section-title">Oocebu Radio</h2>
                    </div>

                    <div class="radio-content-grid">
                        <!-- Left Side - Radio Player (30%) -->


                        <!-- Right Side - Music Player (70%) -->
                        <div class="music-player-container">
                            <div class="album-cover">
                                <div class="swiper">
                                    <div class="swiper-wrapper">
                                        <div class="swiper-slide">
                                            <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/d3ca28bf-e1b7-467e-a00b-c7785be8e397"
                                                loading="lazy" decoding="async" />
                                            <div class="overlay">
                                                <a href="https://www.youtube.com/watch?v=aatr_2MstrI&ab_channel=CleanBandit"
                                                    target="_blank">
                                                    <ion-icon name="logo-youtube"></ion-icon>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/1afe4c6a-0287-43f0-9076-92f8be49d9dc"
                                                loading="lazy" decoding="async" />
                                            <div class="overlay">
                                                <a href="https://www.youtube.com/watch?v=qEnfeG8uBRY&ab_channel=AliciaKeys-Topic"
                                                    target="_blank">
                                                    <ion-icon name="logo-youtube"></ion-icon>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/abaa23bd-8c93-4219-a3ef-0d0cb6f12566"
                                                loading="lazy" decoding="async" />
                                            <div class="overlay">
                                                <a href="https://www.youtube.com/watch?v=LgsaD-vNJ9M" target="_blank">
                                                    <ion-icon name="logo-youtube"></ion-icon>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/bd9bcc80-a9ab-4d54-a460-ffdb77f22a72"
                                                loading="lazy" decoding="async" />
                                            <div class="overlay">
                                                <a href="https://www.youtube.com/watch?v=a5uQMwRMHcs&ab_channel=DaftPunkVEVO"
                                                    target="_blank">
                                                    <ion-icon name="logo-youtube"></ion-icon>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/18bc2436-740b-44c4-9dd8-fd7be51a07ad"
                                                loading="lazy" decoding="async" />
                                            <div class="overlay">
                                                <a href="https://www.youtube.com/watch?v=H5v3kku4y6Q&ab_channel=HarryStylesVEVO"
                                                    target="_blank">
                                                    <ion-icon name="logo-youtube"></ion-icon>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/4c5c1727-8b32-48c1-91de-b0496ccf10f6"
                                                loading="lazy" decoding="async" />
                                            <div class="overlay">
                                                <a href="https://www.youtube.com/watch?v=9HDEHj2yzew&ab_channel=DuaLipa"
                                                    target="_blank">
                                                    <ion-icon name="logo-youtube"></ion-icon>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/23e440e5-a0fa-4a85-8175-bcc485a20ee6"
                                                loading="lazy" decoding="async" />
                                            <div class="overlay">
                                                <a href="https://www.youtube.com/watch?v=tCXGJQYZ9JA&ab_channel=TaylorSwiftVEVO"
                                                    target="_blank">
                                                    <ion-icon name="logo-youtube"></ion-icon>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="music-player">
                                <h1>Oocebu Music Player</h1>
                                <p>Your Music Collection</p>

                                <audio id="song">
                                    <source
                                        src="https://github.com/ecemgo/mini-samples-great-tricks/raw/main/song-list/Clean-Bandit-Symphony.mp3"
                                        type="audio/mpeg" />
                                </audio>

                                <input type="range" value="0" id="progress" />

                                <div class="controls">
                                    <button class="backward">
                                        <i class="fa-solid fa-backward"></i>
                                    </button>
                                    <button class="play-pause-btn">
                                        <i class="fa-solid fa-play" id="controlIcon"></i>
                                    </button>
                                    <button class="forward">
                                        <i class="fa-solid fa-forward"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Marquee Section - Positioned at bottom back -->
                        <div class="marquees">
                            <section class="marquee" style="--char-count: 28">
                                <div class="marquee--inner">
                                    <p>Oocebu Radio - Live from Cebu</p>
                                    <p aria-hidden="true">Oocebu Radio - Live from Cebu</p>
                                    <p aria-hidden="true">Oocebu Radio - Live from Cebu</p>
                                    <p aria-hidden="true">Oocebu Radio - Live from Cebu</p>
                                    <p aria-hidden="true">Oocebu Radio - Live from Cebu</p>
                                    <p aria-hidden="true">Oocebu Radio - Live from Cebu</p>
                                </div>
                            </section>

                            <div class="marquee" style="--char-count: 30">
                                <div class="marquee--inner">
                                    <p>Your favorite music station</p>
                                    <p aria-hidden="true">Your favorite music station</p>
                                    <p aria-hidden="true">Your favorite music station</p>
                                    <p aria-hidden="true">Your favorite music station</p>
                                    <p aria-hidden="true">Your favorite music station</p>
                                    <p aria-hidden="true">Your favorite music station</p>
                                </div>
                            </div>

                            <section class="marquee" style="--char-count: 22">
                                <div class="marquee--inner">
                                    <p>24/7 Live Streaming</p>
                                    <p aria-hidden="true">24/7 Live Streaming</p>
                                    <p aria-hidden="true">24/7 Live Streaming</p>
                                    <p aria-hidden="true">24/7 Live Streaming</p>
                                    <p aria-hidden="true">24/7 Live Streaming</p>
                                    <p aria-hidden="true">24/7 Live Streaming</p>
                                </div>
                            </section>

                            <section class="marquee" style="--char-count: 24">
                                <div class="marquee--inner">
                                    <p>Best Music & Entertainment</p>
                                    <p aria-hidden="true">Best Music & Entertainment</p>
                                    <p aria-hidden="true">Best Music & Entertainment</p>
                                    <p aria-hidden="true">Best Music & Entertainment</p>
                                    <p aria-hidden="true">Best Music & Entertainment</p>
                                    <p aria-hidden="true">Best Music & Entertainment</p>
                                </div>
                            </section>
                        </div>
                    </div>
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
                    <img src="<?= base_url('public/assets/logo/cebu.png') ?>" alt="Cebu" loading="lazy"
                        decoding="async">
                </div>
                <div class="logo-marquee">
                    <div class="logo-marquee__group">
                        <img src="<?= base_url('public/assets/logo/boostblackbg.webp') ?>" alt="Boost" loading="lazy"
                            decoding="async">
                        <img src="<?= base_url('public/assets/logo/coolabblackbg.webp') ?>" alt="Coolab" loading="lazy"
                            decoding="async">
                        <img src="<?= base_url('public/assets/logo/foodtripblackbackground.webp') ?>" alt="Food Trip"
                            loading="lazy" decoding="async">
                        <img src="<?= base_url('public/assets/logo/rooteblackbackground.webp') ?>" alt="Roote"
                            loading="lazy" decoding="async">
                        <img src="<?= base_url('public/assets/logo/rootsblackbg.webp') ?>" alt="Roots" loading="lazy"
                            decoding="async">
                        <img src="<?= base_url('public/assets/logo/school.webp') ?>" alt="School" loading="lazy"
                            decoding="async">
                        <img src="<?= base_url('public/assets/logo/spootlightblackbg.webp') ?>" alt="Spotlight"
                            loading="lazy" decoding="async">
                        <img src="<?= base_url('public/assets/logo/whooswhoblackbg.webp') ?>" alt="Who" loading="lazy"
                            decoding="async">
                    </div>
                    <div aria-hidden="true" class="logo-marquee__group">
                        <img src="<?= base_url('public/assets/logo/boostblackbg.webp') ?>" alt="Boost" loading="lazy"
                            decoding="async">
                        <img src="<?= base_url('public/assets/logo/coolabblackbg.webp') ?>" alt="Coolab" loading="lazy"
                            decoding="async">
                        <img src="<?= base_url('public/assets/logo/foodtripblackbackground.webp') ?>" alt="Food Trip"
                            loading="lazy" decoding="async">
                        <img src="<?= base_url('public/assets/logo/rooteblackbackground.webp') ?>" alt="Roote"
                            loading="lazy" decoding="async">
                        <img src="<?= base_url('public/assets/logo/rootsblackbg.webp') ?>" alt="Roots" loading="lazy"
                            decoding="async">
                        <img src="<?= base_url('public/assets/logo/school.webp') ?>" alt="School" loading="lazy"
                            decoding="async">
                        <img src="<?= base_url('public/assets/logo/spootlightblackbg.webp') ?>" alt="Spotlight"
                            loading="lazy" decoding="async">
                        <img src="<?= base_url('public/assets/logo/whooswhoblackbg.webp') ?>" alt="Who" loading="lazy"
                            decoding="async">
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

    <!-- Radio Player Tooltip -->
    <div class="radio-tooltip" id="radioTooltip">
        <div class="radio-tooltip__arrow"></div>
        <div class="radio-tooltip__content">
            <p>Click this to view the Radio Player</p>
        </div>
    </div>

    <!-- Bottom Navigation Bar - Mobile Only -->
    <nav class="bottom-nav" id="bottomNav">
        <div class="bottom-nav__container">
            <!-- Hero -->
            <a href="#hero-section" class="bottom-nav__item" data-nav="hero">
                <div class="bottom-nav__icon">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </div>
                <span class="bottom-nav__label">Home</span>
            </a>

            <!-- Magazines -->
            <a href="#magazines" class="bottom-nav__item" data-nav="magazines">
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
                <a href="#radio-section" class="bottom-nav__radio-btn" data-nav="radio-player" id="radioPlayerNavBtn">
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
            <a href="#lgu" class="bottom-nav__item" data-nav="towns">
                <div class="bottom-nav__icon">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                </div>
                <span class="bottom-nav__label">Towns</span>
            </a>

            <!-- Radio -->
            <a href="#radio-section" class="bottom-nav__item" data-nav="radio">
                <div class="bottom-nav__icon">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="12" cy="12" r="2"></circle>
                        <path
                            d="M16.24 7.76a6 6 0 0 1 0 8.49m-8.48-.01a6 6 0 0 1 0-8.49m11.31-2.82a10 10 0 0 1 0 14.14m-14.14 0a10 10 0 0 1 0-14.14">
                        </path>
                    </svg>
                </div>
                <span class="bottom-nav__label">Radio</span>
            </a>
        </div>
    </nav>

    <!-- Cookie Consent Banner -->
    <div class="cookie-banner" id="cookieBanner">
        <div class="cookie-banner-container">
            <div class="cookie-banner-content">
                <div class="cookie-icon-wrapper">
                    <svg class="cookie-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 7h2v2h-2V9zm0 4h2v2h-2v-2zm4-4h2v2h-2V9zm0 4h2v2h-2v-2z"
                            fill="currentColor" stroke="currentColor" stroke-width="0.5" />
                    </svg>
                </div>
                <div class="cookie-text-content">
                    <h3 class="cookie-title">We Value Your Privacy</h3>
                    <p class="cookie-message">
                        We use cookies to enhance your browsing experience, serve personalized content, and analyze our
                        traffic.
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
    <script src="https://cdn.jsdelivr.net/npm/vue@2.6.10/dist/vue.js"></script>
    <script>
        window.OOCEBU_AUDIO_URL = '<?= base_url('public/assets/radio/oocebu.mp3') ?>';
        window.OOCEBU_ASSETS_BASE = '<?= base_url('public/assets') ?>';
    </script>
    <script src="<?= base_url('public/js/script.js') ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Ionicons for YouTube Icons -->
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

    <script>
        (function () {
            document.addEventListener('DOMContentLoaded', function () {
                const audio = document.createElement('audio');
                audio.preload = 'none';
                audio.controls = false;
                audio.style.display = 'none';
                const streamUrls = [
                    'http://naxidigital-love128.streaming.rs:8100/;', // Motivational Network - Live stream
                    'https://playerservices.streamtheworld.com/api/livestream-redirect/MORFM_S01.mp3',
                    'https://gensan-citymusictoenjoy.stream.laut.fm/gensan-city_music_to_enjoy',
                    'http://stream15.top-ix.org:8000/radiomanila',
                    'https://cdnstream1.typicalmedia.net/yourradio',
                    'http://stream.radio.co/se9de95c10/listen'
                ];

                const stationNames = [
                    'Love Radio 128',
                    'MOR FM',
                    'Gensan City Music',
                    'Radio Manila',
                    'Your Radio',
                    'Bible Radio'
                ];

                let currentStreamIndex = 0;
                audio.src = streamUrls[currentStreamIndex];
                document.body.appendChild(audio);

                const playerContainer = document.getElementById('player');
                const playPauseBtn = playerContainer?.querySelector('.play-pause');
                const playIcon = playerContainer?.querySelector('.play');
                const pauseIcon = playerContainer?.querySelector('.pause');
                const progressBar = playerContainer?.querySelector('.progress');
                const loadedBar = playerContainer?.querySelector('.loaded');
                const playedTime = playerContainer?.querySelector('.played');
                const stationTitle = playerContainer?.querySelector('.title');

                let isPlayingExtended = false;

                function updateStationName() {
                    if (stationTitle && currentStreamIndex < stationNames.length) {
                        stationTitle.textContent = stationNames[currentStreamIndex];
                    }
                }

                function switchToNextStream() {
                    const wasPlaying = isPlayingExtended;
                    audio.pause();
                    currentStreamIndex = (currentStreamIndex + 1) % streamUrls.length;
                    audio.src = streamUrls[currentStreamIndex];
                    updateStationName();
                    audio.load();

                    if (wasPlaying) {
                        audio.play().catch(function (error) { });
                    }
                }

                function switchToPreviousStream() {
                    const wasPlaying = isPlayingExtended;
                    audio.pause();
                    currentStreamIndex = (currentStreamIndex - 1 + streamUrls.length) % streamUrls.length;
                    audio.src = streamUrls[currentStreamIndex];
                    updateStationName();
                    audio.load();

                    if (wasPlaying) {
                        audio.play().catch(function (error) { });
                    }
                }
                if (playPauseBtn) {
                    playPauseBtn.addEventListener('click', function () {
                        if (isPlayingExtended) {
                            audio.pause();
                            isPlayingExtended = false;
                        } else {
                            audio.play().catch(function (error) { });
                            isPlayingExtended = true;
                        }
                    });
                }

                const shuffleBtn = playerContainer?.querySelector('.buttons .shuffle');
                if (shuffleBtn) {
                    shuffleBtn.addEventListener('click', function () {
                        switchToNextStream();
                    });
                }

                const repeatBtn = playerContainer?.querySelector('.buttons .repeat');
                if (repeatBtn) {
                    repeatBtn.addEventListener('click', function () {
                        switchToPreviousStream();
                    });
                }
                audio.addEventListener('play', function () {
                    if (playPauseBtn) playPauseBtn.classList.add('playing');
                    isPlayingExtended = true;
                });

                audio.addEventListener('pause', function () {
                    if (playPauseBtn) playPauseBtn.classList.remove('playing');
                    isPlayingExtended = false;
                });

                audio.addEventListener('progress', function () {
                    if (loadedBar && audio.buffered.length > 0) {
                        const loaded = (audio.buffered.end(0) / audio.duration) * 100;
                        loadedBar.style.width = isNaN(loaded) ? '0%' : loaded + '%';
                    }
                });

                audio.addEventListener('timeupdate', function () {
                    if (playedTime) {
                        const minutes = Math.floor(audio.currentTime / 60);
                        const seconds = Math.floor(audio.currentTime % 60);
                        playedTime.textContent = minutes + ':' + seconds.toString().padStart(2, '0');
                    }

                    if (progressBar) {
                        const elapsed = Math.floor(audio.currentTime % 60);
                        progressBar.style.width = (elapsed / 60 * 100) + '%';
                    }
                });

                audio.addEventListener('error', function (e) {
                    currentStreamIndex = (currentStreamIndex + 1) % streamUrls.length;
                    audio.src = streamUrls[currentStreamIndex];
                    updateStationName();
                    audio.load();
                });

                audio.addEventListener('abort', function () { });

                audio.addEventListener('stalled', function () { });

                audio.addEventListener('loadstart', function () { });

                audio.addEventListener('canplay', function () { });

                updateStationName();
            });
        })();
    </script>

    <style>
        .live-indicator {
            display: inline-block;
            width: 8px;
            height: 8px;
            background-color: #ff0000;
            border-radius: 50%;
            margin-right: 6px;
            animation: blink 1.5s infinite;
        }

        @keyframes blink {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.3;
            }
        }
    </style>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <div class="footer-logo">
                    <img src="<?= base_url('public/assets/logo/cebuwhite.webp') ?>" alt="OOCEBU Logo"
                        class="footer-main-logo" loading="lazy" decoding="async">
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
                    <img src="<?= base_url('public/assets/logo/cebu.png') ?>" alt="I Love Cebu" class="cebu-logo"
                        loading="lazy" decoding="async">
                </div>
                <div class="footer-copyright">
                    <p>&copy; 2024 OOCEBU. All rights reserved.</p>
                    <p>Proudly made in Cebu, Philippines</p>
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const preloader = document.getElementById('preloader');
            const container = document.querySelector('.container');
            const MIN_VISIBLE_TIME = 400;
            const startTime = performance.now();

            function reveal() {
                if (!preloader || preloader.classList.contains('is-hidden')) return;
                preloader.classList.add('fade-out', 'is-hidden');
                container?.classList.add('loaded');
                setTimeout(() => {
                    preloader.style.display = 'none';
                }, 400);
            }

            function hidePreloader() {
                const elapsed = performance.now() - startTime;
                const wait = Math.max(0, MIN_VISIBLE_TIME - elapsed);
                setTimeout(reveal, wait);
            }

            if (document.readyState === 'complete') {
                hidePreloader();
            } else {
                window.addEventListener('load', hidePreloader, { once: true });
            }

            setTimeout(hidePreloader, 3000);
        });

        (function () {
            const prevBtn = document.querySelector('.filter-prev-btn');
            const nextBtn = document.querySelector('.filter-next-btn');
            const scrollContainer = document.querySelector('.filter-buttons-scroll');
            const buttonsContainer = document.querySelector('.filter-buttons-container');

            if (!prevBtn || !nextBtn || !scrollContainer || !buttonsContainer) return;

            let scrollPosition = 0;
            const scrollAmount = 200;

            function updateButtons() {
                const maxScroll = scrollContainer.scrollWidth - buttonsContainer.offsetWidth;
                prevBtn.disabled = scrollPosition <= 0;
                nextBtn.disabled = scrollPosition >= maxScroll;
            }

            prevBtn.addEventListener('click', () => {
                scrollPosition = Math.max(0, scrollPosition - scrollAmount);
                scrollContainer.style.transform = `translateX(-${scrollPosition}px)`;
                updateButtons();
            });

            nextBtn.addEventListener('click', () => {
                const maxScroll = scrollContainer.scrollWidth - buttonsContainer.offsetWidth;
                scrollPosition = Math.min(maxScroll, scrollPosition + scrollAmount);
                scrollContainer.style.transform = `translateX(-${scrollPosition}px)`;
                updateButtons();
            });

            updateButtons();

            window.addEventListener('resize', () => {
                scrollPosition = 0;
                scrollContainer.style.transform = `translateX(0)`;
                updateButtons();
            });
        })();


        (function () {
            document.addEventListener('DOMContentLoaded', function () {
                const searchInput = document.getElementById('mobile-search-input');
                if (!searchInput) return;

                const placeholders = [
                    'Find here',
                    'Coffee shops',
                    'Restaurants',
                    'Hardwares'
                ];

                let currentIndex = 0;
                let isTyping = false;
                let typingTimeout;

                function updatePlaceholder() {
                    if (searchInput.value === '' && !isTyping) {
                        const currentPlaceholder = placeholders[currentIndex];
                        let charIndex = 0;
                        isTyping = true;

                        searchInput.placeholder = '';

                        function typeChar() {
                            if (charIndex < currentPlaceholder.length) {
                                searchInput.placeholder += currentPlaceholder[charIndex];
                                charIndex++;
                                typingTimeout = setTimeout(typeChar, 100);
                            } else {
                                isTyping = false;
                                setTimeout(() => {
                                    if (searchInput.value === '') {
                                        currentIndex = (currentIndex + 1) % placeholders.length;
                                        updatePlaceholder();
                                    }
                                }, 2000);
                            }
                        }

                        typeChar();
                    }
                }

                updatePlaceholder();
                searchInput.addEventListener('focus', function () {
                    clearTimeout(typingTimeout);
                    isTyping = false;
                });

                searchInput.addEventListener('input', function () {
                    clearTimeout(typingTimeout);
                    isTyping = false;
                });

                searchInput.addEventListener('blur', function () {
                    if (searchInput.value === '') {
                        currentIndex = 0;
                        updatePlaceholder();
                    }
                });

                searchInput.addEventListener('keypress', function (e) {
                    if (e.key === 'Enter' && searchInput.value.trim()) {
                        const searchTerm = searchInput.value.trim();
                        window.location.href = `search-results.html?q=${encodeURIComponent(searchTerm)}`;
                    }
                });
            });
        })();

        document.addEventListener('DOMContentLoaded', function () {
            const desktopSearchInput = document.querySelector('.hero-search-bar--desktop .hero-search-input');

            if (desktopSearchInput) {
                desktopSearchInput.addEventListener('keypress', function (e) {
                    if (e.key === 'Enter' && this.value.trim()) {
                        const searchTerm = this.value.trim();
                        window.location.href = `search-results.html?q=${encodeURIComponent(searchTerm)}`;
                    }
                });
            }

            const keywordTags = document.querySelectorAll('.keyword-tag');
            keywordTags.forEach(tag => {
                tag.addEventListener('click', function (e) {
                    e.preventDefault();
                    const keyword = this.querySelector('.keyword-tag__text')?.textContent || this.textContent;
                    if (keyword) {
                        window.location.href = `search-results.html?q=${encodeURIComponent(keyword)}`;
                    }
                });
            });
        });

        document.addEventListener('DOMContentLoaded', () => {
            const radioPlayer = document.getElementById('radioPlayer');
            const playPauseBtn = document.getElementById('playPauseBtn');
            const playIcon = document.getElementById('playIcon');
            const pauseIcon = document.getElementById('pauseIcon');
            const radioPlaying = document.getElementById('radioPlaying');
            const radioElapsed = document.getElementById('radioElapsed');
            const radioTimeNow = document.getElementById('radioTimeNow');
            const radioVolumeGreen = document.getElementById('radioVolumeGreen');
            const minimizeBtn = document.getElementById('minimizeBtn');
            const expandBtn = document.getElementById('expandBtn');
            const volumeButton = document.querySelector('.radio-volume-button');
            const volumeContainer = document.querySelector('.radio-volume');

            let isPlaying = false;
            let audio = null;
            let isMinimized = false;
            let currentVolume = 0.7;
            let autoHideTimer = null;
            let tooltipTimer = null;
            const radioTooltip = document.getElementById('radioTooltip');

            function initAudio() {
                if (!audio) {
                    const audioUrl = window.OOCEBU_AUDIO_URL || 'assets/radio/oocebu.mp3';
                    audio = new Audio(audioUrl);
                    audio.loop = true;
                    audio.volume = currentVolume;

                    audio.addEventListener('timeupdate', () => {
                        if (audio.duration && !isNaN(audio.duration) && isFinite(audio.duration)) {
                            const progress = (audio.currentTime / audio.duration) * 100;
                            radioElapsed.style.width = progress + '%';

                            const minutes = Math.floor(audio.currentTime / 60);
                            const seconds = Math.floor(audio.currentTime % 60);
                            radioTimeNow.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;
                        } else {
                            const elapsed = Math.floor(audio.currentTime % 60);
                            radioElapsed.style.width = (elapsed / 60 * 100) + '%';

                            const minutes = Math.floor(audio.currentTime / 60);
                            const seconds = Math.floor(audio.currentTime % 60);
                            radioTimeNow.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;
                        }
                    });
                }
            }

            async function autoPlay() {
                try {
                    initAudio();
                    await audio.play();
                    isPlaying = true;
                    playIcon.style.display = 'none';
                    pauseIcon.style.display = 'block';
                    radioPlaying.classList.remove('paused');

                    const musicPlayerContainer = document.querySelector('.music-player-container');
                    if (musicPlayerContainer) {
                        musicPlayerContainer.classList.add('is-playing');
                    }
                } catch (error) { }
            }

            setTimeout(autoPlay, 1000);
            playPauseBtn.addEventListener('click', async () => {
                const musicPlayerContainer = document.querySelector('.music-player-container');

                if (!isPlaying) {
                    try {
                        initAudio();
                        await audio.play();
                        isPlaying = true;
                        playIcon.style.display = 'none';
                        pauseIcon.style.display = 'block';
                        radioPlaying.classList.remove('paused');

                        if (musicPlayerContainer) {
                            musicPlayerContainer.classList.add('is-playing');
                        }
                    } catch (error) { }
                } else {
                    if (audio) {
                        audio.pause();
                    }
                    isPlaying = false;
                    playIcon.style.display = 'block';
                    pauseIcon.style.display = 'none';
                    radioPlaying.classList.add('paused');

                    if (musicPlayerContainer) {
                        musicPlayerContainer.classList.remove('is-playing');
                    }
                }
            });
            const radioSlider = document.querySelector('.radio-slider');
            if (radioSlider) {
                radioSlider.addEventListener('click', (e) => {
                    const sliderRect = e.currentTarget.getBoundingClientRect();
                    const clickX = e.clientX - sliderRect.left;
                    const percentage = Math.max(0, Math.min(100, (clickX / sliderRect.width) * 100));

                    currentVolume = percentage / 100;
                    if (audio) {
                        audio.volume = currentVolume;
                    }
                    radioVolumeGreen.style.width = percentage + '%';
                });
            }

            function showTooltip() {
                if (radioTooltip) {
                    if (tooltipTimer) {
                        clearTimeout(tooltipTimer);
                    }

                    radioTooltip.classList.add('show');

                    tooltipTimer = setTimeout(() => {
                        hideTooltip();
                    }, 5000);
                }
            }

            function hideTooltip() {
                if (radioTooltip) {
                    radioTooltip.classList.remove('show');
                    if (tooltipTimer) {
                        clearTimeout(tooltipTimer);
                        tooltipTimer = null;
                    }
                }
            }

            function autoHideRadioPlayer() {
                if (autoHideTimer) {
                    clearTimeout(autoHideTimer);
                }

                autoHideTimer = setTimeout(() => {
                    if (!isMinimized) {
                        radioPlayer.classList.add('minimized');
                        isMinimized = true;
                        showTooltip();
                    }
                }, 3000);
            }

            minimizeBtn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                if (autoHideTimer) {
                    clearTimeout(autoHideTimer);
                    autoHideTimer = null;
                }
                radioPlayer.classList.add('minimized');
                isMinimized = true;

                if (window.innerWidth <= 768) {
                    radioPlayer.classList.remove('mobile-visible');
                    const radioPlayerNavBtn = document.querySelector('.bottom-nav__radio-btn');
                    if (radioPlayerNavBtn) {
                        radioPlayerNavBtn.classList.remove('active');
                    }
                }

                showTooltip();
            });

            expandBtn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                radioPlayer.classList.remove('minimized');
                isMinimized = false;

                if (window.innerWidth <= 768) {
                    radioPlayer.classList.add('mobile-visible');
                    const radioPlayerNavBtn = document.querySelector('.bottom-nav__radio-btn');
                    if (radioPlayerNavBtn) {
                        radioPlayerNavBtn.classList.add('active');
                    }
                }

                hideTooltip();
                autoHideRadioPlayer();
            });

            if (radioPlayer && !radioPlayer.classList.contains('minimized')) {
                autoHideRadioPlayer();
            }

            radioVolumeGreen.style.width = (currentVolume * 100) + '%';
            const audioUrlInput = document.getElementById('audioUrlInput');
            const loadUrlBtn = document.getElementById('loadUrlBtn');

            if (audioUrlInput && loadUrlBtn) {
                audioUrlInput.value = window.OOCEBU_AUDIO_URL || '<?= base_url('public/assets/radio/oocebu.mp3') ?>';

                loadUrlBtn.addEventListener('click', () => {
                    const newUrl = audioUrlInput.value.trim();

                    if (!newUrl) {
                        alert('Please enter a valid URL');
                        return;
                    }

                    const wasPlaying = isPlaying;

                    if (audio) {
                        audio.pause();
                        audio = null;
                    }

                    audio = new Audio(newUrl);
                    audio.loop = true;
                    audio.volume = currentVolume;

                    audio.addEventListener('timeupdate', () => {
                        if (audio.duration && !isNaN(audio.duration) && isFinite(audio.duration)) {
                            const progress = (audio.currentTime / audio.duration) * 100;
                            radioElapsed.style.width = progress + '%';

                            const minutes = Math.floor(audio.currentTime / 60);
                            const seconds = Math.floor(audio.currentTime % 60);
                            radioTimeNow.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;
                        } else {
                            const elapsed = Math.floor(audio.currentTime % 60);
                            radioElapsed.style.width = (elapsed / 60 * 100) + '%';

                            const minutes = Math.floor(audio.currentTime / 60);
                            const seconds = Math.floor(audio.currentTime % 60);
                            radioTimeNow.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;
                        }
                    });

                    if (wasPlaying) {
                        audio.play().then(() => {
                            isPlaying = true;
                            playIcon.style.display = 'none';
                            pauseIcon.style.display = 'block';
                            radioPlaying.classList.remove('paused');

                            const musicPlayerContainer = document.querySelector('.music-player-container');
                            if (musicPlayerContainer) {
                                musicPlayerContainer.classList.add('is-playing');
                            }
                        }).catch(error => {
                            alert('Failed to load audio from this URL. Please check the URL and try again.');
                            isPlaying = false;
                            playIcon.style.display = 'block';
                            pauseIcon.style.display = 'none';
                            radioPlaying.classList.add('paused');
                        });
                    }
                });

                audioUrlInput.addEventListener('keypress', (e) => {
                    if (e.key === 'Enter') {
                        loadUrlBtn.click();
                    }
                });
            }
        });

        document.addEventListener('DOMContentLoaded', () => {
            const carousel = document.querySelector('[data-featured-carousel]');
            if (!carousel) return;
            const getAssetUrl = (path) => {
                
                const cleanPath = path.startsWith('/') ? path.slice(1) : path;
                return window.OOCEBU_ASSETS_BASE ? `${window.OOCEBU_ASSETS_BASE}/${cleanPath}` : path;
            };

            const slides = [
                {
                    title: "This Week's Highlight — Argao",
                    description: "Coastal heritage town famous for its historic church, torta pastries, and warm hospitality.",
                    population: "78,200",
                    founded: "1608",
                    barangays: "45",
                    bg: getAssetUrl("img/argaobg.jpg"),
                    main: getAssetUrl("img/argao.jpg"),
                    link: "lgu.html"
                },
                {
                    title: "Cultural Capital — Carcar City",
                    description: "Heritage homes, artisan shoemakers, and the iconic Carcar chicharon define this vibrant hub.",
                    population: "120,000",
                    founded: "1599",
                    barangays: "15",
                    bg: getAssetUrl("img/carcarbg.jpg"),
                    main: getAssetUrl("img/carcarimg.jpg"),
                    link: "lgu.html"
                },
                {
                    title: "Diving Paradise — Moalboal",
                    description: "Swim with sardines, explore Kawasan Falls, and unwind along pristine southern shores.",
                    population: "36,930",
                    founded: "1852",
                    barangays: "15",
                    bg: getAssetUrl("img/moalboalbg.jpg"),
                    main: getAssetUrl("img/moalboal.jpg"),
                    link: "lgu.html"
                }
            ];

            const refs = {
                bg: carousel.querySelector('[data-lgu-bg]'),
                main: carousel.querySelector('[data-lgu-main]'),
                title: carousel.querySelector('[data-lgu-title]'),
                desc: carousel.querySelector('[data-lgu-desc]'),
                pop: carousel.querySelector('[data-lgu-pop]'),
                founded: carousel.querySelector('[data-lgu-founded]'),
                barangays: carousel.querySelector('[data-lgu-barangays]'),
                link: carousel.querySelector('[data-lgu-link]'),
                counter: carousel.querySelector('[data-lgu-counter]'),
                prev: carousel.querySelector('[data-lgu-prev]'),
                next: carousel.querySelector('[data-lgu-next]')
            };

            let currentIndex = 0;
            let isAnimating = false;
            const AUTO_ADVANCE_DELAY = 3000;
            const INACTIVITY_DELAY = 6000;
            let autoplayInterval = null;
            let inactivityTimeout = null;

            const formatCounter = (index) =>
                `${String(index + 1).padStart(2, '0')} / ${String(slides.length).padStart(2, '0')}`;

            const applySlide = (slide, index) => {
                refs.title.textContent = slide.title;
                refs.desc.textContent = slide.description;
                refs.pop.textContent = slide.population;
                refs.founded.textContent = slide.founded;
                refs.barangays.textContent = slide.barangays;
                refs.bg.src = slide.bg;
                refs.main.src = slide.main;
                refs.link.href = slide.link || '#';

                if (slide.link && slide.link !== '#') {
                    refs.link.setAttribute('target', '_blank');
                    refs.link.setAttribute('rel', 'noopener');
                } else {
                    refs.link.removeAttribute('target');
                    refs.link.removeAttribute('rel');
                }

                refs.counter.textContent = formatCounter(index);
            };

            const animateToSlide = (targetIndex, direction) => {
                if (isAnimating || targetIndex === currentIndex) return;
                isAnimating = true;

                const contentEls = [refs.title, refs.desc, refs.pop, refs.founded, refs.barangays, refs.link];

                const tl = gsap.timeline({
                    onComplete: () => {
                        currentIndex = targetIndex;
                        refs.counter.textContent = formatCounter(currentIndex);
                        isAnimating = false;
                    }
                });

                tl.to(contentEls, {
                    y: direction === 'next' ? -40 : 40,
                    opacity: 0,
                    duration: 0.35,
                    ease: 'power2.in'
                }, 0).to([refs.bg, refs.main], {
                    opacity: 0.2,
                    duration: 0.35,
                    ease: 'power2.in'
                }, 0).add(() => applySlide(slides[targetIndex], targetIndex))
                    .to(contentEls, {
                        y: 0,
                        opacity: 1,
                        duration: 0.45,
                        ease: 'power2.out'
                    })
                    .to([refs.bg, refs.main], {
                        opacity: 1,
                        duration: 0.45,
                        ease: 'power2.out'
                    }, '-=0.45');
            };

            const startAutoplay = () => {
                if (autoplayInterval) return;
                autoplayInterval = setInterval(() => {
                    if (!isAnimating) {
                        const nextIndex = (currentIndex + 1) % slides.length;
                        animateToSlide(nextIndex, 'next');
                    }
                }, AUTO_ADVANCE_DELAY);
            };

            const stopAutoplay = () => {
                if (autoplayInterval) {
                    clearInterval(autoplayInterval);
                    autoplayInterval = null;
                }
            };

            const handleUserInteraction = () => {
                stopAutoplay();
                if (inactivityTimeout) {
                    clearTimeout(inactivityTimeout);
                }
                inactivityTimeout = setTimeout(() => {
                    startAutoplay();
                }, INACTIVITY_DELAY);
            };

            refs.prev?.addEventListener('click', () => {
                handleUserInteraction();
                const nextIndex = (currentIndex - 1 + slides.length) % slides.length;
                animateToSlide(nextIndex, 'prev');
            });

            refs.next?.addEventListener('click', () => {
                handleUserInteraction();
                const nextIndex = (currentIndex + 1) % slides.length;
                animateToSlide(nextIndex, 'next');
            });

            applySlide(slides[currentIndex], currentIndex);
            startAutoplay();
        });

    </script>
</body>

</html>