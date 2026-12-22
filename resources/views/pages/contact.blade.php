@extends('layout')

@section('title', 'Contact - ' . ($settings['site_title'] ?? 'Sandipan Bhunia'))
@section('description', 'Get in touch with Sandipan Bhunia for Full-Stack Laravel web development, backend APIs, database design, or QA collaboration.')

@section('content')
    @php
        $modStyle = $themeService?->getModuleStyle('contact') ?? [];
        $variant = $modStyle['card_variant'] ?? 'glass';
        $borderStyle = $modStyle['border_style'] ?? 'solid';
    @endphp

    <section class="py-5" style="margin-top: 1.5rem;">
        <div class="container">
            <x-ui.section-header
                title="Get In Touch"
                subtitle="Open to full-stack web development, Laravel applications, and QA collaborations"
                icon="📬" />

            <div class="row g-4">
                <div class="col-lg-5">
                    <x-ui.card :variant="$variant" hover="none" :border-style="$borderStyle" class="mb-4">
                        <h4 class="fw-bold mb-4" style="color: var(--text-primary);">Direct Contact</h4>

                        <div class="d-flex align-items-center mb-4">
                            <i class="fas fa-envelope fa-lg me-3" style="color: var(--accent-primary);"></i>
                            <div>
                                <div class="small" style="color: var(--text-muted);">Email</div>
                                <a href="mailto:{{ $settings['email'] ?? 'sandipanbhunia18@gmail.com' }}" class="text-decoration-none fw-semibold" style="color: var(--text-primary);">
                                    {{ $settings['email'] ?? 'sandipanbhunia18@gmail.com' }}
                                </a>
                            </div>
                        </div>

                        <div class="d-flex align-items-center mb-4">
                            <i class="fas fa-phone fa-lg text-success me-3"></i>
                            <div>
                                <div class="small" style="color: var(--text-muted);">Phone</div>
                                <a href="tel:{{ $settings['phone'] ?? '+918972966158' }}" class="text-decoration-none fw-semibold" style="color: var(--text-primary);">
                                    {{ $settings['phone'] ?? '+91 8972966158' }}
                                </a>
                            </div>
                        </div>

                        <div class="d-flex align-items-center mb-4">
                            <i class="fas fa-map-marker-alt fa-lg text-warning me-3"></i>
                            <div>
                                <div class="small" style="color: var(--text-muted);">Location</div>
                                <span style="color: var(--text-primary);">{{ $settings['location'] ?? 'Chaltatalya, Khejuri, Purba Medinipur, 721431' }}</span>
                            </div>
                        </div>

                        <div class="d-flex gap-3 pt-3" style="border-top: 1px solid var(--border-color);">
                            <x-ui.button href="{{ $settings['github'] ?? 'https://github.com/Sandip-2005' }}" target="_blank" variant="outline">
                                <i class="fab fa-github me-2"></i>GitHub
                            </x-ui.button>
                            <x-ui.button href="{{ $settings['linkedin'] ?? 'https://linkedin.com/in/sandipan-bhunia/' }}" target="_blank" variant="outline">
                                <i class="fab fa-linkedin me-2"></i>LinkedIn
                            </x-ui.button>
                        </div>
                    </x-ui.card>
                </div>

                <div class="col-lg-7">
                    <x-ui.card :variant="$variant" hover="none" :border-style="$borderStyle">
                        <h4 class="fw-bold mb-4" style="color: var(--text-primary);">Send a Message</h4>
                        <form onsubmit="handleContact(event)">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" style="color: var(--text-primary);">Name</label>
                                    <input type="text" name="name" class="form-control bg-transparent border-secondary" style="color: var(--text-primary);" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" style="color: var(--text-primary);">Email</label>
                                    <input type="email" name="email" class="form-control bg-transparent border-secondary" style="color: var(--text-primary);" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label" style="color: var(--text-primary);">Subject</label>
                                    <input type="text" name="subject" class="form-control bg-transparent border-secondary" style="color: var(--text-primary);" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label" style="color: var(--text-primary);">Message</label>
                                    <textarea name="message" rows="6" class="form-control bg-transparent border-secondary" style="color: var(--text-primary);" required></textarea>
                                </div>
                                <div class="col-12">
                                    <x-ui.button type="submit" class="w-100">
                                        <i class="fas fa-paper-plane me-2"></i>Send Message
                                    </x-ui.button>
                                </div>
                            </div>
                        </form>
                    </x-ui.card>
                </div>
            </div>
        </div>
    </section>
@endsection
