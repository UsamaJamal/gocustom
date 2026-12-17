<style>
    /* ─────────────────────────────────────────
       PRODUCT FAQ SECTION
    ───────────────────────────────────────── */
    .product-faq-section {
        background-color: #FFFFFF !important;
        padding: 1.25rem 0 0.625rem;
        width: 100%;
        font-family: 'DM Sans', sans-serif;
    }



    .product-faq-heading {
        font-family: 'Open Sans', sans-serif;
        font-size: 2rem;
        font-weight: 700;
        color: #0A2240;
        text-align: center;
        margin-bottom: 2.5rem;
        margin-top: 0;
    }

    .product-faq-list {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .product-faq-item {
        background-color: #FFFFFF;
        border: 1px solid #EAEAEA;
        border-radius: 0.5rem;
        overflow: hidden;
    }

    .product-faq-question {
        position: relative;
        width: 100%;
        padding: 1.25rem 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: none;
        border: none;
        cursor: pointer;
        font-family: 'DM Sans', sans-serif;
        font-size: 1rem;
        font-weight: 500;
        color: #0A2240;
        text-align: left;
    }

    .product-faq-question-text {
        color: var(--primary-color, #000) !important;
        font-weight: 600;
        font-size: 1.25rem;
        line-height: 1.5;
    }

    .product-faq-item.active .product-faq-question::after {
        content: '';
        position: absolute;
        left: 1.5rem;
        right: 1.5rem;
        bottom: 0;
        height: 2px;
        background-color: #0A2240;
    }

    .product-faq-icon {
        color: var(--primary-color, #0A2240);
        font-size: 1.25rem;
        font-weight: 300;
        line-height: 1;
        transition: transform 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 1.5rem;
        height: 1.5rem;
    }

    .product-faq-icon::before {
        content: '+';
    }

    .product-faq-item.active .product-faq-icon {
        transform: rotate(45deg); /* Turns plus into cross */
    }

    .product-faq-answer {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.35s ease, padding 0.35s ease;
        padding: 0 1.5rem;
        background-color: #FFFFFF;
    }

    .product-faq-item.active .product-faq-answer {
        max-height: 50rem;
        padding: 1.25rem 1.5rem;
    }

    .product-faq-answer p {
        margin: 0;
        font-size: 1rem !important;
        font-weight: 400;
        line-height: 1.6;
        color: #000;
        text-align: justify;
    }

    @media (max-width: 48rem) {
        .product-faq-section {
            padding-top: 0.625rem;
        }
        .product-faq-heading {
            font-size: clamp(1rem, 5.5vw, 1.5rem) !important;
            white-space: nowrap !important;
            margin-bottom: 1.875rem;
        }
        .product-faq-question {
            padding: 1rem 1.25rem;
            font-size: 0.9375rem;
        }
        .product-faq-question-text {
            font-size: 1.25rem;
            font-weight: 600;
        }
        .product-faq-item.active .product-faq-question::after {
            left: 1.25rem;
            right: 1.25rem;
        }
        .product-faq-answer {
            padding: 0 1.25rem;
        }
        .product-faq-item.active .product-faq-answer {
            padding: 0 1.25rem 1rem 1.25rem;
        }
    }
</style>

@php
    $rawFaqs = $displayFaqs ?? ($faqs ?? null);
    if (!isset($rawFaqs) && !request()->is('contact-us*') && !request()->is('contact-us') && !request()->is('blog*')) {
        $rawFaqs = [
            ['q' => 'Which printing method is best for small orders?', 'a' => 'For smaller orders, digital printing is usually the most cost-effective method. It offers quick turnaround times and excellent print quality without the need for expensive setup costs or printing plates.'],
            ['q' => 'Do you offer free design support?', 'a' => 'Yes, our team of expert designers provides free design assistance. We can help you create custom artwork or optimize your existing designs to ensure they print perfectly on your packaging.'],
            ['q' => 'What is the minimum order quantity?', 'a' => 'Our minimum order quantity (MOQ) typically starts at 100 units for most standard custom boxes. However, this may vary depending on the specific box style and materials you choose.'],
            ['q' => 'Can I get a sample before placing a full order?', 'a' => 'Yes, we offer custom printed samples so you can check the material, size, and print quality before committing to a larger production run.'],
            ['q' => 'What is your turnaround time?', 'a' => 'Our standard turnaround time is 8-10 business days after the final design approval. We also offer expedited shipping options if you need your boxes sooner.']
        ];
    }
    $filteredFaqs = collect($rawFaqs)->map(function($f) {
        return (array) $f;
    })->filter(function($f) {
        $q = trim((string)($f['q'] ?? $f['question'] ?? ''));
        $a = trim((string)($f['a'] ?? $f['answer'] ?? ''));
        return $q !== '' || $a !== '';
    })->values()->all();
@endphp

@if(count($filteredFaqs) > 0)
<section class="product-faq-section">
    <div class="container">
        <h2 class="product-faq-heading">Frequently Asked Questions</h2>
        
        <div class="product-faq-list">
            @foreach($filteredFaqs as $faq)
            <div class="product-faq-item">
                <h3 style="margin: 0; padding: 0;">
                    <button class="product-faq-question" type="button">
                        <span class="product-faq-question-text">{{ $faq['q'] ?? $faq['question'] ?? '' }}</span>
                        <span class="product-faq-icon" aria-hidden="true"></span>
                    </button>
                </h3>
                <div class="product-faq-answer" style="white-space: pre-line;">
                    <div>{!! ($faq['a'] ?? $faq['answer'] ?? '') !!}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<script>
document.addEventListener('DOMContentLoaded', function() {
    const faqItems = document.querySelectorAll('.product-faq-item');
    
    faqItems.forEach(item => {
        const btn = item.querySelector('.product-faq-question');
        
        btn.addEventListener('click', () => {
            // Check if this item is already active
            const isActive = item.classList.contains('active');
            
            // Close all items
            faqItems.forEach(faq => {
                faq.classList.remove('active');
            });
            
            // If it wasn't active, open it
            if (!isActive) {
                item.classList.add('active');
            }
        });
    });
});
</script>
