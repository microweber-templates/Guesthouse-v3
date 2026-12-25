<?php

/*

type: layout
content_type: static
name: Home
position: 1
description: Home

*/

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>The Guesthouse</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap">
    <link rel="stylesheet" href="{{ asset('packages/microweber-css-framework-bootstrap/css/mw-framework.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ template_asset('css/guesthouse.css') }}?v=gh1">
    <link rel="stylesheet" href="{{ template_asset('design-styles/design-vars.css') }}">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mdi/css/materialdesignicons.min.css">
</head>
<body class="Guesthouse">

    <div class="edit gh-topbar" rel="global" field="guesthouse_topbar">
        <div class="container">
            <div class="gh-topbar-inner">
                <div class="gh-topbar-socials">
                    <a href="https://facebook.com/" aria-label="Facebook"><i class="mdi mdi-facebook"></i></a>
                    <a href="https://instagram.com/" aria-label="Instagram"><i class="mdi mdi-instagram"></i></a>
                    <a href="https://twitter.com/" aria-label="Twitter"><i class="mdi mdi-twitter"></i></a>
                </div>
                <div class="gh-topbar-contact">
                    <a class="gh-phone" href="tel:+18005550199"><i class="mdi mdi-phone"></i> +1 800 555 0199</a>
                    <a class="gh-contact-pill" href="#contact">Book now</a>
                </div>
            </div>
        </div>
    </div>

    <header class="edit gh-header" rel="global" field="guesthouse_header">
        <div class="container">
            <div class="gh-header-inner">
                <a class="gh-brand" href="{{ site_url() }}">
                    <span class="gh-brand-mark">G</span>
                    <span>The Guesthouse</span>
                </a>
                <button class="gh-nav-toggle" type="button" aria-label="Menu" aria-expanded="false" aria-controls="gh-nav">
                    <span></span><span></span><span></span>
                </button>
                <nav id="gh-nav" aria-label="Primary">
                    <a href="#top">Home</a>
                    <a href="#rooms">Rooms</a>
                    <a href="#about">About</a>
                    <a href="#journal">Journal</a>
                    <a href="#contact">Contact</a>
                </nav>
            </div>
        </div>
    </header>

    <main id="top">
        <div class="edit main-content" data-layout-container rel="content" field="content">

            <section class="gh-hero" style="background-image:url('{{ template_asset('img/hero.jpg') }}')">
                <div class="gh-hero-copy">
                    <span class="gh-kicker" style="color:#f6c89a">A place to belong</span>
                    <h1>Your home away from home</h1>
                    <p>A boutique guesthouse wrapped in golden light and quiet mountain air. Slow mornings, warm welcomes and rooms made for resting.</p>
                    <a class="gh-btn" href="#rooms">Explore the rooms</a>
                </div>
            </section>

            <section class="gh-section">
                <div class="container">
                    <div class="gh-section-head">
                        <span class="gh-kicker">Why stay with us</span>
                        <h2>Comfort in every detail</h2>
                        <p>Thoughtful touches that turn a simple stay into a story worth telling.</p>
                    </div>
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="gh-feature">
                                <div class="gh-feature-icon"><i class="mdi mdi-bed-king-outline"></i></div>
                                <h3>Restful rooms</h3>
                                <p>Hand-dressed beds, blackout drapes and the kind of silence you only find up here.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="gh-feature">
                                <div class="gh-feature-icon"><i class="mdi mdi-coffee-outline"></i></div>
                                <h3>Slow breakfasts</h3>
                                <p>Fresh pastries, local honey and strong coffee served on the terrace each morning.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="gh-feature">
                                <div class="gh-feature-icon"><i class="mdi mdi-map-marker-radius-outline"></i></div>
                                <h3>Right at the trailhead</h3>
                                <p>Step out of the door and straight onto the ridge walks, vineyards and old stone paths.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="gh-section gh-section-sand" id="about">
                <div class="container">
                    <div class="row align-items-center g-5">
                        <div class="col-lg-6">
                            <div class="gh-split-img">
                                <img src="{{ template_asset('img/he.jpg') }}" alt="A warm welcome at the guesthouse">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="gh-split-copy">
                                <span class="gh-kicker">Our story</span>
                                <h2>A warm welcome, every time</h2>
                                <p>We have spent years turning this old stone house into a place where guests feel instantly at home. Every room tells a little of its history, and every corner is cared for.</p>
                                <ul class="gh-split-list">
                                    <li>Family-run since the very first guest</li>
                                    <li>Locally sourced food and amenities</li>
                                    <li>Concierge who treats you like a friend</li>
                                </ul>
                                <a class="gh-btn gh-btn-outline" href="#journal">Read our journal</a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="gh-section" id="rooms">
                <div class="container">
                    <div class="gh-section-head">
                        <span class="gh-kicker">Where you will sleep</span>
                        <h2>Rooms &amp; suites</h2>
                        <p>Each room is a little different, but all of them share the same quiet view of the hills.</p>
                    </div>
                    <div class="row g-4">
                        <div class="col-md-4">
                            <article class="gh-card">
                                <div class="gh-card-media"><img src="{{ template_asset('img/hero.jpg') }}" alt="Ridge View suite"></div>
                                <div class="gh-card-body">
                                    <h3>Ridge View Suite</h3>
                                    <span class="gh-card-price">from $180 / night</span>
                                    <p>A corner suite with a private balcony framing the valley and a deep soaking tub.</p>
                                    <a class="gh-btn" href="#contact">Check dates</a>
                                </div>
                            </article>
                        </div>
                        <div class="col-md-4">
                            <article class="gh-card">
                                <div class="gh-card-media"><img src="{{ template_asset('img/he.jpg') }}" alt="Garden Room"></div>
                                <div class="gh-card-body">
                                    <h3>Garden Room</h3>
                                    <span class="gh-card-price">from $140 / night</span>
                                    <p>Opening onto the herb garden, perfect for slow mornings with a book and coffee.</p>
                                    <a class="gh-btn" href="#contact">Check dates</a>
                                </div>
                            </article>
                        </div>
                        <div class="col-md-4">
                            <article class="gh-card">
                                <div class="gh-card-media"><img src="{{ template_asset('img/hero.jpg') }}" alt="Loft Studio"></div>
                                <div class="gh-card-body">
                                    <h3>Loft Studio</h3>
                                    <span class="gh-card-price">from $120 / night</span>
                                    <p>Tucked under the eaves with a skylight made for counting stars at night.</p>
                                    <a class="gh-btn" href="#contact">Check dates</a>
                                </div>
                            </article>
                        </div>
                    </div>
                </div>
            </section>

            <section class="gh-cta gh-section" style="background-image:url('{{ template_asset('img/hero.jpg') }}')">
                <div class="gh-cta-inner container">
                    <div class="gh-accent"><i class="mdi mdi-anchor"></i></div>
                    <h2>Stay longer, slow right down</h2>
                    <p>Ask about our midweek retreat rate and let the days unfold at their own pace.</p>
                    <a class="gh-btn" href="#contact">Plan your stay</a>
                </div>
            </section>

            <section class="gh-section gh-section-sand" id="journal">
                <div class="container">
                    <div class="gh-section-head">
                        <span class="gh-kicker">From the guesthouse</span>
                        <h2>Our journal</h2>
                        <p>Seasonal notes, local favourites and stories from the people who stay with us.</p>
                    </div>
                    <module type="posts" template="skin-1" data-count="3"/>
                </div>
            </section>

            <section class="gh-section">
                <div class="container">
                    <div class="gh-quote">
                        <img class="gh-quote-avatar" src="{{ template_asset('img/he.jpg') }}" alt="Guest">
                        <span class="gh-kicker">Guest stories</span>
                        <blockquote>"The warmest welcome we have ever had. We came for two nights and wished we had booked the whole week."</blockquote>
                        <div class="gh-quote-name">Hattie Nelson</div>
                        <div class="gh-quote-role">Stayed in the Ridge View Suite</div>
                    </div>
                </div>
            </section>

            <section class="gh-section gh-section-sand" id="contact">
                <div class="container">
                    <div class="gh-section-head">
                        <span class="gh-kicker">Say hello</span>
                        <h2>Reserve your stay</h2>
                        <p>Tell us your dates and what you are hoping for, and we will take care of the rest.</p>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <module type="contact_form" template="skin-1"/>
                        </div>
                    </div>
                </div>
            </section>

        </div>
    </main>

    <footer class="edit gh-footer" rel="global" field="guesthouse_footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="gh-footer-brand">
                        <span class="gh-brand-mark">G</span>
                        <span>The Guesthouse</span>
                    </div>
                    <p>A boutique mountain guesthouse built for rest, good food and long views over the valley.</p>
                    <div class="gh-footer-socials">
                        <a href="https://facebook.com/" aria-label="Facebook"><i class="mdi mdi-facebook"></i></a>
                        <a href="https://instagram.com/" aria-label="Instagram"><i class="mdi mdi-instagram"></i></a>
                        <a href="https://twitter.com/" aria-label="Twitter"><i class="mdi mdi-twitter"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4>Visit</h4>
                    <p>12 Ridge Lane</p>
                    <p>Hillcrest Valley</p>
                    <p>Open all year round</p>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h4>Explore</h4>
                    <ul>
                        <li><a href="#rooms">Rooms</a></li>
                        <li><a href="#about">About</a></li>
                        <li><a href="#journal">Journal</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4>Get in touch</h4>
                    <p><a href="tel:+18005550199">+1 800 555 0199</a></p>
                    <p><a href="mailto:stay@guesthouse.example">stay@guesthouse.example</a></p>
                    <a class="gh-btn" href="#contact">Book a room</a>
                </div>
            </div>
            <div class="gh-footer-bottom">
                &copy; {{ date('Y') }} The Guesthouse. All rights reserved.
            </div>
        </div>
    </footer>

    <script>
        (function () {
            var toggle = document.querySelector('.gh-nav-toggle');
            var nav = document.getElementById('gh-nav');
            if (!toggle || !nav) return;
            toggle.addEventListener('click', function () {
                var open = nav.classList.toggle('gh-open');
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
            nav.addEventListener('click', function (event) {
                if (event.target.closest('a')) {
                    nav.classList.remove('gh-open');
                    toggle.setAttribute('aria-expanded', 'false');
                }
            });
        })();
    </script>

</body>
</html>
