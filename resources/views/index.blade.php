<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Yoga Studio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/css/fonts/materialdesignicons/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="{{ template_asset('css/yoga.css') }}?v=yoga9">
</head>
<body class="Yoga">
    <header class="bar">
        <div class="top-strip">
            <div class="socials">
                <a class="soc" href="https://facebook.com/" target="_blank" rel="noopener" aria-label="Facebook"><svg viewBox="0 0 20 23" width="20" height="23" aria-hidden="true"><path fill="currentColor" d="M12.2 23V12.5h3.2l.5-3.6h-3.7V6.6c0-1 .3-1.7 1.8-1.7H16V1.6C15.7 1.6 14.6 1.5 13.3 1.5c-2.7 0-4.5 1.6-4.5 4.6v2.8H5.5v3.6H8.8V23h3.4z"/></svg></a>
                <a class="soc" href="https://twitter.com/" target="_blank" rel="noopener" aria-label="Twitter"><svg viewBox="0 0 20 23" width="20" height="23" aria-hidden="true"><path fill="currentColor" d="M19 4.4c-.7.3-1.4.5-2.2.6.8-.5 1.4-1.2 1.7-2.1-.7.4-1.6.8-2.4.9A3.7 3.7 0 0 0 9.6 7c0 .3 0 .6.1.8-3.1-.2-5.8-1.6-7.7-3.9-.3.6-.5 1.2-.5 1.9 0 1.3.7 2.4 1.7 3.1-.6 0-1.2-.2-1.7-.5v.1c0 1.8 1.3 3.3 3 3.6-.3.1-.7.1-1 .1-.3 0-.5 0-.7-.1.5 1.5 1.9 2.6 3.6 2.6A7.5 7.5 0 0 1 1 16.7 10.5 10.5 0 0 0 6.7 18c6.8 0 10.5-5.6 10.5-10.5v-.5c.7-.5 1.3-1.1 1.8-1.8z"/></svg></a>
                <a class="soc" href="https://linkedin.com/" target="_blank" rel="noopener" aria-label="LinkedIn"><svg viewBox="0 0 20 23" width="20" height="23" aria-hidden="true"><path fill="currentColor" d="M2.2 8h3.4v13H2.2V8zM3.9 2C2.6 2 1.6 3 1.6 4.3S2.6 6.6 3.9 6.6 6.2 5.6 6.2 4.3 5.2 2 3.9 2zM8 8h3.3v1.8h.1c.5-.9 1.6-1.9 3.3-1.9 3.5 0 4.2 2.3 4.2 5.3V21H15.5v-6.3c0-1.5 0-3.4-2.1-3.4s-2.4 1.6-2.4 3.3V21H8V8z"/></svg></a>
            </div>
            <a class="phone" href="tel:0888888888">0888 888 888</a>
        </div>
        <div class="main-bar wrap">
            <a class="wordmark" href="#top">Yoga Studio</a>
            <button class="nav-toggle" type="button" aria-label="Menu" aria-expanded="false" aria-controls="site-nav"><span></span><span></span><span></span></button>
            <nav class="nav" id="site-nav" aria-label="Primary">
                <a href="#practices">Practices</a>
                <a href="#teachers">Teachers</a>
                <a href="#pricing">Pricing</a>
                <a href="#contacts">Contacts</a>
            </nav>
        </div>
    </header>

    <main id="top">
        <section class="hero" aria-label="Yoga Studio">
            <img class="hero-photo" src="{{ template_asset('img/content/yoga-template-headerjpg.jpg') }}" alt="Person in a yoga pose at sunset">
            <div class="hero-copy">
                <img class="lotus" src="{{ template_asset('img/content/lotos-yoga-logo-full-optmzpng.png') }}" alt="Lotus">
                <h1>Connect with your body and feel the energy of your mind</h1>
                <p class="hero-meta">138 Khan Asparuh, Sofia Opening: 8:00 - 22:00</p>
            </div>
        </section>

        <section class="section" id="practices">
            <div class="wrap">
                <h2 class="h-styles">Yoga styles</h2>
                <p class="lead">We practice the most common styles of yoga that help achieve peace and harmony within your body and mind</p>
                <div class="styles">
                    <article>
                        <img src="{{ template_asset('img/content/yoga-template-about-3jpg.jpg') }}" alt="Hatha Yoga">
                        <h3>Hatha Yoga</h3>
                        <p>Haṭha yoga is a branch of yoga. The Sanskrit word हठ haṭha literally means "force" and thus alludes to a system of physical techniques.</p>
                    </article>
                    <article>
                        <img src="{{ template_asset('img/content/yoga-template-about-2jpg.jpg') }}" alt="Fly Yoga">
                        <h3>Fly Yoga</h3>
                        <p>Yoga Fly is a system of useful and effective exercises that have a beneficial effect on the whole body.</p>
                    </article>
                    <article>
                        <img src="{{ template_asset('img/content/yoga-template-about-1jpg.jpg') }}" alt="Kundalini Yoga">
                        <h3>Kundalini Yoga</h3>
                        <p>Kundalini yoga is a form of yoga that involves chanting, singing, breathing exercises, and repetitive poses.</p>
                    </article>
                    <article>
                        <img src="{{ template_asset('img/content/yoga-template-about-4jpg.jpg') }}" alt="Ashtanga Yoga">
                        <h3>Ashtanga Yoga</h3>
                        <p>Ashtanga Vinyasa Yoga students are expected to memorize a sequence and to practice in the same room as others without being led by the teacher.</p>
                    </article>
                    <article>
                        <img src="{{ template_asset('img/content/beautiful-girl-is-engaged-yoga-studio-5jpg.jpg') }}" alt="Grapling Yoga">
                        <h3>Grapling Yoga</h3>
                        <p>Grapling Vinyasa Yoga students are expected to memorize a sequence and to practice in the same room as others without being led by the teacher.</p>
                    </article>
                    <article>
                        <img src="{{ template_asset('img/content/yoga-group-circlejpg.jpg') }}" alt="Group Yoga">
                        <h3>Group Yoga</h3>
                        <p>Group Yoga students are expected to memorize a sequence and to practice in the same room as others without being led by the teacher.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="harmony-band" aria-label="Harmony">
            <img src="{{ template_asset('img/content/yoga-group-classjpg.jpg') }}" alt="Group yoga practice">
            <div class="harmony-copy">
                <h2 class="h-harmony">Practicing yoga is the best way to be in harmony with yourself and feel good.</h2>
                <p>The useful things that yoga teaches you are proper breathing and meditation.</p>
                <p>Practicing yoga you will learn how to balance the energy in your body, which will bring you health and good shape.</p>
            </div>
        </section>

        <section class="section" id="teachers">
            <div class="wrap">
                <h2 class="h-teachers">Meet our teachers</h2>
                <p class="lead">Each of our teachers has at least 5 years of personal yoga practice and 3 years of teaching</p>
                <div class="teachers">
                    <article>
                        <img src="{{ template_asset('img/content/content-6-3jpg.jpg') }}" alt="Matra Bush">
                        <h3>Matra Bush</h3>
                        <p class="style-name">Ashtanga Yoga</p>
                    </article>
                    <article>
                        <img src="{{ template_asset('img/content/yoga-template-team-1jpg.jpg') }}" alt="Julia Roberts">
                        <h3>Julia Roberts</h3>
                        <p class="style-name">Kundalini Yoga</p>
                    </article>
                    <article>
                        <img src="{{ template_asset('img/content/yoga-template-team-2jpg.jpg') }}" alt="Mary Lott">
                        <h3>Mary Lott</h3>
                        <p class="style-name">Fly Yoga</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="section" id="studio">
            <div class="wrap">
                <h2 class="h-studio">The studio</h2>
                <p class="lead">Styled and comfortable interiors of our studio are perfectly comfortable for practicing at any time</p>
                <div class="studio">
                    <img src="{{ template_asset('img/content/ralph-ravi-kayden-3jztlhbpruo-unsplashjpg.jpg') }}" alt="Studio interior">
                    <img src="{{ template_asset('img/content/ralph-ravi-kayden-bqmgewddu1q-unsplash-1jpg.jpg') }}" alt="Studio interior">
                    <img src="{{ template_asset('img/content/ralph-ravi-kayden-gnmuqw5aga8-unsplashjpg.jpg') }}" alt="Studio interior">
                </div>
            </div>
        </section>

        <section class="section" id="pricing">
            <div class="wrap">
                <h2 class="h-rates">What are our rates</h2>
                <p class="lead">The price of the trainings includes natural tea and scented candles. One lesson lasts 90 minutes</p>
                <div class="rates">
                    <article>
                        <h3>Get 1 lesson</h3>
                        <strong><span>€</span>15</strong>
                        <p>For all our pratcices</p>
                    </article>
                    <article>
                        <h3>Get 8 lessons</h3>
                        <strong><span>€</span>100</strong>
                        <p>Valid for three months</p>
                    </article>
                    <article>
                        <h3>Unlimited month</h3>
                        <strong><span>€</span>300</strong>
                        <p>Limitless</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="wrap">
                <h2>Our Classes</h2>
                <p class="lead">Group trainings are held both in the gym and outdoors, in interesting places with nice people and professional instructors.</p>
                <div class="classes">
                    <img src="{{ template_asset('img/content/yoga-group-trainer-1jpg.jpg') }}" alt="Outdoor class">
                    <img src="{{ template_asset('img/content/yoga-group-classes-inside-gymjpg.jpg') }}" alt="Gym class">
                    <img src="{{ template_asset('img/content/yoga-group-circlejpg.jpg') }}" alt="Circle class">
                </div>
            </div>
        </section>

        <section class="section contact-band" id="contacts">
            <img class="contact-map" alt="Map of One Infinite Loop, Cupertino" src="{{ template_asset('img/map-cupertino.jpg') }}">
            <div class="wrap contact-copy">
                <div class="contact-card">
                    <h2>Contact Us</h2>
                    <p class="lead">We’re here to help and answer any question you might have.</p>
                    <p>138 Khan Asparuh, Sofia</p>
                    <p>Opening: 8:00 - 22:00</p>
                    <p><a class="phone" href="tel:0888888888">0888 888 888</a></p>
                    <form action="#contacts">
                        <input name="name" type="text" placeholder="Your Name" required>
                        <input name="phone" type="tel" placeholder="Phone">
                        <input name="email" type="email" placeholder="Email" required>
                        <textarea name="message" placeholder="Message"></textarea>
                        <button class="send" type="submit">Send Message</button>
                        <p class="sent" id="sent">Your Email was sent successfully</p>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="foot-inner">
            <div class="foot-top">
                <a class="wordmark" href="#top">Yoga Studio</a>
                <form class="foot-news" action="#top">
                    <input name="email" type="email" placeholder="Newsletter" aria-label="Newsletter">
                    <button type="submit">Join</button>
                </form>
            </div>
            <div class="foot-mid">
                <div class="foot-cms">
                    <h2 class="cms-heading">Website Builder and CMS</h2>
                    <p class="builder">Microweber is a website builder and content management system of new generation.</p>
                </div>
                <div class="foot-links">
                    <a href="#practices">Practices</a>
                    <a href="#teachers">Teachers</a>
                    <a href="#pricing">Pricing</a>
                    <a href="#contacts">Contacts</a>
                </div>
                <div class="foot-socials">
                    <a href="https://facebook.com/" target="_blank" rel="noopener" aria-label="Facebook"><i class="mdi mdi-facebook mdi-36px" aria-hidden="true"></i></a>
                    <a href="https://twitter.com/" target="_blank" rel="noopener" aria-label="Twitter"><i class="mdi mdi-twitter mdi-36px" aria-hidden="true"></i></a>
                    <a href="https://linkedin.com/" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="mdi mdi-linkedin mdi-36px" aria-hidden="true"></i></a>
                </div>
            </div>
            <p class="copy">© All Rights Reserved.</p>
        </div>
    </footer>
    <script>
        document.querySelector('.nav-toggle').addEventListener('click', function () {
            var nav = document.getElementById('site-nav');
            var open = nav.classList.toggle('open');
            this.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        document.querySelector('#contacts form').addEventListener('submit', function (event) {
            event.preventDefault();
            document.getElementById('sent').style.display = 'block';
        });
        document.querySelector('.foot-news').addEventListener('submit', function (event) {
            event.preventDefault();
        });
    </script>
<script>
/* mw-menu-close */
(function () {
    var root = document.querySelector('.bar');
    var btn = document.querySelector('.nav-toggle');
    var nav = document.querySelector('#site-nav');
    if (!root || !nav) return;
    function isOpen() { return nav.classList.contains('open'); }
    function closeMenu() {
        nav.classList.remove('open');
        if (btn) {
            btn.setAttribute('aria-expanded', 'false');
            btn.setAttribute('aria-label', 'Menu');
        }
    }
    root.addEventListener('click', function (event) {
        if (event.target.closest('a')) closeMenu();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeMenu();
    });
    document.addEventListener('click', function (event) {
        if (!isOpen()) return;
        if (root.contains(event.target)) return;
        closeMenu();
    });
    if (btn) {
        btn.addEventListener('click', function () {
            var open = isOpen();
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            btn.setAttribute('aria-label', open ? 'Close menu' : 'Menu');
        });
    }
})();
</script>

</body>
</html>
