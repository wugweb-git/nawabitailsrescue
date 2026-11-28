#!/usr/bin/env python3
"""
build_new_pages.py
Generates clean Gutenberg/Spectra-compatible HTML content for:
1. Our Shelter (/our-shelter/)
2. Free OPD (/free-opd/)
"""

import os

def generate_our_shelter_content():
    return """<!-- wp:html -->
<div class="ntr-page-hero">
    <h1>Our Shelter</h1>
    <div class="ntr-hero-subtitle">Every Life Has a Story. Every Story Deserves to Be Seen.</div>
    <div class="ntr-hero-body">
        <p>Behind every rescue is a life that needed help. Behind every recovery is a team that refused to give up. And behind every adoption is an animal who finally gets to call somewhere home.</p>
        <p>Nawabi Tails Rescue Foundation is home to hundreds of animals, many of whom have survived accidents, cruelty, abandonment, severe illnesses, paralysis, and years of neglect.</p>
        <p>Our shelter is more than a place of temporary refuge. It is a space for recovery, rehabilitation, lifelong care, and second chances.</p>
        <p>We don't believe their stories should be reduced to numbers. But we also believe that people who support animal welfare deserve to see where their support goes and what it makes possible.</p>
    </div>
</div>

<nav class="ntr-anchor-nav-wrapper" aria-label="Shelter sections">
    <div class="ntr-anchor-pills">
        <a href="#rescues" class="ntr-pill-link">1. Rescues</a>
        <a href="#recovery" class="ntr-pill-link">2. Recovery</a>
        <a href="#adoptions" class="ntr-pill-link">3. Adoptions</a>
        <a href="#waiting-for-a-family" class="ntr-pill-link" style="background:#fef3c7;border-color:#fde047;color:#92400e !important;font-weight:700;">🐾 Waiting for a Family</a>
        <a href="#lifelong-residents" class="ntr-pill-link">4. Lifelong Residents</a>
        <a href="#memorial" class="ntr-pill-link">5. Remembering Them</a>
        <a href="#free-opd" class="ntr-pill-link" style="background:#eff6ff;border-color:#bfdbfe;color:#1e40af !important;">Free OPD</a>
    </div>
</nav>
<!-- /wp:html -->

<!-- wp:html -->
<section id="rescues" class="ntr-shelter-section">
    <div class="ntr-section-header">
        <h2 class="ntr-section-title">1. Rescues &amp; New Arrivals</h2>
        <div class="ntr-section-subtitle">Every rescue begins with a story.</div>
        
        <div class="ntr-rescue-count-badge">
            <span style="font-size:1.6rem;" aria-hidden="true">🚑</span>
            <div>
                <strong>Running Rescue Count: [ntr_rescue_count]</strong><br>
                <em>A running record of animals admitted to our shelter, updated whenever new information is available.</em>
            </div>
        </div>
        
        <div class="ntr-section-lead">
            <p>From road accident victims and abandoned puppies to animals suffering from severe medical conditions, our shelter welcomes animals who need a safe place to recover.</p>
            <p>This section features our recent arrivals, including their photographs, names, rescue locations, medical conditions, and stories.</p>
            <ul style="margin: 12px 0 20px 24px; color: #475569; line-height: 1.6;">
                <li>Animals recently admitted to the shelter.</li>
                <li>Their rescue stories and circumstances.</li>
                <li>Initial medical assessments and treatment updates.</li>
                <li>Photographs and individual progress reports.</li>
            </ul>
        </div>
    </div>
    
    [ntr_shelter_grid category="rescues-new-arrivals" limit="6"]
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section id="recovery" class="ntr-shelter-section">
    <div class="ntr-section-header">
        <h2 class="ntr-section-title">2. Recovery &amp; Rehabilitation</h2>
        <div class="ntr-section-subtitle">Some recoveries take days. Some take months. Some are a lifetime of care.</div>
        <div class="ntr-section-lead">
            <p>Not every animal who comes to us can return to the life they had before. Some arrive paralysed, permanently disabled, chronically ill, or too vulnerable to survive independently.</p>
            <p>Our recovery and rehabilitation section documents their journeys, from their first days at the shelter to the progress they make along the way.</p>
            <p><strong>Here, we share:</strong></p>
            <ul style="margin: 12px 0 20px 24px; color: #475569; line-height: 1.6;">
                <li>Medical recoveries and rehabilitation journeys.</li>
                <li>Animals learning to walk again.</li>
                <li>Progress of paralysis and disability cases.</li>
                <li>Long-term treatment and special-care residents.</li>
                <li>Animals successfully rehabilitated and returned to their original communities, wherever appropriate.</li>
            </ul>
            <p style="font-style: italic; color: #64748b;">Rehabilitation updates: Stories of animals who have recovered and those who continue to make progress.</p>
        </div>
    </div>
    
    [ntr_shelter_grid category="recovery-rehabilitation" limit="6"]
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section id="adoptions" class="ntr-shelter-section">
    <div class="ntr-section-header">
        <h2 class="ntr-section-title">3. Adoptions</h2>
        <div class="ntr-section-subtitle">From shelter residents to family members.</div>
        <div class="ntr-section-lead">
            <p>For some animals, the journey ends with a home of their own.</p>
            <p>Adoption gives rescued animals the opportunity to experience a life beyond shelter walls, with families who are willing to care for them and love them.</p>
            <p>This section celebrates our adopted animals and the people who chose to give them a home. We share adoption stories, photographs, updates from adoptive families, and the journeys that brought them together.</p>
            <p style="font-style: italic; color: #64748b;">Adoption updates: Meet the animals who have found their forever homes and celebrate every new beginning with us.</p>
        </div>
    </div>
    
    [ntr_shelter_grid category="adoptions" limit="6"]
</section>
<!-- /wp:html -->

<!-- wp:html -->
<div id="waiting-for-a-family" class="ntr-waiting-family-box">
    <div style="text-align:center;max-width:760px;margin:0 auto 28px auto;">
        <span style="font-size:2.2rem;display:inline-block;margin-bottom:8px;" aria-hidden="true">🐶</span>
        <h2 style="font-size:clamp(1.7rem, 3vw, 2.3rem);font-weight:800;color:#92400e;margin:0 0 10px 0;">Dogs Still Waiting for a Family</h2>
        <p style="font-size:1.1rem;color:#78350f;line-height:1.6;margin:0;">These rescued dogs are healthy, vaccinated, and ready to bring love into a forever home. Meet them and reach out to start the adoption process.</p>
    </div>
    
    [ntr_shelter_grid category="waiting-for-a-family" limit="9"]
    
    <div style="text-align:center;margin-top:28px;">
        [ntr_whatsapp_cta type="adopt" label="Inquire About Adopting a Dog" class="ntr-btn-whatsapp"]
    </div>
</div>
<!-- /wp:html -->

<!-- wp:html -->
<section id="lifelong-residents" class="ntr-shelter-section">
    <div class="ntr-section-header">
        <h2 class="ntr-section-title">4. Our Lifelong Residents</h2>
        <div class="ntr-section-subtitle">Not every animal gets adopted. Every animal still deserves a home.</div>
        <div class="ntr-section-lead">
            <p>Some animals cannot be rehabilitated back to the streets. Some are too old, too disabled, too medically vulnerable, or too traumatised to survive independently.</p>
            <p>For them, our shelter becomes their permanent home. These are the animals who may never have an adoption story, but they have a place, a name, a routine, and people who care for them.</p>
            <p>This section introduces our lifelong residents, their individual needs, their personalities, and the care they receive every day.</p>
            <div class="ntr-lifelong-quote">
                They are not waiting to be adopted. They are already home.
            </div>
        </div>
    </div>
    
    [ntr_shelter_grid category="lifelong-residents" limit="6"]
    
    <div style="margin-top:24px;">
        <a href="/donate/" class="ntr-btn ntr-btn-donate">💛 Sponsor a Lifelong Resident's Care</a>
    </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<div id="memorial" class="ntr-memorial-box">
    <div class="ntr-section-header">
        <h2 class="ntr-section-title" style="color:#334155;">5. The Ones We Couldn't Save</h2>
        <div class="ntr-memorial-lead">Some stories don't have happy endings. They still deserve to be remembered.</div>
        <div class="ntr-section-lead">
            <p>Despite our best efforts, not every animal survives. Some arrive too late. Some have suffered injuries or illnesses beyond recovery. And sometimes, even after days or weeks of treatment, we lose the fight.</p>
            <p>This section is dedicated to the animals we could not save. We remember their stories, acknowledge their suffering, and honour the lives that mattered, even if their time with us was brief.</p>
            <p style="font-weight:700;color:#1e293b;font-size:1.15rem;margin-top:14px;">They were not just rescue cases. They were lives. And they mattered.</p>
        </div>
    </div>
    
    [ntr_shelter_grid category="the-ones-we-couldnt-save" limit="6"]
</div>
<!-- /wp:html -->

<!-- wp:html -->
<section class="ntr-shelter-section" style="text-align:center;max-width:820px;margin:30px auto;">
    <h2 class="ntr-section-title">Follow Our Shelter Journey</h2>
    <p style="font-size:1.05rem;color:#475569;line-height:1.65;">Our shelter stories and updates are shared whenever there is something to tell. Some months bring new rescues, some bring recoveries, some bring adoptions, and some are simply about getting through another day of caring for hundreds of lives.</p>
    <p style="font-size:1.05rem;color:#475569;line-height:1.65;">We may not have a monthly report every month, but we believe in keeping our supporters connected to the work, the animals, and the realities of running a rescue shelter.</p>
    <p style="font-weight:700;color:#0f172a;font-size:1.1rem;margin:16px 0 24px 0;">Thank you for being a part of their journey.</p>
    <div>
        [ntr_instagram_link label="Follow Our Shelter Journey on Instagram"]
    </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<div id="free-opd" class="ntr-opd-callout-band">
    <div style="max-width:620px;">
        <span style="font-size:0.82rem;font-weight:700;text-transform:uppercase;color:#1d4ed8;letter-spacing:0.04em;">Accessible Veterinary Care</span>
        <h3 style="font-size:1.5rem;font-weight:800;color:#1e3a8a;margin:6px 0 10px 0;">Free Outpatient Department (OPD)</h3>
        <p style="color:#1e40af;margin:0;font-size:1rem;line-height:1.55;">Veterinary care should not be a privilege. We provide free consultations, wound care, basic treatment, and medication helping ~1,000 animals every month for economically disadvantaged families and community feeders.</p>
    </div>
    <div style="flex-shrink:0;">
        <a href="/free-opd/" class="ntr-btn" style="background:#1d4ed8;color:#ffffff !important;padding:12px 24px;font-size:1rem;">Learn More About Free OPD &rarr;</a>
    </div>
</div>
<!-- /wp:html -->"""


def generate_free_opd_content():
    return """<!-- wp:html -->
<div class="ntr-page-hero">
    <h1>Free Outpatient Department (OPD)</h1>
    <div class="ntr-hero-subtitle">Veterinary Care Should Not Be a Privilege.</div>
    <div class="ntr-hero-body">
        <p>For many families, the love and responsibility they have towards their animals are not limited by their willingness to care, but by their ability to afford veterinary treatment.</p>
        <p>At Nawabi Tails Rescue Foundation, we believe that no animal should have to suffer or go without medical attention simply because their caregiver cannot afford a veterinary consultation or treatment.</p>
        <p>Our Free Outpatient Department (OPD) provides accessible veterinary care to animals belonging to economically disadvantaged families, as well as community animals brought in by local feeders and caregivers.</p>
    </div>
    <div>
        <div class="ntr-metric-pill">
            <span style="font-size:1.2rem;" aria-hidden="true">🩺</span>
            <span>~1,000 Animals Helped Every Month</span>
        </div>
    </div>
</div>
<!-- /wp:html -->

<!-- wp:html -->
<section style="margin:40px 0;">
    <h2 class="ntr-section-title" style="text-align:center;">What We Provide</h2>
    <p style="text-align:center;max-width:800px;margin:0 auto 28px auto;color:#475569;font-size:1.05rem;line-height:1.65;">
        Through our OPD, we provide free consultations, basic medical treatment, wound care, medication, and veterinary assistance to animals who would otherwise have limited access to healthcare.
    </p>

    <div class="ntr-service-cards">
        <div class="ntr-service-card">
            <div class="ntr-service-icon" aria-hidden="true">🩺</div>
            <h4>Free Consultations</h4>
            <p>Thorough clinical examinations, temperature and vitals checks, and expert medical evaluations by qualified professionals.</p>
        </div>
        <div class="ntr-service-card">
            <div class="ntr-service-icon" aria-hidden="true">🩹</div>
            <h4>Wound Care &amp; Dressing</h4>
            <p>Antiseptic cleaning, wound dressing, maggot infestation treatment, and regular follow-up dressing sessions.</p>
        </div>
        <div class="ntr-service-card">
            <div class="ntr-service-icon" aria-hidden="true">💊</div>
            <h4>Medication &amp; Basic Treatment</h4>
            <p>Treatment for minor infections, skin ailments, fever, dehydration, parasites, and basic pharmaceutical support.</p>
        </div>
        <div class="ntr-service-card">
            <div class="ntr-service-icon" aria-hidden="true">🏥</div>
            <h4>Guidance for Advanced Cases</h4>
            <p>Cases requiring advanced diagnostics, hospitalisation, or specialized procedures are assessed and guided accordingly.</p>
        </div>
    </div>

    <div style="background:#f8fafc;border-left:4px solid #0284c7;border-radius:8px;padding:20px;margin-top:24px;">
        <p style="margin:0;font-size:1rem;color:#334155;line-height:1.65;">
            From minor infections and skin conditions to injuries, illnesses, and other medical concerns, our team works to ensure that animals receive timely attention and appropriate care. For us, this initiative is about more than providing free treatment. It is about supporting responsible caregivers, reducing preventable suffering, and making veterinary healthcare accessible to communities that are often left out. Because an animal's right to healthcare should never depend on the financial condition of the person caring for them.
        </p>
    </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="ntr-info-card">
    <div class="ntr-info-card-header">
        <span style="font-size:1.6rem;" aria-hidden="true">👥</span>
        <h3>Who Can Access Our Free OPD?</h3>
    </div>
    <ul class="ntr-check-list">
        <li>
            <span class="ntr-check-icon">&#10003;</span>
            <div><strong>Economically Disadvantaged Families:</strong> Pet parents and families who cannot afford private veterinary clinics or costly treatment bills for their companions.</div>
        </li>
        <li>
            <span class="ntr-check-icon">&#10003;</span>
            <div><strong>Community Caregivers &amp; Local Feeders:</strong> Compassionate individuals looking after street dogs, community animals, or rescue cases in their neighborhoods across Lucknow.</div>
        </li>
    </ul>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<div class="ntr-location-box">
    <div class="ntr-info-card-header" style="border-bottom:none;padding-bottom:0;">
        <span style="font-size:1.8rem;" aria-hidden="true">📍</span>
        <div>
            <h3 style="margin:0 0 4px 0;">Location, Timings &amp; Contact</h3>
            <p style="margin:0;color:#64748b;font-size:0.95rem;">Please reach out in advance to confirm daily OPD schedules and doctor availability.</p>
        </div>
    </div>
    
    <div style="margin:20px 0;display:grid;grid-template-columns:1fr;gap:16px;">
        <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:8px;padding:16px;">
            <div style="font-size:0.8rem;font-weight:700;text-transform:uppercase;color:#64748b;margin-bottom:4px;">Shelter Address</div>
            <address style="font-style:normal;font-size:1.05rem;color:#1e293b;line-height:1.5;font-weight:500;">
                Nawabi Tails Rescue Foundation<br>
                Sandhu Farms Road, Makhdoompur Kaithi,<br>
                Lucknow, Uttar Pradesh 226301
            </address>
        </div>
        
        <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:8px;padding:16px;">
            <div style="font-size:0.8rem;font-weight:700;text-transform:uppercase;color:#64748b;margin-bottom:4px;">Contact &amp; Helpline</div>
            <div style="font-size:1.15rem;font-weight:700;color:#1e293b;">
                Phone: <a href="tel:+917905934763" style="color:var(--ast-global-color-0,#2563eb);text-decoration:none;">+91 7905934763</a>
            </div>
        </div>
    </div>

    <div class="ntr-btn-group">
        [ntr_whatsapp_cta type="opd" label="Message Us on WhatsApp for OPD Timings" class="ntr-btn-whatsapp"]
        <a href="https://maps.google.com/?q=Nawabi+Tails+Rescue+Foundation,+Sandhu+Farms+Road,+Makhdoompur+Kaithi,+Lucknow,+Uttar+Pradesh+226301" target="_blank" rel="noopener noreferrer" class="ntr-btn ntr-btn-maps">
            📍 Open in Google Maps
        </a>
        <a href="/donate/" class="ntr-btn ntr-btn-donate">
            💛 Support Free OPD Care
        </a>
    </div>
</div>
<!-- /wp:html -->

<!-- wp:html -->
<div style="background:linear-gradient(135deg,#f8fafc 0%,#eff6ff 100%);border-left:5px solid #0284c7;border-radius:12px;padding:36px;margin:36px 0;text-align:center;box-shadow:0 6px 20px rgba(0,0,0,0.04);">
    <span style="font-size:2rem;margin-bottom:8px;display:inline-block;" aria-hidden="true">🐾</span>
    <h3 style="font-size:1.6rem;font-weight:800;color:#1e293b;margin:0 0 14px 0;">Our Belief</h3>
    <p style="font-size:1.15rem;color:#334155;line-height:1.65;font-weight:500;margin:0 auto 16px auto;max-width:750px;">
        "We want to build a community where people are encouraged to care for animals, knowing that financial limitations will not automatically put medical help beyond their reach."
    </p>
    <div style="font-size:1.25rem;font-weight:800;color:#0369a1;letter-spacing:-0.01em;">
        Free treatment. Compassionate care. No animal left behind.
    </div>
</div>
<!-- /wp:html -->"""


if __name__ == "__main__":
    os.makedirs(".backup", exist_ok=True)
    
    shelter_html = generate_our_shelter_content()
    with open(".backup/our_shelter.html", "w") as f:
        f.write(shelter_html)
    print(f"Generated .backup/our_shelter.html ({len(shelter_html)} bytes)")

    opd_html = generate_free_opd_content()
    with open(".backup/free_opd.html", "w") as f:
        f.write(opd_html)
    print(f"Generated .backup/free_opd.html ({len(opd_html)} bytes)")
