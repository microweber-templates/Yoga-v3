<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Yoga Studio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ template_asset('css/yoga.css') }}">
</head>
<body class="Yoga">
    <header class="bar">
        <div class="top-strip">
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
                <p>138 Khan Asparuh, Sofia</p>
                <p>Opening: 8:00 - 22:00</p>
            </div>
        </section>

        <section class="section" id="practices">
            <div class="wrap">
                <h2>Yoga styles</h2>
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

        <section class="section">
            <div class="wrap harmony">
                <img src="{{ template_asset('img/content/yoga-group-classjpg.jpg') }}" alt="Group yoga practice">
                <div>
                    <h2>Practicing yoga is the best way to be in harmony with yourself and feel good.</h2>
                    <p>The useful things that yoga teaches you are proper breathing and meditation.</p>
                    <p>Practicing yoga you will learn how to balance the energy in your body, which will bring you health and good shape.</p>
                </div>
            </div>
        </section>

        <section class="section" id="teachers">
            <div class="wrap">
                <h2>Meet our teachers</h2>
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
                <h2>The studio</h2>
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
                <h2>What are our rates</h2>
                <p class="lead">The price of the trainings includes natural tea and scented candles. One lesson lasts 90 minutes</p>
                <div class="rates">
                    <article>
                        <h3>Get 1 lesson</h3>
                        <strong>€15</strong>
                        <p>For all our pratcices</p>
                    </article>
                    <article>
                        <h3>Get 8 lessons</h3>
                        <strong>€100</strong>
                        <p>Valid for three months</p>
                    </article>
                    <article>
                        <h3>Unlimited month</h3>
                        <strong>€300</strong>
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

        <section class="section" id="contacts">
            <div class="wrap">
                <h2>Contact Us</h2>
                <p class="lead">We’re here to help and answer any question you might have.</p>
                <div class="contact-grid">
                    <div>
                        <p>138 Khan Asparuh, Sofia</p>
                        <p>Opening: 8:00 - 22:00</p>
                        <p><a class="phone" href="tel:0888888888">0888 888 888</a></p>
                    </div>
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
        <a class="wordmark" href="#top">Yoga Studio</a>
        <div class="foot-links">
            <a href="#practices">Practices</a>
            <a href="#teachers">Teachers</a>
            <a href="#pricing">Pricing</a>
            <a href="#contacts">Contacts</a>
        </div>
        <p>© All Rights Reserved.</p>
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
    </script>
</body>
</html>
