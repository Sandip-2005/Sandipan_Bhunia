@props(['section' => null, 'settings' => [], 'moduleStyle' => []])

@php
    $layout = $section->layout_variant ?? 'grid-2';
    $wrapperClass = match($layout) {
        'bento' => 'ui-bento-grid',
        'carousel' => 'ui-carousel-row',
        default => 'row g-4',
    };
    $colClass = match($layout) {
        'list' => 'col-12',
        'bento' => '',
        'carousel' => 'ui-carousel-item',
        default => 'col-lg-6',
    };
    $variant = $moduleStyle['card_variant'] ?? 'glass';
    $hover = $moduleStyle['hover_effect'] ?? 'none';
    $borderStyle = $moduleStyle['border_style'] ?? 'solid';
@endphp

<section id="contact" class="py-5 section-animate" @if($section?->inline_styles) style="{{ $section->inline_styles }}" @endif>
    <div class="container" @if($section?->container_style) style="{{ $section->container_style }}" @endif>
        <x-ui.section-header
            :title="$section->title ?? 'Get In Touch'"
            :subtitle="$section->subtitle ?? 'Let\'s discuss your next project'" />

        <div class="{{ $wrapperClass }}">
            <div class="{{ $colClass }}">
                <x-ui.card :variant="$variant" :hover="$hover" :border-style="$borderStyle">
                    <h5 class="fw-bold mb-4" style="color: var(--text-primary);">Contact Information</h5>

                    <div class="d-flex align-items-center mb-3">
                        <div class="me-3">
                            <i class="fas fa-envelope fa-lg" style="color: var(--accent-primary);"></i>
                        </div>
                        <div>
                            <h6 class="mb-1" style="color: var(--text-primary);">Email</h6>
                            <a href="mailto:{{ $settings['email'] ?? 'sandipanbhunia18@gmail.com' }}"
                                class="text-decoration-none"
                                style="color: var(--text-secondary);"
                                onclick="return confirmNavigation(event, 'Open your email app?')">
                                <p class="mb-0" style="color: var(--text-secondary);">{{ $settings['email'] ?? 'sandipanbhunia18@gmail.com' }}</p>
                            </a>
                        </div>
                    </div>

                    <div class="d-flex align-items-center mb-3">
                        <div class="me-3">
                            <i class="fas fa-phone fa-lg text-success"></i>
                        </div>
                        <div>
                            <h6 class="mb-1" style="color: var(--text-primary);">Phone</h6>
                            <a href="tel:{{ $settings['phone'] ?? '+918972966158' }}"
                                class="text-decoration-none"
                                style="color: var(--text-secondary);"
                                onclick="return confirmNavigation(event, 'Open dialer to call?')">
                                <p class="mb-0" style="color: var(--text-secondary);">{{ $settings['phone'] ?? '+91 8972966158' }}</p>
                            </a>
                        </div>
                    </div>

                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <i class="fas fa-map-marker-alt fa-lg text-warning"></i>
                        </div>
                        <div>
                            <h6 class="mb-1" style="color: var(--text-primary);">Location</h6>
                            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($settings['location'] ?? 'Purba Medinipur, West Bengal, India') }}"
                                target="_blank" rel="noopener noreferrer" class="text-decoration-none"
                                style="color: var(--text-secondary);"
                                onclick="return confirmNavigation(event, 'Open location in maps?')">
                                <p class="mb-0" style="color: var(--text-secondary);">{{ $settings['location'] ?? 'Purba Medinipur, West Bengal' }}</p>
                            </a>
                        </div>
                    </div>
                </x-ui.card>
            </div>

            <div class="{{ $layout === 'bento' ? 'bento-span-2' : $colClass }}">
                <x-ui.card :variant="$variant" :hover="$hover" :border-style="$borderStyle">
                    <form onsubmit="handleContact(event)">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" style="color: var(--text-primary);">Name</label>
                            <input type="text" name="name" class="form-control bg-transparent border-secondary" style="color: var(--text-primary);" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" style="color: var(--text-primary);">Email</label>
                            <input type="email" name="email" class="form-control bg-transparent border-secondary" style="color: var(--text-primary);" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" style="color: var(--text-primary);">Subject</label>
                            <input type="text" name="subject" class="form-control bg-transparent border-secondary" style="color: var(--text-primary);" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label" style="color: var(--text-primary);">Message</label>
                            <textarea name="message" rows="5" class="form-control bg-transparent border-secondary" style="color: var(--text-primary);" required></textarea>
                        </div>

                        <x-ui.button type="submit" class="w-100">
                            <i class="fas fa-paper-plane me-2"></i>Send Message
                        </x-ui.button>
                    </form>
                </x-ui.card>
            </div>
        </div>
    </div>
</section>
