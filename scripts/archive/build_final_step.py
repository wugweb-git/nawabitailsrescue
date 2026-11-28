#!/usr/bin/env python3
"""
build_final_step.py
Generates clean Gutenberg/Spectra-compatible HTML content for:
1. Donate Now (/donate/)
2. Contact Us (/contact-us/)
3. How to Help (/how-to-help/)
"""

import os

def generate_donate_content():
    return """<!-- wp:html -->
<div class="ntr-page-hero" style="background:linear-gradient(135deg, #fffbeb 0%, #ffffff 100%);border-color:#fef08a;">
    <h1>Support Our Mission</h1>
    <div class="ntr-hero-subtitle" style="color:#b45309;">Every contribution directly funds rescues, medical treatment, free veterinary care, and lifelong sanctuary in Lucknow.</div>
    <div class="ntr-hero-body">
        <p>At Nawabi Tails Rescue Foundation, every single rupee you donate directly saves and sustains animal lives. We operate with strict financial transparency and 80G tax certification so you know your kindness creates measurable impact on the ground in Lucknow.</p>
    </div>
</div>

<section style="margin:36px 0;">
    <h2 class="ntr-section-title" style="text-align:center;margin-bottom:8px;">Where Your Support Goes</h2>
    <p style="text-align:center;color:#64748b;font-size:1.02rem;max-width:760px;margin:0 auto 28px auto;">
        From emergency accident rescues to lifelong sanctuary for paralysed dogs, here is how your donation is put to work:
    </p>

    <div class="ntr-service-cards">
        <div class="ntr-service-card" style="border-left:4px solid #0284c7;">
            <div class="ntr-service-icon" aria-hidden="true">🩺</div>
            <h4>Free Outpatient Department (OPD)</h4>
            <p>Helping ~1,000 animals every month with free consultations, wound care, and basic medications for underprivileged families and local feeders.</p>
        </div>

        <div class="ntr-service-card" style="border-left:4px solid #d97706;">
            <div class="ntr-service-icon" aria-hidden="true">🐕</div>
            <h4>Lifelong Residents Care</h4>
            <p>Nutritious daily food, safe sanctuary, and specialized long-term medical care for elderly, disabled, and paralysed residents who cannot return to the streets.</p>
        </div>

        <div class="ntr-service-card" style="border-left:4px solid #16a34a;">
            <div class="ntr-service-icon" aria-hidden="true">💉</div>
            <h4>Sterilization &amp; Vaccination</h4>
            <p>Humane birth control (~1,200 dogs across Lucknow in 2 years) and 9-in-1 + anti-rabies vaccinations (3,000+ dogs in 2 years) preventing rabies and suffering.</p>
        </div>

        <div class="ntr-service-card" style="border-left:4px solid #9333ea;">
            <div class="ntr-service-icon" aria-hidden="true">🏡</div>
            <h4>Permanent Shelter Sanctuary</h4>
            <p>Building and expanding a permanent safe haven for 1,000 animals in need on Sandhu Farms Road, Makhdoompur Kaithi, Lucknow.</p>
        </div>
    </div>
</section>

<!-- Direct Donation Methods with 80G Details -->
<section style="margin:40px 0;">
    [ntr_donate_box]
</section>

<!-- Receipt & Support Note -->
<div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:28px;margin:36px 0;text-align:center;">
    <h3 style="font-size:1.3rem;font-weight:800;color:#0f172a;margin:0 0 10px 0;">Need Your Section 80G Tax Exemption Receipt?</h3>
    <p style="color:#475569;line-height:1.6;font-size:0.98rem;max-width:720px;margin:0 auto 18px auto;">
        Donations are exempt from income tax under Section 80G of the Income Tax Act, 1961 (No. AADTA0943KE2014 up to A.Y. 2026-27, Cert No. F/41718/Lucknow). Please share your payment screenshot, full name, address, and PAN card details to receive your official tax receipt.
    </p>
    <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:12px;align-items:center;">
        [ntr_whatsapp_cta type="general" label="Share Donation Screenshot for 80G Receipt" class="ntr-btn-whatsapp"]
        <a href="mailto:info@nawabitailsrescue.org?subject=Donation%2080G%20Receipt%20Request" class="ntr-btn" style="background:#0284c7;color:#ffffff!important;">
            ✉️ Email: info@nawabitailsrescue.org
        </a>
    </div>
</div>
<!-- /wp:html -->"""


def generate_contact_content():
    return """<!-- wp:html -->
<div class="ntr-page-hero">
    <h1>Contact Us</h1>
    <div class="ntr-hero-subtitle">We would love to hear from you. Get in touch with our team.</div>
    <div class="ntr-hero-body">
        <p>Whether you need details about our Free OPD, wish to adopt a rescued animal, want to support our shelter, or have a question about our work, please reach out through our official channels below.</p>
    </div>
</div>

<!-- Contact Cards Grid -->
<div class="ntr-contact-grid">
    <div class="ntr-contact-card">
        <div style="font-size:1.8rem;" aria-hidden="true">📍</div>
        <div class="ntr-contact-card-title">Shelter Address</div>
        <div class="ntr-contact-card-body">
            Nawabi Tails Rescue Foundation<br>
            Sandhu Farms Road, Makhdoompur Kaithi,<br>
            Lucknow, UP 226301
        </div>
    </div>

    <div class="ntr-contact-card">
        <div style="font-size:1.8rem;" aria-hidden="true">📞</div>
        <div class="ntr-contact-card-title">Phone &amp; WhatsApp</div>
        <div class="ntr-contact-card-body">
            <a href="tel:+917905934763" style="color:var(--ast-global-color-0,#2563eb);text-decoration:none;font-weight:700;">+91 7905934763</a>
            <div style="margin-top:8px;">
                [ntr_whatsapp_cta type="general" label="Chat on WhatsApp" class="ntr-btn-whatsapp"]
            </div>
        </div>
    </div>

    <div class="ntr-contact-card">
        <div style="font-size:1.8rem;" aria-hidden="true">✉️</div>
        <div class="ntr-contact-card-title">Official Email</div>
        <div class="ntr-contact-card-body">
            <a href="mailto:info@nawabitailsrescue.org" style="color:var(--ast-global-color-0,#2563eb);text-decoration:none;font-weight:700;">info@nawabitailsrescue.org</a>
            <div style="font-size:0.85rem;color:#64748b;margin-top:6px;">For 80G receipts, collaborations, &amp; general inquiries.</div>
        </div>
    </div>

    <div class="ntr-contact-card" style="border-left:4px solid #dc2626;background:#fef2f2;">
        <div style="font-size:1.8rem;" aria-hidden="true">🚨</div>
        <div class="ntr-contact-card-title" style="color:#991b1b;">Emergency Cruelty</div>
        <div class="ntr-contact-card-body" style="font-size:0.92rem;color:#7f1d1d;">
            Witnessing cruelty right now? Call <strong>112</strong> immediately, then report details on our cruelty page.
            <div style="margin-top:8px;">
                <a href="/report-cruelty/" class="ntr-btn ntr-btn-emergency" style="padding:6px 12px;font-size:0.85rem;">Report Cruelty &rarr;</a>
            </div>
        </div>
    </div>
</div>

<!-- Embedded Google Map -->
<section style="margin:36px 0;">
    <h2 class="ntr-section-title" style="margin-bottom:8px;">Visit Our Shelter</h2>
    <p style="color:#64748b;margin:0 0 16px 0;font-size:0.98rem;">Please message us on WhatsApp in advance to confirm your visit, OPD timings, or adoption appointments.</p>
    
    <div class="ntr-map-wrapper">
        <iframe 
            src="https://maps.google.com/maps?q=Nawabi+Tails+Rescue+Foundation,+Sandhu+Farms+Road,+Makhdoompur+Kaithi,+Lucknow,+Uttar+Pradesh+226301&amp;t=&amp;z=15&amp;ie=UTF8&amp;iwloc=&amp;output=embed" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade" 
            title="Nawabi Tails Rescue Foundation Shelter Location">
        </iframe>
    </div>
</section>

<!-- Shelter & OPD FAQs -->
<section style="margin:40px 0;">
    <h2 class="ntr-section-title" style="text-align:center;margin-bottom:8px;">Frequently Asked Questions</h2>
    <p style="text-align:center;color:#64748b;font-size:1.02rem;max-width:760px;margin:0 auto 28px auto;">
        Quick answers about visiting, adopting, free veterinary services, and donations.
    </p>

    <div class="ntr-faq-list">
        <div class="ntr-faq-item">
            <h3 class="ntr-faq-q">1. Where is the Nawabi Tails shelter located?</h3>
            <p class="ntr-faq-a">Our shelter sanctuary is situated at Sandhu Farms Road, Makhdoompur Kaithi, Lucknow, Uttar Pradesh 226301. To ensure animal safety and staff availability, visitors, adopters, and volunteers are requested to message us on WhatsApp (+91 7905934763) prior to arriving.</p>
        </div>

        <div class="ntr-faq-item">
            <h3 class="ntr-faq-q">2. How can I access the Free OPD for my pet or a community animal?</h3>
            <p class="ntr-faq-a">Our Free Outpatient Department provides consultations, wound care, medication, and clinical assistance to animals belonging to economically disadvantaged families and community animals brought by local feeders. Learn more on our <a href="/free-opd/" style="color:#2563eb;text-decoration:underline;">Free OPD page</a>.</p>
        </div>

        <div class="ntr-faq-item">
            <h3 class="ntr-faq-q">3. How do I report an injured animal or an act of animal cruelty?</h3>
            <p class="ntr-faq-a">For ongoing active cruelty, call the Police Emergency Helpline at <strong>112</strong> immediately. Then, share the location, photos/videos, and details via WhatsApp. For step-by-step guidance on documentation and FIR filing, visit our <a href="/report-cruelty/" style="color:#2563eb;text-decoration:underline;">Report Animal Cruelty guide</a>.</p>
        </div>

        <div class="ntr-faq-item">
            <h3 class="ntr-faq-q">4. How do I adopt a rescued dog?</h3>
            <p class="ntr-faq-a">Visit our <a href="/our-shelter/#waiting-for-a-family" style="color:#2563eb;text-decoration:underline;">Dogs Waiting for a Family</a> section to meet our vaccinated, loving rescued dogs ready for a forever home, and click "Inquire to Adopt" on any animal's profile to connect directly with our adoption coordinator.</p>
        </div>

        <div class="ntr-faq-item">
            <h3 class="ntr-faq-q">5. Are donations eligible for Section 80G tax exemption?</h3>
            <p class="ntr-faq-a">Yes. Nawabi Tails Rescue Foundation is registered under Section 80G of the Indian Income Tax Act. Simply donate via UPI or Bank Transfer on our <a href="/donate/" style="color:#2563eb;text-decoration:underline;">Donate page</a> and share your transaction screenshot with your PAN on WhatsApp or at info@nawabitailsrescue.org to receive your tax exemption certificate.</p>
        </div>
    </div>
</section>
<!-- /wp:html -->"""


def generate_how_to_help_content():
    return """<!-- wp:html -->
<div class="ntr-page-hero">
    <h1>How to Help</h1>
    <div class="ntr-hero-subtitle">Every Act of Kindness Creates a Safer Lucknow for Animals.</div>
    <div class="ntr-hero-body">
        <p>Creating lasting change for community and rescued animals is a collective mission. Whether you can give your time, provide a loving home, foster a patient in recovery, sponsor a medical procedure, or report animal abuse, your participation matters.</p>
    </div>
</div>

<section style="margin:40px 0;">
    <h2 class="ntr-section-title" style="text-align:center;margin-bottom:8px;">Ways You Can Make a Difference</h2>
    <p style="text-align:center;color:#64748b;font-size:1.02rem;max-width:760px;margin:0 auto 28px auto;">
        Choose how you would like to support the animals of Nawabi Tails Rescue Foundation:
    </p>

    <div class="ntr-action-grid">
        <!-- Card 1 -->
        <div class="ntr-action-card">
            <div>
                <div class="ntr-action-card-header">
                    <span class="ntr-action-icon" aria-hidden="true">💛</span>
                    <h3>Donate &amp; Fund Medical Care</h3>
                </div>
                <p>Support emergency surgeries, medications, daily nutrition, and our Free OPD helping ~1,000 animals every month. Donations are eligible for 80G tax exemption.</p>
            </div>
            <div>
                <a href="/donate/" class="ntr-btn ntr-btn-donate" style="width:100%;text-align:center;">Donate Now &rarr;</a>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="ntr-action-card">
            <div>
                <div class="ntr-action-card-header">
                    <span class="ntr-action-icon" aria-hidden="true">🏡</span>
                    <h3>Adopt a Rescued Dog</h3>
                </div>
                <p>Give a forever home to an indie or rescued pedigree dog who has recovered and is healthy, vaccinated, and waiting for a family to love them.</p>
            </div>
            <div>
                <a href="/our-shelter/#waiting-for-a-family" class="ntr-btn" style="background:#0284c7;color:#ffffff!important;width:100%;text-align:center;">Meet Dogs for Adoption &rarr;</a>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="ntr-action-card">
            <div>
                <div class="ntr-action-card-header">
                    <span class="ntr-action-icon" aria-hidden="true">🐕</span>
                    <h3>Sponsor a Lifelong Resident</h3>
                </div>
                <p>Provide monthly food, shelter, and medical care for our paralysed, blind, or elderly residents who cannot return to the streets and live with us permanently.</p>
            </div>
            <div>
                <a href="/our-shelter/#lifelong-residents" class="ntr-btn" style="background:#16a34a;color:#ffffff!important;width:100%;text-align:center;">Sponsor a Resident &rarr;</a>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="ntr-action-card">
            <div>
                <div class="ntr-action-card-header">
                    <span class="ntr-action-icon" aria-hidden="true">🐾</span>
                    <h3>Foster an Animal in Recovery</h3>
                </div>
                <p>Open your home temporarily to an animal recovering from surgery or trauma who needs a calm, quiet environment before adoption or rehabilitation.</p>
            </div>
            <div>
                [ntr_whatsapp_cta type="general" label="Inquire About Fostering" class="ntr-btn-whatsapp"]
            </div>
        </div>

        <!-- Card 5 -->
        <div class="ntr-action-card">
            <div>
                <div class="ntr-action-card-header">
                    <span class="ntr-action-icon" aria-hidden="true">🤝</span>
                    <h3>Volunteer &amp; Community Outreach</h3>
                </div>
                <p>Join our educational sessions in schools, assist in community feeding, help organize vaccination drives, or volunteer your skills at our sanctuary.</p>
            </div>
            <div>
                <a href="/what-we-do/#community-outreach" class="ntr-btn" style="background:var(--ast-global-color-0,#2563eb);color:#ffffff!important;width:100%;text-align:center;">Explore Community Outreach &rarr;</a>
            </div>
        </div>

        <!-- Card 6 -->
        <div class="ntr-action-card" style="border:1px solid #fecaca;background:linear-gradient(135deg,#fff1f2 0%,#ffffff 100%);">
            <div>
                <div class="ntr-action-card-header">
                    <span class="ntr-action-icon" aria-hidden="true">🚨</span>
                    <h3 style="color:#991b1b;">Report Animal Cruelty</h3>
                </div>
                <p style="color:#7f1d1d;">Don't be a silent witness. Document evidence, call emergency police assistance (112), and connect with us for legal guidance and intervention.</p>
            </div>
            <div>
                <a href="/report-cruelty/" class="ntr-btn ntr-btn-emergency" style="width:100%;text-align:center;">Report Cruelty Guide &rarr;</a>
            </div>
        </div>
    </div>
</section>

<!-- Closing Section -->
<div style="background:linear-gradient(135deg,#f8fafc 0%,#eff6ff 100%);border-left:5px solid var(--ast-global-color-0,#2563eb);border-radius:12px;padding:36px;margin:36px 0;text-align:center;box-shadow:0 6px 20px rgba(0,0,0,0.04);">
    <span style="font-size:2rem;margin-bottom:8px;display:inline-block;" aria-hidden="true">🐾</span>
    <h3 style="font-size:1.6rem;font-weight:800;color:#1e293b;margin:0 0 14px 0;">Every Help Counts</h3>
    <p style="font-size:1.15rem;color:#334155;line-height:1.65;font-weight:500;margin:0 auto 16px auto;max-width:750px;">
        "At Nawabi Tails, we are working towards a future where animal welfare is not an isolated act of kindness, but an everyday community commitment."
    </p>
    <div style="font-size:1.15rem;font-weight:700;color:var(--ast-global-color-0,#2563eb);">
        Thank you for standing up for animals in Lucknow.
    </div>
</div>
<!-- /wp:html -->"""


if __name__ == "__main__":
    os.makedirs(".backup", exist_ok=True)
    
    donate_html = generate_donate_content()
    with open(".backup/donate.html", "w") as f:
        f.write(donate_html)
    print(f"Generated .backup/donate.html ({len(donate_html)} bytes)")

    contact_html = generate_contact_content()
    with open(".backup/contact_us.html", "w") as f:
        f.write(contact_html)
    print(f"Generated .backup/contact_us.html ({len(contact_html)} bytes)")

    how_html = generate_how_to_help_content()
    with open(".backup/how_to_help.html", "w") as f:
        f.write(how_html)
    print(f"Generated .backup/how_to_help.html ({len(how_html)} bytes)")
