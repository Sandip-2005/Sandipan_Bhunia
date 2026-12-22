@props(['section' => null, 'settings' => [], 'publicCvs' => collect()])

<section id="home" class="d-flex align-items-center" @if($section?->inline_styles) style="{{ $section->inline_styles }}" @endif>
    <div class="floating-elements">
        <div class="floating-element" style="top: 10%; left: 10%; animation-delay: 0s;">
            <i class="fas fa-code" style="color: var(--accent-primary); font-size: 2rem; opacity: 0.3;"></i>
        </div>
        <div class="floating-element" style="top: 20%; right: 15%; animation-delay: 2s;">
            <i class="fas fa-laptop-code" style="color: var(--accent-secondary); font-size: 1.5rem; opacity: 0.3;"></i>
        </div>
        <div class="floating-element" style="bottom: 30%; left: 5%; animation-delay: 4s;">
            <i class="fas fa-database" style="color: var(--accent-color, var(--accent-primary)); font-size: 1.8rem; opacity: 0.3;"></i>
        </div>
        <div class="floating-element" style="bottom: 15%; right: 10%; animation-delay: 1s;">
            <i class="fas fa-bug" style="color: var(--warning-color, var(--accent-secondary)); font-size: 1.6rem; opacity: 0.3;"></i>
        </div>
    </div>

    <div class="container" @if($section?->container_style) style="{{ $section->container_style }}" @endif>
        <div class="row align-items-center g-3">
            <div class="col-lg-6 mb-3 mb-lg-0 order-2 order-lg-1">
                <div class="animate-fadeInUp">
                    <div class="hero-name-block mb-3">
                        <div class="hero-greeting">
                            <span class="hero-greeting-line"></span>
                            <span class="hero-greeting-text">Hello, World! 👋</span>
                        </div>
                        <h1 class="hero-identity" style="font-family: var(--font-heading);">
                            <span class="hero-im">I'm</span>
                            <span class="hero-firstname">Sandipan</span>
                            <span class="hero-lastname-wrapper">
                                <span class="hero-lastname">Bhunia</span>
                                <span class="hero-lastname-glow">Bhunia</span>
                            </span>
                        </h1>
                    </div>

                    <h2 class="h3 mb-3 hero-subtitle" style="color: var(--text-secondary);">
                        {{ $settings['hero_subtitle'] ?? 'Full Stack Developer & QA Engineer' }}
                    </h2>
                    <p class="lead mb-4" style="color: var(--text-muted);">
                        {{ $settings['hero_description'] ?? 'Passionate about building dynamic web applications, real-time billing systems, and secure dashboards.' }}
                    </p>

                    <div class="d-flex flex-column flex-sm-row gap-2 mb-3">
                        <x-ui.button href="#projects" variant="primary">
                            <i class="fas fa-eye me-2"></i>View My Work
                        </x-ui.button>
                        <x-ui.button href="#contact" variant="outline">
                            <i class="fas fa-envelope me-2"></i>Get In Touch
                        </x-ui.button>
                    </div>

                    @if(isset($publicCvs) && $publicCvs->count() > 0)
                        <div class="cv-section">
                            <h6 class="mb-2 fw-semibold" style="color: var(--text-secondary);">
                                <i class="fas fa-file-pdf me-2 text-danger"></i>Download My Resume
                            </h6>
                            @foreach($publicCvs as $cv)
                                <div class="d-flex flex-column flex-sm-row gap-2 mb-2">
                                    <a href="{{ $cv->download_url }}" class="btn-cv-download flex-fill" target="_blank" title="Download {{ $cv->label }}">
                                        <i class="fas fa-download me-2"></i>Download {{ $cv->label }}
                                    </a>
                                    <button onclick="viewCV('{{ $cv->id }}', '{{ addslashes($cv->label) }}', '{{ $cv->embed_url }}', '{{ $cv->download_url }}')"
                                        class="btn-cv-view flex-fill" title="View {{ $cv->label }}">
                                        <i class="fas fa-eye me-2"></i>Preview {{ $cv->label }}
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-lg-6 text-center order-1 order-lg-2 mb-4 mb-lg-0">
                <div class="animate-float">
                    <div class="position-relative d-inline-block">
                        @if(isset($settings['profile_photo']) && $settings['profile_photo'])
                            <div class="position-relative" id="profilePhotoContainer">
                                <img src="{{ asset($settings['profile_photo']) }}?v={{ time() }}"
                                    alt="Sandipan Bhunia"
                                    class="shadow-lg profile-image"
                                    style="width: 320px; height: 320px; object-fit: cover; border-radius: 50%;"
                                    id="profilePhoto"
                                    onload="this.style.opacity='1'; document.getElementById('profilePhotoLoader').style.display='none';"
                                    onerror="this.src='{{ asset('images/default-avatar.svg') }}'; this.style.opacity='1'; document.getElementById('profilePhotoLoader').style.display='none';">
                                <div id="profilePhotoLoader" class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center bg-light rounded-circle" style="width: 320px; height: 320px; z-index: 10;">
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </div>
                                <div class="position-absolute bottom-0 end-0 rounded-circle p-3 shadow profile-badge" style="z-index: 11; background: var(--accent-primary);">
                                    <i class="fas fa-code text-white fa-2x"></i>
                                </div>
                            </div>
                        @else
                            <div class="position-relative">
                                <img src="{{ asset('images/default-avatar.svg') }}"
                                    alt="Sandipan Bhunia - Full Stack Developer"
                                    class="shadow-lg profile-image"
                                    style="width: 320px; height: 320px; object-fit: cover; border-radius: 50%;">
                                <div class="position-absolute bottom-0 end-0 rounded-circle p-3 shadow profile-badge" style="background: var(--accent-primary);">
                                    <i class="fas fa-code text-white fa-2x"></i>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
