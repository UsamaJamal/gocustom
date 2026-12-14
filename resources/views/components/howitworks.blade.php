<style>
    .how-it-works-section {
        background-color: #0A2240;
        padding: 2.5rem 1.25rem 2.8125rem;
        font-family: 'DM Sans', sans-serif;
        color: #fff;
        text-align: center;
        width: 100%;
        position: relative;
        overflow: hidden;
        box-sizing: border-box;
        line-height: normal;
    }

    .how-it-works-section *, .how-it-works-section *::before, .how-it-works-section *::after {
        box-sizing: border-box;
    }

    .hiw-container {
        max-width: 80rem;
        margin: 0 auto;
        width: 100%;
        padding: 0 3.4375rem;
        box-sizing: border-box;
        position: relative;
        z-index: 1;
    }

    .hiw-bg-dots {
        position: absolute;
        top: 0;
        right: 0;
        width: 25rem;
        max-width: 50%;
        pointer-events: none;
        z-index: 0;
        opacity: 0.8;
    }

    @media (max-width: 48rem) {
        .hiw-container {
            padding: 0 1.25rem;
        }
    }

    @media (max-width: 30rem) {
        .hiw-container {
            padding: 0 1rem;
        }
    }

    .hiw-label {
        color: #F6B72D;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.0938rem;
        text-transform: uppercase;
        margin-bottom: 0.75rem;
        font-family: 'Open Sans', sans-serif;
    }

    .hiw-title {
        display: block;
        font-size: 2rem;
        font-weight: 700;
        font-family: 'Open Sans', sans-serif;
        margin-bottom: 0.875rem;
        color: #fff;
        line-height: 1.2;
    }

    .hiw-subtitle {
        font-size: 1rem !important;
        color: rgba(255, 255, 255, 0.8);
        max-width: 42.5rem;
        margin: 0 auto 2.1875rem;
        line-height: 1.5;
        text-align: center;
    }

    .hiw-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.875rem;
        justify-content: center;
        align-items: start;
    }

    .hiw-step {
        width: 100%;
        max-width: 13.75rem;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .hiw-img-wrap {
        height: 8.125rem;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.375rem;
    }

    .hiw-img {
        max-height: 100%;
        max-width: 100%;
        object-fit: contain;
        filter: drop-shadow(0 0.625rem 0.9375rem rgba(0, 0, 0, 0.25)) !important;
    }

.hiw-step-title {
    display: block;
    font-size: 1.125rem;
        font-weight: 700;
        font-family: 'Open Sans', sans-serif;
        margin-bottom: 0.75rem;
        color: #fff;
    }

    .hiw-step-desc {
        font-size: 1rem !important;
        color: rgba(255, 255, 255, 0.75);
        line-height: 1.55;
        margin: 0;
        text-align: justify;
    }

    @media (max-width: 61.9375rem) {
        .hiw-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 2.5rem 1.25rem;
        }

        .hiw-title {
            font-size: clamp(1rem, 3.8vw, 1.75rem);
        }
    }

    @media (max-width: 48rem) {
        .how-it-works-section {
            display: block;
        }

        .hiw-container {
            padding: 0 1rem !important;
        }

        .hiw-subtitle {
            text-align: justify;
        }

        .hiw-title {
            font-size: clamp(1.2rem, 5.2vw, 1.55rem) !important;
            font-weight: 700 !important;
            white-space: nowrap !important;
            overflow: visible !important;
            max-width: 100% !important;
            margin-left: auto !important;
            margin-right: auto !important;
            letter-spacing: -0.01em;
        }

        .hide-on-mobile-home {
            display: none !important;
        }
    }
</style>

<section
    class="how-it-works-section hide-on-mobile-home">
    <img src="{{ asset('uploads/request-sample-kit-dots.svg') }}" alt="Decorative dotted background pattern" class="hiw-bg-dots">
    <div class="hiw-container">
        <div class="hiw-label">HOW IT WORKS</div>
        <span class="hiw-title">From Requirements to Ready-to-Ship Packaging</span>
        <p class="hiw-subtitle">Without going to complicated procedure, just follow these simple steps to place your order. We have a hassle-free and smooth process for your convenience.</p>

        <div class="hiw-grid">
            <!-- Step 1 -->
            <div class="hiw-step">
                <div class="hiw-img-wrap">
                    <img src="{{ asset('uploads/explore.webp') }}" alt="Explore" class="hiw-img"
                        onerror="this.src='https://placehold.co/150x120/0a2240/F6B72D?text=1.+Explore'">
                </div>
                <span class="hiw-step-title">1. Select Your Box Solution</span>
                <p class="hiw-step-desc">We cover a wide range of packaging requirements. Select your required packaging solution considering your brand and product needs.

                </p>
            </div>

            <!-- Step 2 -->
            <div class="hiw-step">
                <div class="hiw-img-wrap">
                    <img src="{{ asset('uploads/choose.webp') }}" alt="Choose" class="hiw-img"
                        onerror="this.src='https://placehold.co/150x120/0a2240/F6B72D?text=2.+Choose'">
                </div>
                <span class="hiw-step-title">2. Get Personalized Quote
</span>
                <p class="hiw-step-desc">Get an estimate of the cost by sharing complete product details with customizations. We will share a custom quote with you.

                </p>
            </div>

            <!-- Step 3 -->
            <div class="hiw-step">
                <div class="hiw-img-wrap">
                    <img src="{{ asset('uploads/design.webp') }}" alt="Design" class="hiw-img"
                        onerror="this.src='https://placehold.co/150x120/0a2240/F6B72D?text=3.+Design'">
                </div>
                <span class="hiw-step-title">3. Confirm Your Design
</span>
                <p class="hiw-step-desc">Design confirmation is essential. Assess box dimensions, product fit, material quality, and finish with our free prototypes.</p>
            </div>

            <!-- Step 4 -->
            <div class="hiw-step">
                <div class="hiw-img-wrap">
                    <img src="{{ asset('uploads/order-home-step.webp') }}" alt="Order" class="hiw-img"
                        onerror="this.src='https://placehold.co/150x120/0a2240/F6B72D?text=4.+Order'">
                </div>
                <span class="hiw-step-title">4. Manufacture & Deliver</span>
                <p class="hiw-step-desc">As soon as we receive approval, manufacturing will be started and your package will be ready to deliver.
</p>
            </div>
        </div>
    </div>
</section>
