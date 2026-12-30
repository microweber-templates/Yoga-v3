<?php
/*
type: layout
content_type: static
name: Inner page
position: 2
description: Inner page with site header & footer
*/
?>
@extends('templates.base::layouts.master')

@section('head')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/css/fonts/materialdesignicons/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="{{ template_asset('css/yoga.css') }}?v=yoga9">
    <style>
        .inner-main{padding:160px 0 80px}
        .inner-main .wrap{max-width:1180px;margin:0 auto;padding:0 24px}
        .inner-main .page-heading{margin:0 0 32px}
    </style>
@endsection

@section('content')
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
            <a class="wordmark" href="{{ site_url() }}">Yoga Studio</a>
            <button class="nav-toggle" type="button" aria-label="Menu" aria-expanded="false" aria-controls="site-nav"><span></span><span></span><span></span></button>
            <nav class="nav" id="site-nav" aria-label="Primary">
                <a href="{{ site_url() }}#practices">Practices</a>
                <a href="{{ site_url() }}#teachers">Teachers</a>
                <a href="{{ site_url() }}#pricing">Pricing</a>
                <a href="{{ site_url('blog') }}">Blog</a>
                <a href="{{ site_url() }}#contacts">Contacts</a>
            </nav>
        </div>
    </header>

    <main class="inner-main" id="top">
        <div class="wrap">
            <div class="edit main-content" data-layout-container rel="content" field="content">
                <module type="layouts" template="clean"/>
            </div>
        </div>
    </main>

    <footer class="site-footer">
        <div class="foot-inner">
            <div class="foot-top">
                <a class="wordmark" href="{{ site_url() }}">Yoga Studio</a>
                <form class="foot-news" action="{{ site_url() }}">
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
                    <a href="{{ site_url() }}#practices">Practices</a>
                    <a href="{{ site_url() }}#teachers">Teachers</a>
                    <a href="{{ site_url() }}#pricing">Pricing</a>
                    <a href="{{ site_url('blog') }}">Blog</a>
                    <a href="{{ site_url() }}#contacts">Contacts</a>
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
        (function () {
            var toggle = document.querySelector('.nav-toggle');
            if (toggle) {
                toggle.addEventListener('click', function () {
                    var nav = document.getElementById('site-nav');
                    var open = nav.classList.toggle('open');
                    this.setAttribute('aria-expanded', open ? 'true' : 'false');
                });
            }
        })();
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
        })();
    </script>
@endsection
