#!/usr/bin/env python3
"""
build_what_we_do_and_cruelty.py
Generates clean Gutenberg/Spectra-compatible HTML content for:
1. What We Do (/what-we-do/)
2. Report Animal Cruelty (/report-cruelty/)
"""

import os

def generate_what_we_do_content():
    return """<!-- wp:html -->
<div class="ntr-page-hero">
    <h1>Our Projects</h1>
    <div class="ntr-hero-subtitle">Creating a More Compassionate World for Animals</div>
    <div class="ntr-hero-body">
        <p>At Nawabi Tails Rescue Foundation, our work extends beyond shelter rescues. We believe in building systemic, long-term solutions that address animal suffering at its root—through awareness in classrooms and neighborhoods, systematic birth control, widespread disease prevention, and active community empowerment.</p>
    </div>
</div>

<nav class="ntr-anchor-nav-wrapper" aria-label="Projects navigation">
    <div class="ntr-anchor-pills">
        <a href="#compassionate-lucknow" class="ntr-pill-link">1. Compassionate Lucknow</a>
        <a href="#sterilization" class="ntr-pill-link">2. Sterilization Program</a>
        <a href="#vaccination" class="ntr-pill-link">3. Vaccination Program</a>
        <a href="#community-outreach" class="ntr-pill-link">4. Community Outreach</a>
        <a href="/free-opd/" class="ntr-pill-link" style="background:#eff6ff;border-color:#bfdbfe;color:#1e40af !important;font-weight:700;">🩺 Free OPD</a>
    </div>
</nav>

[ntr_impact_strip]
<!-- /wp:html -->

<!-- wp:html -->
<section id="compassionate-lucknow" class="ntr-shelter-section">
    <div class="ntr-section-header">
        <span style="display:inline-block;background:#eff6ff;color:#1d4ed8;font-size:0.75rem;font-weight:700;letter-spacing:0.05em;text-transform:uppercase;padding:4px 12px;border-radius:20px;margin-bottom:8px;">Project 01</span>
        <h2 class="ntr-section-title">1. Compassionate Lucknow</h2>
        <div class="ntr-section-subtitle">Taking compassion where it is needed most.</div>
        
        <div class="ntr-section-lead">
            <p>Animal welfare cannot remain limited to people who already understand or care about it. It needs to reach schools, colleges, villages, neighbourhoods, and communities where animals are often overlooked and their suffering goes unnoticed.</p>
            <p><strong>Compassionate Lucknow</strong> is our initiative to build awareness, encourage responsible coexistence, and make animal welfare a shared community responsibility.</p>
            <p>Through this project, we reach out to schools and colleges to engage with young minds and introduce them to animal welfare, responsible pet parenting, compassion towards community animals, rabies prevention, and the importance of sterilization and vaccination.</p>
            <p>Our outreach also extends to villages and underserved areas where access to veterinary care and awareness about animal welfare can be limited. We engage with local residents, feeders, caregivers, and community members to address concerns, encourage humane treatment, and help animals receive the care they deserve.</p>
            <p>We believe that compassion must reach the places where nobody goes to speak for animals. Whether it is a classroom, a village, a crowded neighbourhood, or an overlooked community, our goal is to make animal welfare visible, accessible, and actionable.</p>
        </div>
        
        <div style="background:#fefce8;border-left:4px solid #eab308;border-radius:8px;padding:16px 20px;margin-top:20px;">
            <p style="margin:0;font-size:1.1rem;color:#854d0e;font-weight:600;">
                <strong>Our vision:</strong> <em>A Lucknow where compassion towards animals becomes a part of everyday life.</em>
            </p>
        </div>
    </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section id="sterilization" class="ntr-shelter-section">
    <div class="ntr-section-header">
        <span style="display:inline-block;background:#fef3c7;color:#92400e;font-size:0.75rem;font-weight:700;letter-spacing:0.05em;text-transform:uppercase;padding:4px 12px;border-radius:20px;margin-bottom:8px;">Project 02</span>
        <h2 class="ntr-section-title">2. Sterilization Program</h2>
        <div class="ntr-section-subtitle">Responsible population management. A better future for community dogs.</div>
        
        <div class="ntr-section-lead">
            <p>Humane and systematic sterilization is one of the most important long-term measures for managing community dog populations and preventing the cycle of unwanted births, abandonment, and suffering. At Nawabi Tails, we work through multiple channels to ensure that sterilization reaches dogs across Lucknow, including those who are rescued, rehabilitated, or cared for by local feeders.</p>
        </div>

        <h3 style="font-size:1.25rem;font-weight:700;color:#0f172a;margin:28px 0 16px 0;">Our Four Key Approaches</h3>
        
        <div class="ntr-service-cards">
            <div class="ntr-service-card">
                <div class="ntr-service-icon" aria-hidden="true">🤝</div>
                <h4>1. Collaboration with HWA</h4>
                <p>Through our collaboration with Humane World for Animals (HWA), we help facilitate sterilization of community dogs as part of ongoing animal birth control efforts in the city.</p>
            </div>
            <div class="ntr-service-card">
                <div class="ntr-service-icon" aria-hidden="true">🏥</div>
                <h4>2. Before Rehabilitation</h4>
                <p>Dogs admitted to our shelter who recover from injuries, illnesses, or other medical conditions are referred for sterilization before being rehabilitated back to their original locations, wherever medically appropriate.</p>
            </div>
            <div class="ntr-service-card">
                <div class="ntr-service-icon" aria-hidden="true">🍲</div>
                <h4>3. Supporting Local Feeders</h4>
                <p>We coordinate with community feeders and caregivers across Lucknow who identify dogs in their respective areas that need sterilization. By working with people who already know and care for these animals, we can extend our reach into different neighbourhoods.</p>
            </div>
            <div class="ntr-service-card">
                <div class="ntr-service-icon" aria-hidden="true">🐕</div>
                <h4>4. Rescued Pedigree Dogs</h4>
                <p>Rescued pet and pedigree dogs are also included in our sterilization efforts. We coordinate with private veterinary practitioners to ensure these animals receive appropriate procedures and care.</p>
            </div>
        </div>

        <div class="ntr-rescue-count-badge" style="background:#f0fdf4;border-color:#bbf7d0;border-left-color:#16a34a;color:#166534;margin:24px 0;">
            <span style="font-size:1.6rem;" aria-hidden="true">⭐</span>
            <div>
                <strong>Through these combined efforts, Nawabi Tails has facilitated the sterilization of approximately 1,200 dogs across Lucknow in two years.</strong>
            </div>
        </div>

        <p style="font-size:1.02rem;color:#475569;line-height:1.65;margin:16px 0;">
            We believe that animal birth control must be humane, systematic, and community-driven. Sterilization is not merely about population management; it is about preventing future suffering and creating healthier communities for animals and people alike.
        </p>

        <div style="margin-top:20px;">
            <a href="/donate/" class="ntr-btn ntr-btn-donate">💛 Sponsor a Sterilization</a>
        </div>
    </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section id="vaccination" class="ntr-shelter-section">
    <div class="ntr-section-header">
        <span style="display:inline-block;background:#f0fdf4;color:#15803d;font-size:0.75rem;font-weight:700;letter-spacing:0.05em;text-transform:uppercase;padding:4px 12px;border-radius:20px;margin-bottom:8px;">Project 03</span>
        <h2 class="ntr-section-title">3. Vaccination Program</h2>
        <div class="ntr-section-subtitle">Prevention is protection. Every vaccination matters.</div>
        
        <div class="ntr-section-lead">
            <p>Preventing disease is as important as treating it. Vaccination protects individual animals, reduces the spread of infectious diseases, and plays a vital role in creating healthier communities. Our vaccination program focuses on making essential vaccines accessible to community dogs across Lucknow, particularly those who may otherwise never receive preventive veterinary care.</p>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:20px;margin:24px 0;">
            <div style="background:#ffffff;border:1px solid #e2e8f0;border-left:4px solid #0284c7;border-radius:10px;padding:22px;box-shadow:0 4px 14px rgba(0,0,0,0.03);">
                <h4 style="font-size:1.15rem;font-weight:700;color:#0f172a;margin:0 0 8px 0;">1. Community-Led Vaccination Requests</h4>
                <p style="font-size:0.95rem;color:#475569;line-height:1.55;margin:0;">Local feeders and animal caregivers contact our rescue services when dogs in their neighbourhood need vaccination. We coordinate with them to facilitate vaccination drives and ensure that community dogs receive essential protection.</p>
            </div>
            <div style="background:#ffffff;border:1px solid #e2e8f0;border-left:4px solid #16a34a;border-radius:10px;padding:22px;box-shadow:0 4px 14px rgba(0,0,0,0.03);">
                <h4 style="font-size:1.15rem;font-weight:700;color:#0f172a;margin:0 0 8px 0;">2. Coordinated Vaccination Initiatives</h4>
                <p style="font-size:0.95rem;color:#475569;line-height:1.55;margin:0;">We organize and support vaccination efforts across different areas of the city, focusing on both core canine protection and rabies prevention.</p>
            </div>
        </div>

        <h3 style="font-size:1.2rem;font-weight:700;color:#0f172a;margin:24px 0 12px 0;">Vaccines Covered</h3>
        
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:16px;margin-bottom:24px;">
            <div style="background:#f8fafc;border:1px solid #cbd5e1;border-radius:8px;padding:16px;">
                <div style="font-weight:800;font-size:1.05rem;color:#0f172a;margin-bottom:4px;">💉 9-in-1 Vaccination</div>
                <div style="font-size:0.92rem;color:#475569;line-height:1.45;">Protection against several major infectious canine diseases (Distemper, Parvovirus, Hepatitis, Leptospirosis, Parainfluenza, and more).</div>
            </div>
            <div style="background:#f8fafc;border:1px solid #cbd5e1;border-radius:8px;padding:16px;">
                <div style="font-weight:800;font-size:1.05rem;color:#0f172a;margin-bottom:4px;">🛡️ Anti-Rabies Vaccination</div>
                <div style="font-size:0.92rem;color:#475569;line-height:1.45;">Essential protection against rabies, a fatal viral disease that threatens both animals and humans.</div>
            </div>
        </div>

        <div class="ntr-rescue-count-badge" style="background:#eff6ff;border-color:#bfdbfe;border-left-color:#2563eb;color:#1e40af;margin:20px 0;">
            <span style="font-size:1.6rem;" aria-hidden="true">💉</span>
            <div>
                <strong>Over the past two years, Nawabi Tails has successfully vaccinated more than 3,000 dogs through its community vaccination efforts.</strong>
            </div>
        </div>

        <p style="font-size:1.02rem;color:#475569;line-height:1.65;margin:16px 0;">
            We believe that vaccination should not be a privilege limited to owned pets. Every dog, whether living in a home or on the streets, deserves access to preventive healthcare.
        </p>

        <div style="margin-top:20px;">
            [ntr_whatsapp_cta type="vaccine" label="Request a Community Vaccination Drive" class="ntr-btn-whatsapp"]
        </div>
    </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section id="community-outreach" class="ntr-shelter-section">
    <div class="ntr-section-header">
        <span style="display:inline-block;background:#fdf2f8;color:#9d174d;font-size:0.75rem;font-weight:700;letter-spacing:0.05em;text-transform:uppercase;padding:4px 12px;border-radius:20px;margin-bottom:8px;">Project 04</span>
        <h2 class="ntr-section-title">4. Community Outreach</h2>
        <div class="ntr-section-subtitle">Animal welfare begins with the community.</div>
        
        <div class="ntr-section-lead">
            <p>The future of community animals depends on the people who live alongside them. Feeders, residents, caregivers, local authorities, veterinarians, and volunteers all have an important role to play in creating safer environments for animals. Our Community Outreach initiative focuses on building these connections and making animal welfare a collective responsibility.</p>
            <p>We work directly with local feeders and caregivers to understand the needs of animals in their areas, coordinate medical assistance, facilitate vaccinations and sterilizations, and respond to reports of injured, sick, or distressed animals.</p>
        </div>

        <div class="ntr-info-card" style="margin:24px 0;">
            <div class="ntr-info-card-header">
                <span style="font-size:1.5rem;" aria-hidden="true">🤝</span>
                <h3>Our outreach efforts also include:</h3>
            </div>
            <ul class="ntr-check-list">
                <li><span class="ntr-check-icon">&#10003;</span><div>Helping community members access veterinary care and guidance.</div></li>
                <li><span class="ntr-check-icon">&#10003;</span><div>Connecting feeders with rescue, treatment, sterilization, and vaccination support.</div></li>
                <li><span class="ntr-check-icon">&#10003;</span><div>Encouraging responsible and humane feeding practices.</div></li>
                <li><span class="ntr-check-icon">&#10003;</span><div>Promoting peaceful coexistence between people and community animals.</div></li>
                <li><span class="ntr-check-icon">&#10003;</span><div>Creating awareness about animal cruelty, abandonment, and responsible pet parenting.</div></li>
                <li><span class="ntr-check-icon">&#10003;</span><div>Encouraging citizens to report cruelty and participate in animal welfare initiatives.</div></li>
                <li><span class="ntr-check-icon">&#10003;</span><div>Building a network of people willing to take responsibility for animals in their neighbourhoods.</div></li>
            </ul>
        </div>

        <p style="font-size:1.02rem;color:#475569;line-height:1.65;">
            We recognize that no single organization can address every animal welfare concern in a city. Real change happens when communities are empowered to act, when caregivers are supported, and when people understand that community animals are also part of our shared environment. Our aim is not simply to respond when something goes wrong. It is to build communities where animals are safer, healthier, and treated with dignity. Because protecting animals cannot be the responsibility of a few. It has to become a collective effort.
        </p>
    </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<div style="background:linear-gradient(135deg,#f8fafc 0%,#eff6ff 100%);border-left:5px solid var(--ast-global-color-0,#2563eb);border-radius:12px;padding:36px;margin:36px 0;text-align:center;box-shadow:0 6px 20px rgba(0,0,0,0.04);">
    <span style="font-size:2rem;margin-bottom:8px;display:inline-block;" aria-hidden="true">🐾</span>
    <h3 style="font-size:1.6rem;font-weight:800;color:#1e293b;margin:0 0 14px 0;">Our Belief</h3>
    <p style="font-size:1.15rem;color:#334155;line-height:1.65;font-weight:500;margin:0 auto 20px auto;max-width:750px;">
        "Every rescue matters. Every vaccination matters. Every sterilization matters. Every person who chooses compassion makes a difference. At Nawabi Tails, we are working towards a future where animal welfare is not an isolated act of kindness, but an everyday community commitment."
    </p>
    <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:14px;">
        <a href="/our-shelter/" class="ntr-btn" style="background:var(--ast-global-color-0,#2563eb);color:#ffffff!important;">Explore Our Shelter &rarr;</a>
        <a href="/report-cruelty/" class="ntr-btn ntr-btn-emergency">🚨 Report Animal Cruelty</a>
    </div>
</div>
<!-- /wp:html -->"""


def generate_report_cruelty_content():
    return """<!-- wp:html -->
<div class="ntr-emergency-banner">
    <div style="display:flex;align-items:center;gap:12px;">
        <span style="font-size:1.8rem;" aria-hidden="true">🚨</span>
        <div>
            <strong style="font-size:1.15rem;color:#991b1b;display:block;">Animal in immediate danger right now?</strong>
            <span style="color:#7f1d1d;font-size:0.95rem;">Do not wait for an NGO. Call emergency police assistance immediately.</span>
        </div>
    </div>
    <a href="tel:112" class="ntr-btn ntr-btn-emergency" style="font-size:1.05rem;padding:12px 24px;">
        📞 Call Police Emergency Helpline: 112
    </a>
</div>

<div class="ntr-page-hero" style="background:linear-gradient(135deg, #fff1f2 0%, #ffffff 100%);border-color:#fecdd3;">
    <h1>Report Animal Cruelty</h1>
    <div class="ntr-hero-subtitle" style="color:#be123c;">Don't look away. Speak up. Take action.</div>
    <div class="ntr-hero-body">
        <p>Every act of cruelty deserves attention. Whether it is physical abuse, poisoning, deliberate injury, abandonment, neglect, illegal confinement, or any other form of animal abuse, reporting it is the first step towards seeking justice.</p>
        <p>At Nawabi Tails Rescue Foundation, we believe that witnessing cruelty comes with a responsibility to act. We work to help citizens report incidents, document evidence, and take appropriate steps towards intervention through the relevant authorities.</p>
        <p style="font-weight:700;color:#9f1239;font-size:1.1rem;margin-top:10px;">If you have witnessed animal cruelty, don't ignore it. Report it.</p>
    </div>
</div>

<nav class="ntr-anchor-nav-wrapper" aria-label="Cruelty reporting sections">
    <div class="ntr-anchor-pills">
        <a href="#before-you-report" class="ntr-pill-link">Before You Report</a>
        <a href="#happening-now" class="ntr-pill-link" style="background:#fee2e2;border-color:#fca5a5;color:#991b1b !important;font-weight:700;">1. Happening Now</a>
        <a href="#fir-filed" class="ntr-pill-link">2. FIR Already Filed</a>
        <a href="#witnessed" class="ntr-pill-link">3. Witnessed (No FIR Yet)</a>
        <a href="#legal-resources" class="ntr-pill-link" style="background:#eff6ff;border-color:#bfdbfe;color:#1e40af !important;">⚖️ Laws &amp; Legal Resources</a>
    </div>
</nav>
<!-- /wp:html -->

<!-- wp:html -->
<section id="before-you-report" class="ntr-shelter-section">
    <div class="ntr-section-header">
        <h2 class="ntr-section-title">Before You Report: Document What You See</h2>
        <p class="ntr-section-lead">Evidence can make a significant difference when a cruelty complaint is investigated. If possible, collect the following information:</p>
    </div>

    <ul class="ntr-check-list" style="margin:20px 0;">
        <li><span class="ntr-check-icon">📸</span><div><strong>Photographs or videos:</strong> Record the act of cruelty, the condition of the animal, or any visible evidence of abuse.</div></li>
        <li><span class="ntr-check-icon">📍</span><div><strong>Exact location:</strong> Share the complete address, Google Maps location, or nearby landmarks.</div></li>
        <li><span class="ntr-check-icon">🕒</span><div><strong>Date and time:</strong> Mention when the incident took place. If it is ongoing or recurring, mention that too.</div></li>
        <li><span class="ntr-check-icon">📝</span><div><strong>Details of the incident:</strong> Explain what happened, how the animal was harmed, and whether the cruelty is continuing.</div></li>
        <li><span class="ntr-check-icon">👤</span><div><strong>Details of the person involved:</strong> If known, share their name, address, vehicle number, or other identifying details.</div></li>
        <li><span class="ntr-check-icon">👥</span><div><strong>Witness information:</strong> If other people witnessed the incident, their accounts may help support the complaint.</div></li>
    </ul>

    <div class="ntr-callout-box" style="border-left-color:#dc2626;background:#fef2f2;">
        <strong style="color:#991b1b;display:block;margin-bottom:6px;font-size:1.05rem;">⚠️ Please remember:</strong>
        <p style="color:#7f1d1d;margin:0;line-height:1.55;">
            Do not put yourself or the animal at further risk to collect evidence. Do not confront the accused if doing so could put you in danger. Preserve original photographs and videos without editing them.
        </p>
    </div>

    <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:20px;margin-top:20px;">
        <h4 style="margin:0 0 8px 0;font-size:1.1rem;color:#0f172a;">Don't have photographs or videos?</h4>
        <p style="margin:0;color:#475569;font-size:0.95rem;line-height:1.55;">
            You can still report an incident even if you do not have visual evidence. A witness account and accurate details can help initiate the reporting process. However, without supporting evidence or independent witnesses, establishing the facts and pursuing legal action may become more difficult. No particular outcome can be guaranteed.
        </p>
    </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section style="margin:36px 0;">
    <h2 class="ntr-section-title" style="text-align:center;margin-bottom:12px;">How to Report an Incident</h2>
    <p style="text-align:center;max-width:760px;margin:0 auto 30px auto;color:#64748b;font-size:1.05rem;">
        Choose the pathway below that best matches your current situation:
    </p>

    <!-- Pathway 1 -->
    <div id="happening-now" class="ntr-pathway-card ntr-pathway-urgent">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
            <span style="display:inline-block;background:#dc2626;color:#ffffff;font-size:0.75rem;font-weight:700;letter-spacing:0.04em;text-transform:uppercase;padding:4px 10px;border-radius:16px;">Pathway 1 &bull; Immediate Action</span>
        </div>
        <h3 style="font-size:1.45rem;font-weight:800;color:#991b1b;margin:0 0 6px 0;">1. The Cruelty Is Happening Right Now</h3>
        <p style="color:#b91c1c;font-weight:600;font-size:1.05rem;margin:0 0 14px 0;">Animal in immediate danger? Act first. Contact the police.</p>
        
        <p style="color:#334155;line-height:1.6;font-size:1rem;">
            If you are witnessing an animal being beaten, tortured, poisoned, injured, or subjected to any ongoing act of cruelty, <strong>do not wait to contact an NGO. Call the police immediately.</strong>
        </p>

        <div style="background:#ffffff;border:1px solid #fca5a5;border-radius:10px;padding:20px;margin:18px 0;">
            <div style="font-weight:700;color:#991b1b;margin-bottom:10px;font-size:1.05rem;">Immediate Action Steps:</div>
            <ol style="margin:0 0 16px 20px;color:#334155;line-height:1.6;font-size:0.95rem;">
                <li>Call the Police Emergency Helpline: <a href="tel:112" style="font-weight:800;color:#dc2626;text-decoration:none;">112</a>.</li>
                <li>Report the incident and provide the exact location and landmarks.</li>
                <li>Explain that an animal is being subjected to cruelty and needs immediate police intervention.</li>
                <li>Request police assistance at the location right away.</li>
                <li>If it is safe, record the incident and preserve the evidence. Do not put yourself in danger or attempt an unsafe physical confrontation.</li>
            </ol>
            <a href="tel:112" class="ntr-btn ntr-btn-emergency" style="font-size:1rem;padding:10px 22px;">
                📞 Call 112 Right Now
            </a>
        </div>

        <p style="color:#475569;line-height:1.6;font-size:0.95rem;">
            Once you have contacted the police and taken the first steps, inform Nawabi Tails Rescue Foundation through WhatsApp. Share the location, available evidence, and details of the incident so that we can guide you regarding the next steps. Your immediate action can make the difference between an animal receiving help and continued suffering.
        </p>

        <div style="margin-top:16px;">
            [ntr_whatsapp_cta type="cruelty-live" label="Send Live Incident Details on WhatsApp" class="ntr-btn-emergency"]
        </div>
    </div>

    <!-- Pathway 2 -->
    <div id="fir-filed" class="ntr-pathway-card">
        <span style="display:inline-block;background:#eff6ff;color:#1e40af;font-size:0.75rem;font-weight:700;letter-spacing:0.04em;text-transform:uppercase;padding:4px 10px;border-radius:16px;margin-bottom:8px;">Pathway 2 &bull; Legal Follow-Up</span>
        <h3 style="font-size:1.35rem;font-weight:800;color:#0f172a;margin:0 0 10px 0;">2. You Have Already Filed an FIR or a Police Complaint</h3>
        <p style="color:#475569;line-height:1.6;font-size:1rem;">
            If you have already approached the police and an FIR or formal written police complaint has been registered, please share the following details with us:
        </p>
        
        <ul class="ntr-check-list" style="margin:16px 0;">
            <li><span class="ntr-check-icon">&#10003;</span><div>Copy or photograph of the FIR or written police complaint.</div></li>
            <li><span class="ntr-check-icon">&#10003;</span><div>FIR number or complaint acknowledgement/reference number (if available).</div></li>
            <li><span class="ntr-check-icon">&#10003;</span><div>Name and jurisdiction of the police station.</div></li>
            <li><span class="ntr-check-icon">&#10003;</span><div>Date when the complaint was filed.</div></li>
            <li><span class="ntr-check-icon">&#10003;</span><div>Exact location where the incident occurred.</div></li>
            <li><span class="ntr-check-icon">&#10003;</span><div>Photographs, videos, veterinary medical reports, or other supporting evidence.</div></li>
            <li><span class="ntr-check-icon">&#10003;</span><div>Your contact number and name for further communication.</div></li>
        </ul>

        <div style="background:#f8fafc;border-left:4px solid #3b82f6;padding:14px 16px;border-radius:4px;margin:16px 0;font-size:0.92rem;color:#334155;">
            Our team will review the information and get in touch with you regarding possible assistance and further steps. Please retain your original complaint, acknowledgement, and all supporting evidence for future reference.
        </div>

        <div style="margin-top:16px;">
            [ntr_whatsapp_cta type="cruelty-fir" label="Share FIR / Complaint Details on WhatsApp" class="ntr-btn-whatsapp"]
        </div>
    </div>

    <!-- Pathway 3 -->
    <div id="witnessed" class="ntr-pathway-card">
        <span style="display:inline-block;background:#fefce8;color:#854d0e;font-size:0.75rem;font-weight:700;letter-spacing:0.04em;text-transform:uppercase;padding:4px 10px;border-radius:16px;margin-bottom:8px;">Pathway 3 &bull; Guidance &amp; Support</span>
        <h3 style="font-size:1.35rem;font-weight:800;color:#0f172a;margin:0 0 10px 0;">3. You Have Witnessed Cruelty But Have Not Filed a Police Complaint</h3>
        <p style="color:#475569;line-height:1.6;font-size:1rem;">
            Not every witness knows how to approach the police or initiate a formal complaint. If you have witnessed animal cruelty but have not yet filed an FIR or written police complaint, you can still reach out to us.
        </p>

        <p style="font-weight:600;color:#1e293b;margin:14px 0 8px 0;">Please share as much of the following information as possible on WhatsApp:</p>
        <ul class="ntr-check-list" style="margin:12px 0;">
            <li><span class="ntr-check-icon">&#10003;</span><div>Your name and contact number.</div></li>
            <li><span class="ntr-check-icon">&#10003;</span><div>Exact location of the incident (landmarks, street address, or live location).</div></li>
            <li><span class="ntr-check-icon">&#10003;</span><div>Date and approximate time when you witnessed it.</div></li>
            <li><span class="ntr-check-icon">&#10003;</span><div>A detailed description of what happened.</div></li>
            <li><span class="ntr-check-icon">&#10003;</span><div>Photographs or videos (if available).</div></li>
            <li><span class="ntr-check-icon">&#10003;</span><div>Details of the person involved (if known).</div></li>
            <li><span class="ntr-check-icon">&#10003;</span><div>Whether the animal is currently injured, alive, or in immediate danger.</div></li>
        </ul>

        <div class="ntr-callout-box" style="margin:16px 0;">
            Our team will review the information and reach out to you to understand the incident and guide you on the appropriate course of action, including approaching the police and documenting the complaint. <strong>Please understand that reporting an incident to Nawabi Tails is not the same as filing a formal police complaint. Where police intervention is required, the matter must also be brought to the attention of the appropriate authorities.</strong>
        </div>

        <div style="margin-top:16px;">
            [ntr_whatsapp_cta type="cruelty-witness" label="Report Witnessed Cruelty on WhatsApp" class="ntr-btn-whatsapp"]
        </div>
    </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:28px;margin:36px 0;">
    <h3 style="font-size:1.3rem;font-weight:800;color:#0f172a;margin:0 0 10px 0;">A Note on Legal Action</h3>
    <p style="color:#475569;line-height:1.65;font-size:0.98rem;margin:0 0 12px 0;">
        Animal cruelty complaints may require police intervention, veterinary examination, documentation, witness statements, and other legal procedures. The nature of the incident and the evidence available determine the appropriate course of action.
    </p>
    <p style="color:#475569;line-height:1.65;font-size:0.98rem;margin:0 0 14px 0;">
        While Nawabi Tails Rescue Foundation will make reasonable efforts to guide and assist people reporting cruelty, we cannot guarantee police action, prosecution, or a particular legal outcome.
    </p>
    <p style="margin:0;font-size:0.95rem;color:#0f172a;font-weight:600;">
        For further information about animal welfare laws and the legal process, please refer to our <a href="#legal-resources" style="color:#2563eb;text-decoration:underline;">Laws &amp; Legal Resources</a> section below.
    </p>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section id="legal-resources" class="ntr-shelter-section">
    <div class="ntr-section-header">
        <span style="display:inline-block;background:#eff6ff;color:#1e40af;font-size:0.75rem;font-weight:700;letter-spacing:0.04em;text-transform:uppercase;padding:4px 10px;border-radius:16px;margin-bottom:8px;">Legal Framework</span>
        <h2 class="ntr-section-title">Laws &amp; Legal Resources</h2>
        <div class="ntr-section-subtitle">Know the legal protections available for animals in India.</div>
        <p class="ntr-section-lead">Indian law strictly prohibits cruelty against animals and grants specific protections to community animals and their caregivers. Familiarizing yourself with these provisions helps ensure prompt and lawful police action.</p>
    </div>

    <div class="ntr-law-grid">
        <div class="ntr-law-card">
            <span style="font-size:1.8rem;" aria-hidden="true">📜</span>
            <h4>1. PCA Act, 1960 (Section 11)</h4>
            <p><strong>The Prevention of Cruelty to Animals Act, 1960:</strong> Section 11 strictly prohibits beating, kicking, over-riding, over-driving, overloading, torturing, starving, administering poisonous substances, abandoning, or confining animals in cages or spaces without adequate ventilation, food, or water.</p>
            <p style="font-size:0.88rem;color:#64748b;margin-top:6px;">Covers all animals and mandates that animal owners or custodians must take all reasonable measures to ensure their well-being.</p>
        </div>

        <div class="ntr-law-card" style="border-left:4px solid #dc2626;">
            <span style="font-size:1.8rem;" aria-hidden="true">⚖️</span>
            <h4>2. Bharatiya Nyaya Sanhita (BNS), Section 325</h4>
            <p><strong>Mischief by Killing or Maiming Animals:</strong> Replaces Section 428/429 of the Indian Penal Code (IPC). Section 325 makes it a cognizable offense to commit mischief by killing, poisoning, maiming, or rendering useless any animal.</p>
            <div style="background:#fef2f2;border:1px solid #fecaca;padding:8px 12px;border-radius:6px;font-size:0.88rem;color:#991b1b;font-weight:700;margin-top:6px;">
                Punishment: Imprisonment of up to 5 years, or fine, or both. Police can arrest without a warrant.
            </div>
        </div>

        <div class="ntr-law-card">
            <span style="font-size:1.8rem;" aria-hidden="true">🐕</span>
            <h4>3. ABC Rules, 2023 &amp; Feeder Rights</h4>
            <p><strong>Animal Birth Control Rules, 2023:</strong> Community dogs cannot be relocated by citizens, resident welfare associations (RWAs), or municipal corporations. After sterilization and vaccination, dogs must be released back into the exact same locality/territory.</p>
            <p style="font-size:0.88rem;color:#64748b;margin-top:6px;"><strong>Feeder Rights:</strong> Delhi HC and Supreme Court rulings affirm the constitutional right to feed community animals peacefully. Harassing, threatening, or obstructing community animal feeders is a punishable offense under criminal law.</p>
        </div>

        <div class="ntr-law-card">
            <span style="font-size:1.8rem;" aria-hidden="true">📋</span>
            <h4>4. How to File a Police Complaint / FIR</h4>
            <ul style="padding-left:18px;margin:4px 0 0 0;line-height:1.55;font-size:0.92rem;">
                <li>Draft a clear written complaint addressed to the Station House Officer (SHO) of the local police station detailing date, time, location, facts, and accused details.</li>
                <li>Attach all unedited photographic/video evidence on a pen drive or printouts.</li>
                <li>Always request a stamped acknowledgment copy with a Dairy Number / NCR / FIR number.</li>
                <li>If an animal is injured or deceased, request an immediate veterinary medico-legal post-mortem or medical examination.</li>
            </ul>
        </div>
    </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<div style="background:linear-gradient(135deg,#fff1f2 0%,#ffffff 100%);border:2px solid #fecdd3;border-radius:14px;padding:36px;margin:36px 0;text-align:center;box-shadow:0 6px 20px rgba(0,0,0,0.04);">
    <span style="font-size:2.2rem;margin-bottom:8px;display:inline-block;" aria-hidden="true">📢</span>
    <h3 style="font-size:1.6rem;font-weight:800;color:#9f1239;margin:0 0 12px 0;">Speak Up for Those Who Cannot</h3>
    <p style="font-size:1.15rem;color:#334155;line-height:1.65;font-weight:500;margin:0 auto 16px auto;max-width:760px;">
        An animal cannot walk into a police station and report its own suffering. It depends on people who are willing to stand up, document what they witness, and take action.
    </p>
    <div style="font-size:1.25rem;font-weight:800;color:#be123c;">
        Don't be a silent witness. Be the reason someone gets help.
    </div>
</div>
<!-- /wp:html -->"""


if __name__ == "__main__":
    os.makedirs(".backup", exist_ok=True)
    
    what_html = generate_what_we_do_content()
    with open(".backup/what_we_do_updated.html", "w") as f:
        f.write(what_html)
    print(f"Generated .backup/what_we_do_updated.html ({len(what_html)} bytes)")

    cruelty_html = generate_report_cruelty_content()
    with open(".backup/report_cruelty.html", "w") as f:
        f.write(cruelty_html)
    print(f"Generated .backup/report_cruelty.html ({len(cruelty_html)} bytes)")
