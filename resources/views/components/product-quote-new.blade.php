<style>
    .product-quote-section-new {
        max-width: 90rem;
        width: 100%;
        margin: 0 auto;
        background-color: #0A2240;
        border-radius: 0; /* Removed border-radius */
        overflow: hidden;
        font-family: 'DM Sans', sans-serif;
        box-sizing: border-box;
        min-height: 44.0625rem;
        height: auto;
        padding: 1.5rem 0;
        display: flex;
        align-items: center;
        position: relative;
    }
    
    .pqn-grid {
        display: flex;
        flex-direction: row;
        width: 100%;
        position: relative;
        z-index: 1;
        gap: 1.875rem;
        align-items: center;
    }
    
    .pqn-form-col {
        flex: 0 0 50.75rem;
        max-width: 50.75rem;
        min-height: 41.0625rem;
        height: auto;
        background-color: #FFF8E7;
        padding: 2.5rem 2.5rem 3.75rem;
        border-radius: 1rem;
        margin: 1.5rem 0;
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
    }
    
    .pqn-header {
        display: flex;
        align-items: flex-start;
        gap: 1.25rem;
        margin-bottom: 1.875rem;
    }
    
    .pqn-icon-box {
        margin-top: 12px;

        width: 4rem;
        height: 4rem;
        background-color: #ffffff;
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-bottom: 0.1875rem solid #0A2240;
    }
    
    .pqn-icon-box img {
        width: 2.875rem;
        height: 2.875rem;
    }
    
    .pqn-header-title {
        display: block;
        margin: 0 0 0.625rem 0;
        font-size: 1.625rem;
        font-weight: 700;
        color: #000;
        font-family: 'Open Sans', sans-serif;
    }
    
    .pqn-header-text p {
        margin: 0;
        font-size: 16px;
        color: #000;
        line-height: 1.5;
    }
    
    .pqn-form-row {
        display: flex;
        gap: 0.9375rem;
        margin-bottom: 1.25rem;
    }
    
    .pqn-form-group {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .pqn-label {
        font-size: 0.8125rem;
        font-weight: 700;
        color: #000;
        font-family: 'Open Sans', sans-serif;
    }
    
    .pqn-input {
        background-color: #FAFAFA;
        border: 1px solid #c4b5a5;
        border-radius: 0.375rem;
        padding: 0.75rem 0.9375rem;
        font-size: 0.875rem;
        color: #333;
        font-family: 'Open Sans', sans-serif;
        width: 100%;
        box-sizing: border-box;
        height: 3rem;
    }

    .pqn-fixed-box-style {
        display: flex;
        align-items: center;
        cursor: default;
    }
    
    textarea.pqn-input {
        height: 6rem;
        resize: vertical;
    }
    
    select.pqn-input {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23333' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 0.9375rem center;
        background-size: 1rem;
        padding-right: 2.5rem;
    }
    
    .pqn-input:focus {
        outline: none;
        border-color: #0A2240;
    }

    /* Keep browser autofill/pasted values readable in the sample-kit form. */
    .pqn-input:-webkit-autofill,
    .pqn-input:-webkit-autofill:hover,
    .pqn-input:-webkit-autofill:focus,
    .pqn-input:-webkit-autofill:active {
        -webkit-text-fill-color: #333 !important;
        -webkit-box-shadow: 0 0 0 62.5rem #FFF8E7 inset !important;
        box-shadow: 0 0 0 62.5rem #FFF8E7 inset !important;
        caret-color: #333;
        transition: background-color 9999s ease-out 0s;
    }
    
    .pqn-btn {
        background-color: #F6B72D;
        color: #0A2240;
        border: none;
        border-radius: 0.375rem;
        width: 17.75rem;
        height: 3.375rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: background-color 0.2s ease;
        font-family: 'Open Sans', sans-serif;
    }
    
    .pqn-btn:hover {
        background-color: #e5a927;
    }
    
    .pqn-btn-wrapper {
        text-align: center;
        margin-top: 1.875rem;
        margin-bottom: 0.5rem;
    }
    
    .pqn-sidebar-col {
        flex: 1;
        padding: 1.5rem 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }
    
    .pqn-section-dots {
        position: absolute;
        top: 0;
        right: 0;
        width: 20rem;
        height: auto;
        opacity: 0.6;
        pointer-events: none;
        z-index: 0;
    }
    
    .pqn-grid {
        display: flex;
        flex-direction: row;
        width: 100%;
        position: relative;
        z-index: 1;
    }
    
    .pqn-product-img {
        width: 19rem;
        max-width: 100%;
        height: 19rem;
        object-fit: contain;
        margin-top: 3.75rem;
        margin-bottom: 1.875rem;
        filter: drop-shadow(0 0.9375rem 1.25rem rgba(0,0,0,0.3));
    }
    
    .pqn-features-grid {
        display: grid;
        grid-template-columns: 8.3125rem 8.3125rem;
        justify-content: center;
        gap: 0.9375rem;
        width: 100%;
        margin-bottom: 1.875rem;
    }
    
    .pqn-feature-card {
        width: 8.3125rem;
        height: 7.4581rem;
        box-sizing: border-box;
        background-color: #fff;
        border-radius: 0.5rem;
        padding: 0.75rem 0.625rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        gap: 0.5rem;
    }
    
    .pqn-feature-card svg {
        width: 1.5rem;
        height: 1.5rem;
        color: #0A2240;
    }
    
    .pqn-feature-text {
        font-size: 14px;
        font-weight: 700;
        color: #0A2240;
        line-height: 1.3;
    }
    
    .pqn-trust-badges {
        display: flex;
        gap: 1.25rem;
        justify-content: center;
        width: 100%;
    }
    
    .pqn-trust-badge {
        display: flex;
        align-items: center;
        gap: 0.625rem;
    }
    
    .pqn-trust-badge img {
        height: 2.8875rem;
        object-fit: contain;
    }
    
    @media (max-width: 61.9375rem) {
        .product-quote-section-new {
            display: none !important;
        }
        .pqn-grid {
            flex-direction: column;
        }
        .pqn-form-col {
            flex: auto;
            max-width: 100%;
            height: auto;
            margin: 0.9375rem 0.9375rem 0 0.9375rem;
        }
        .pqn-sidebar-col {
            padding: 1.875rem 0.9375rem;
        }
        .pqn-form-row {
            flex-direction: column;
        }
    }
</style>

<section class="product-quote-section-new">
    <!-- Dots background top right of section -->
    <img src="{{ asset('uploads/request-sample-kit-dots.svg') }}" alt="Decorative dotted background pattern" class="pqn-section-dots">

    <div class="container" style="position: relative; z-index: 1; display: flex;">
        <div class="pqn-grid">
            <!-- Left Form Column -->
        <div class="pqn-form-col">
            <div class="pqn-header">
                <div class="pqn-icon-box">
                    <img src="{{ asset('uploads/request-kit-icon.svg') }}" alt="Request Kit" onerror="this.src='https://placehold.co/40x40/0a2240/ffffff?text=Box'">
                </div>
                <div class="pqn-header-text">
                    <span class="pqn-header-title">Request A Sample Kit</span>
                    <p>Fill out the form below and we'll send you a sample kit tailored to your needs.</p>
                </div>
            </div>
            
            <form action="{{ url('/submit-quote') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('components.spam-guard-fields', ['captcha' => true])
                @if(session('success'))
                    <div style="background-color: #d4edda; color: #155724; padding: 0.625rem; border-radius: 0.3125rem; margin-bottom: 1.25rem;">
                        {{ session('success') }}
                    </div>
                @endif
                
                <div class="pqn-form-row">
                    <div class="pqn-form-group">
                        <label class="pqn-label">Name *</label>
                        <input type="text" name="name" class="pqn-input" placeholder="Name" pattern=".*\S.*" data-qf-trim required>
                    </div>
                    <div class="pqn-form-group">
                        <label class="pqn-label">Email Address *</label>
                        <input type="email" name="email" class="pqn-input" placeholder="Email" data-qf-trim required>
                    </div>
                    <div class="pqn-form-group">
                        <label class="pqn-label">Phone *</label>
                        <input type="tel" name="phone" class="pqn-input" placeholder="Phone number" pattern=".*\S.*" data-qf-trim required>
                    </div>
                </div>
                
                <div class="pqn-form-row">
                    <div class="pqn-form-group">
                        <label class="pqn-label">Company Name</label>
                        <input type="text" name="company_name" class="pqn-input" placeholder="Company" data-qf-trim>
                    </div>
                    <div class="pqn-form-group">
                        <label class="pqn-label">Website</label>
                        <input type="text" name="website" class="pqn-input" placeholder="Website" data-qf-trim>
                    </div>
                    <div class="pqn-form-group">
                        <label class="pqn-label">Physical Address *</label>
                        <input type="text" name="physical_address" class="pqn-input" placeholder="Address" pattern=".*\S.*" data-qf-trim required>
                    </div>
                </div>

                <div class="pqn-form-row">
                    <div class="pqn-form-group">
                        <label class="pqn-label">Box Style *</label>
                        <x-searchable-product-select input-class="pqn-input" value="{{ $product['title'] ?? 'Custom Packaging Box' }}" />
                    </div>
                    <div class="pqn-form-group">
                        <label class="pqn-label">Color</label>
                        <select name="color" class="pqn-input">
                            <option value="" selected disabled hidden>Select Color</option>
                            <option value="Not Sure">Not Sure</option>
                            <option value="1 Color">1 Color</option><option value="2 Colors">2 Colors</option>
                            <option value="3 Colors">3 Colors</option><option value="Full Color">Full Color</option>
                        </select>
                        <x-video-guide-link video="colors" title="Color Options Guide" variant="light" />
                    </div>
                    <div class="pqn-form-group">
                        <label class="pqn-label">Quantity *</label>
                        <input type="number" name="quantity" class="pqn-input" placeholder="Enter quantity" oninput="this.value = this.value.replace(/[^0-9]/g, '')" min="1" required>
                    </div>
                </div>

                <div class="pqn-form-group" style="margin-bottom: 0.625rem;">
                    <label class="pqn-label">Message</label>
                    <textarea name="message" class="pqn-input" rows="4" placeholder="Enter your message" data-qf-trim></textarea>
                </div>
                
                <!-- Hidden inputs for validation -->
                <input type="hidden" name="form_source" value="product">
                <input type="hidden" name="source_form" value="Product Page - Bottom Form">
                <input type="hidden" name="source_page" value="{{ url()->current() }}">
                <input type="hidden" name="width" value="N/A">
                <input type="hidden" name="length" value="N/A">
                <input type="hidden" name="depth" value="N/A">
                <input type="hidden" name="units" value="N/A">
                {{-- Not asked in this form; "N/A" keeps them out of the email instead of defaulting to Not Sure / No. --}}
                <input type="hidden" name="paper_stock" value="N/A">
                <input type="hidden" name="paper_coating" value="N/A">
                <input type="hidden" name="cad_sample" value="N/A">

                <div style="margin-bottom: 1rem;">
                    @include('components.human-check', ['theme' => 'light'])
                </div>

                <div class="pqn-btn-wrapper">
                    <button type="submit" class="pqn-btn">Get Free Quote</button>
                </div>
            </form>
            @include('components.quote-trim-script')
        </div>
        
        <!-- Right Sidebar Column -->
        <div class="pqn-sidebar-col">
            @php
                $sampleKitImage = $product['sample_kit_image'] ?? null;
                $sampleKitImage = $sampleKitImage ? (\Illuminate\Support\Str::startsWith($sampleKitImage, ['storage/', 'uploads/', 'images/']) ? $sampleKitImage : 'storage/' . $sampleKitImage) : 'uploads/get-sample-kit.webp';
            @endphp
            <img src="{{ asset($sampleKitImage) }}" alt="Request A Sample Kit" class="pqn-product-img" onerror="this.onerror=null; this.src='{{ asset('uploads/get-sample-kit.webp') }}';">
            
            <div class="pqn-features-grid">
                <div class="pqn-feature-card">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
                    <span class="pqn-feature-text">Global Sourcing</span>
                </div>
                <div class="pqn-feature-card">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                    <span class="pqn-feature-text">Free 3D Design<br>Services</span>
                </div>
                <div class="pqn-feature-card">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                    <span class="pqn-feature-text">Flexible Lead<br>Times</span>
                </div>
                <div class="pqn-feature-card">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                    <span class="pqn-feature-text">24/7 Support</span>
                </div>
            </div>
            
            <div class="pqn-trust-badges">
                <div class="pqn-trust-badge">
                    <img src="{{ asset('uploads/google-review.svg') }}" alt="Google Rating">
                </div>
                <div class="pqn-trust-badge">
                    <img src="{{ asset('uploads/trust-pilot-review.svg') }}" alt="Trustpilot">
                </div>
            </div>
        </div>
    </div>
    </div>
</section>
