<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SPTRDITZ — CONTACT</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body data-bg-theme="{{ $backgroundTheme ?? 'abstract-shader' }}">

    {{-- SHARED NAVBAR --}}
@include('components.navbar')

    <!-- CONTACT PAGE -->
    <main class="contact-page">

        <!-- CONTACT HEADER -->
        <section class="contact-page-header">

            <div class="contact-page-label">
                <span>05</span>
                <span>CONTACT</span>
            </div>

            <div class="contact-page-heading">

                <div>

                    <p class="contact-page-eyebrow">
                        GET IN TOUCH
                    </p>

                    <h1>
                        LET'S TALK.
                    </h1>

                </div>

                <div class="contact-page-intro">

                    <p>
                        Have a question, collaboration idea, or simply want
                        to connect with SPTRDITZ? Send us a message.
                    </p>

                </div>

            </div>

        </section>


        <!-- CONTACT CONTENT -->
        <section class="contact-page-content">

            <div class="contact-page-grid">

                <!-- CONTACT INFORMATION -->
                <div class="contact-page-info">

                    <div class="contact-info-heading">

                        <span>CONTACT</span>

                        <div class="contact-info-line"></div>

                    </div>

                    <h2>
                        CONNECT<br>
                        WITH US.
                    </h2>

                    <p class="contact-info-description">
                        For questions, collaborations, or general inquiries,
                        feel free to reach out through any of the channels below.
                    </p>


                    @php
                        $waNumber = preg_replace('/\D+/', '', (string) config('services.whatsapp.owner_number', '6281234567890')) ?: '6281234567890';
                        $contactEmail = (string) config('services.contact.email', 'info@sptrditz.com');
                        $igHandle = (string) config('services.instagram.handle', '@sptrditz');
                        $igUrl = (string) config('services.instagram.url', 'https://www.instagram.com/sptrditz/');
                    @endphp

                    <div class="contact-details">

                        <div class="contact-detail-item">

                            <span class="contact-detail-label">
                                WHATSAPP
                            </span>

                            <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer">
                                +{{ $waNumber }}
                            </a>

                        </div>


                        <div class="contact-detail-item">

                            <span class="contact-detail-label">
                                EMAIL
                            </span>

                            <a href="mailto:{{ $contactEmail }}">
                                {{ $contactEmail }}
                            </a>

                        </div>


                        <div class="contact-detail-item">

                            <span class="contact-detail-label">
                                INSTAGRAM
                            </span>

                            <a href="{{ $igUrl }}" target="_blank" rel="noopener noreferrer">
                                {{ $igHandle }}
                            </a>

                        </div>


                        <div class="contact-detail-item">

                            <span class="contact-detail-label">
                                TIKTOK
                            </span>

                            <span>
                                {{ $igHandle }}
                            </span>

                        </div>

                    </div>

                </div>


                <!-- CONTACT FORM -->
                <div class="contact-page-form">

                    <div class="contact-form-heading">
                        <span>MESSAGE</span>
                    </div>

                    @if (session('contact_success'))
                        <div class="contact-alert contact-alert--success" role="status" style="margin-bottom: 20px; padding: 14px 16px; border: 1px solid rgba(74, 222, 128, 0.45); background: rgba(20, 83, 45, 0.25); color: #dcfce7; font-size: 13px; line-height: 1.55;">
                            <p style="margin: 0;">{{ session('contact_success') }}</p>
                            @if (session('contact_whatsapp_url'))
                                <a
                                    href="{{ session('contact_whatsapp_url') }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    style="display: inline-block; margin-top: 10px; color: #86efac; text-decoration: underline; font-weight: 600;"
                                >
                                    Lanjutkan via WhatsApp →
                                </a>
                            @endif
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="contact-alert contact-alert--error" role="alert" style="margin-bottom: 20px; padding: 14px 16px; border: 1px solid rgba(248, 113, 113, 0.45); background: rgba(127, 29, 29, 0.28); color: #fecaca; font-size: 13px; line-height: 1.55;">
                            <ul style="margin: 0; padding-left: 18px;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}" novalidate>
                        @csrf

                        {{-- Anti-spam honeypot field (hidden from real users) --}}
                        <div style="position: absolute; left: -9999px; width: 1px; height: 1px; overflow: hidden;" aria-hidden="true">
                            <label for="website">Website</label>
                            <input type="text" id="website" name="website" value="" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="contact-form-field">

                            <label for="name">
                                NAME
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Your name"
                                maxlength="120"
                                required
                            >

                        </div>


                        <div class="contact-form-field">

                            <label for="email">
                                EMAIL
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="Your email"
                                maxlength="160"
                                required
                            >

                        </div>


                        <div class="contact-form-field">

                            <label for="subject">
                                SUBJECT
                            </label>

                            <input
                                type="text"
                                id="subject"
                                name="subject"
                                value="{{ old('subject') }}"
                                placeholder="Subject"
                                maxlength="160"
                                required
                            >

                        </div>


                        <div class="contact-form-field">

                            <label for="message">
                                MESSAGE
                            </label>

                            <textarea
                                id="message"
                                name="message"
                                rows="7"
                                maxlength="2000"
                                placeholder="Write your message..."
                                required
                            >{{ old('message') }}</textarea>

                        </div>


                        <button
                            type="submit"
                            class="contact-submit"
                        >
                            SEND MESSAGE
                        </button>

                    </form>

                </div>

            </div>

        </section>


        <!-- CTA -->
        <section class="cta-section">

            <div class="cta-content">

                <p class="cta-label">
                    SPTRDITZ COLLECTION
                </p>

                <h2>
                    FIND YOUR OWN<br>
                    EXPRESSION.
                </h2>

                <a
                    href="/collection"
                    class="cta-button"
                >
                    VIEW COLLECTION
                </a>

            </div>

        </section>

    </main>


    <!-- FOOTER -->
    <footer class="footer">

        <div class="footer-top">

            <!-- FOOTER BRAND -->
            <div class="footer-brand">

                <img
                    src="{{ asset('assets/images/logo-sptrditz.png') }}"
                    alt="SPTRDITZ"
                >

                <p>
                    Modern clothing designed for a new generation.
                </p>

            </div>


            <!-- FOOTER NAVIGATION -->
            <div class="footer-column">

                <span class="footer-title">
                    NAVIGATION
                </span>

                <a href="/">
                    Home
                </a>

                <a href="/shop">
                    Shop
                </a>

                <a href="/collection">
                    Collection
                </a>

                <a href="/about">
                    About
                </a>

                <a href="/contact">
                    Contact
                </a>

            </div>


            <!-- FOOTER SOCIAL -->
            <div class="footer-column">

                <span class="footer-title">
                    SOCIAL
                </span>

                <span>
                    Instagram
                </span>

                <span>
                    TikTok
                </span>

            </div>


            <!-- FOOTER CONTACT -->
            <div class="footer-column">

                <span class="footer-title">
                    CONTACT
                </span>

                <span>
                    WhatsApp
                </span>

                <a href="mailto:info@sptrditz.com">
                    Email
                </a>

            </div>

        </div>


        <div class="footer-bottom">

    <span>
        © 2026 SPTRDITZ
    </span>

    <span>
        ALL RIGHTS RESERVED
    </span>

</div>

    </footer>


    

</body>

</html>
