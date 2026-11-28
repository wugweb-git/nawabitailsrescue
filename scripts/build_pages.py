#!/usr/bin/env python3
"""
Build updated homepage and about-us page markup with existing layout and photography preserved.
"""

import re

def build_homepage():
    with open(".backup/home_1040.html", "r") as f:
        content = f.read()

    # 1. Update Hero Buttons
    # Replace single button with Donate Now (/donate/) and Adopt Now (/our-shelter/#waiting-for-a-family)
    old_hero_btn_wrap = re.search(
        r'(<!-- wp:uagb/buttons \{"block_id":"436tfahr".*?-->.*?<!-- /wp:uagb/buttons -->)',
        content,
        re.DOTALL
    )
    if old_hero_btn_wrap:
        new_hero_btn_wrap = """<!-- wp:uagb/buttons {"block_id":"436tfahr","align":"left","gap":16} -->
<div class="wp-block-uagb-buttons uagb-buttons__outer-wrap uagb-block-436tfahr"><div class="uagb-buttons__wrap uagb-buttons-layout-wrap">
<!-- wp:uagb/buttons-child {"block_id":"ntr_hero_donate","label":"Donate Now","link":"/donate/","color":"#ffffff","background":"var(--ast-global-color-0)","hColor":"#ffffff","hBackground":"var(--ast-global-color-1)","btnBorderTopLeftRadius":4,"btnBorderTopRightRadius":4,"btnBorderBottomLeftRadius":4,"btnBorderBottomRightRadius":4,"btnBorderStyle":"none"} -->
<div class="wp-block-uagb-buttons-child uagb-buttons__outer-wrap uagb-block-ntr_hero_donate wp-block-button"><div class="uagb-button__wrapper"><a class="uagb-buttons-repeater wp-block-button__link" href="/donate/" role="button"><div class="uagb-button__link">Donate Now</div></a></div></div>
<!-- /wp:uagb/buttons-child -->

<!-- wp:uagb/buttons-child {"block_id":"ntr_hero_adopt","label":"Adopt Now","link":"/our-shelter/#waiting-for-a-family","color":"#ffffff","background":"transparent","hColor":"#ffffff","hBackground":"var(--ast-global-color-1)","btnBorderTopLeftRadius":4,"btnBorderTopRightRadius":4,"btnBorderBottomLeftRadius":4,"btnBorderBottomRightRadius":4,"btnBorderStyle":"solid","btnBorderColor":"#ffffff","btnBorderHColor":"var(--ast-global-color-1)","btnBorderTopWidth":2,"btnBorderRightWidth":2,"btnBorderBottomWidth":2,"btnBorderLeftWidth":2} -->
<div class="wp-block-uagb-buttons-child uagb-buttons__outer-wrap uagb-block-ntr_hero_adopt wp-block-button"><div class="uagb-button__wrapper"><a class="uagb-buttons-repeater wp-block-button__link ast-outline-button" href="/our-shelter/#waiting-for-a-family" role="button"><div class="uagb-button__link">Adopt Now</div></a></div></div>
<!-- /wp:uagb/buttons-child -->
</div></div>
<!-- /wp:uagb/buttons -->"""
        content = content.replace(old_hero_btn_wrap.group(1), new_hero_btn_wrap)

    # 2. Update Mission / Intro Section (Replace broken grammar & insert impact strip)
    old_mission_text = "Our mission into provide care, treatments and a chance of a better lives to the voiceless, We aim that one day we don’t have to."
    new_mission_headline = "Building a world where rescue isn't needed."
    content = content.replace(old_mission_text, new_mission_headline)

    old_mission_sub = "Join us in our efforts to create a compassionate society where animals are treated with dignity and respect. Together, we can make a difference and create a better world for all. Let's unite for animal welfare"
    new_mission_sub = "Nawabi Tails Rescue Foundation is a Lucknow-based animal welfare organization working to protect, treat, rehabilitate, and advocate for animals who are injured, abandoned, sick, or left without care. We rescue because lives matter. We work for a future where fewer lives need rescuing."
    content = content.replace(old_mission_sub, new_mission_sub)

    # Insert [ntr_impact_strip] right after the mission text advanced-heading block
    target_heading_end = '<!-- /wp:uagb/advanced-heading -->\n\n<!-- wp:uagb/container {"block_id":"f8de5bd7"'
    if target_heading_end in content:
        content = content.replace(
            target_heading_end,
            '<!-- /wp:uagb/advanced-heading -->\n\n<!-- wp:shortcode -->\n[ntr_impact_strip]\n<!-- /wp:shortcode -->\n\n<!-- wp:uagb/container {"block_id":"f8de5bd7"'
        )
    else:
        # Fallback search
        content = re.sub(
            r'(<div class="wp-block-uagb-advanced-heading uagb-block-bb557fff">.*?<!-- /wp:uagb/advanced-heading -->)',
            r'\1\n\n<!-- wp:shortcode -->\n[ntr_impact_strip]\n<!-- /wp:shortcode -->',
            content,
            flags=re.DOTALL
        )

    # 3. Add "Our Projects" 4-card overview section & "Our Shelter & Free OPD" 2-column spotlight
    # Place right before "Instagram Feed" container (block_id 62a4f8ca)
    insta_container_pattern = r'(<!-- wp:uagb/container \{"block_id":"62a4f8ca".*?<!-- wp:uagb/advanced-heading \{"block_id":"8388ddb7".*?Instagram Feed)'
    
    new_projects_and_spotlight_section = """<!-- wp:uagb/container {"block_id":"ntr_projects_root","topPaddingDesktop":60,"bottomPaddingDesktop":60,"leftPaddingDesktop":20,"rightPaddingDesktop":20,"isBlockRootParent":true} -->
<div class="wp-block-uagb-container uagb-block-ntr_projects_root alignfull uagb-is-root-container">
<div class="uagb-container-inner-blocks-wrap" style="max-width:1200px;margin:0 auto;">

<!-- SECTION HEADER: OUR PROJECTS -->
<!-- wp:uagb/advanced-heading {"block_id":"ntr_proj_h","headingAlign":"center","headSpace":12} -->
<div class="wp-block-uagb-advanced-heading uagb-block-ntr_proj_h" style="text-align:center;margin-bottom:36px;">
<p style="font-size:0.85rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:var(--ast-global-color-0,#2563eb);margin-bottom:6px;">Impact Across Lucknow</p>
<h2 class="uagb-heading-text" style="font-size:2.2rem;font-weight:800;color:var(--ast-global-color-2,#1e293b);margin-top:0;"><strong>Our Core Projects</strong></h2>
<p style="max-width:680px;margin:0 auto;font-size:1.05rem;color:#64748b;line-height:1.5;">Humane, systematic, and community-driven initiatives addressing animal welfare at scale across Lucknow.</p>
</div>
<!-- /wp:uagb/advanced-heading -->

<!-- 4-PROJECT CARDS GRID -->
<!-- wp:columns {"columns":4,"className":"ntr-projects-columns"} -->
<div class="wp-block-columns ntr-projects-columns" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:24px;margin-bottom:40px;">

<!-- Column 1: Compassionate Lucknow -->
<!-- wp:column -->
<div class="wp-block-column" style="background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;padding:24px;box-shadow:0 4px 14px rgba(0,0,0,0.04);display:flex;flex-direction:column;">
<div style="font-size:2rem;margin-bottom:12px;" aria-hidden="true">🏫</div>
<h3 style="font-size:1.2rem;font-weight:700;color:#1e293b;margin:0 0 10px 0;">Compassionate Lucknow</h3>
<p style="font-size:0.92rem;color:#64748b;line-height:1.5;flex-grow:1;margin-bottom:16px;">Reaching schools, colleges, villages, and residential neighborhoods to transform animal welfare into a shared community responsibility.</p>
<a href="/what-we-do/" style="font-weight:600;font-size:0.88rem;color:var(--ast-global-color-0,#2563eb);text-decoration:none;">Learn More &rarr;</a>
</div>
<!-- /wp:column -->

<!-- Column 2: Sterilization Program -->
<!-- wp:column -->
<div class="wp-block-column" style="background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;padding:24px;box-shadow:0 4px 14px rgba(0,0,0,0.04);display:flex;flex-direction:column;">
<div style="font-size:2rem;margin-bottom:12px;" aria-hidden="true">🐕</div>
<h3 style="font-size:1.2rem;font-weight:700;color:#1e293b;margin:0 0 10px 0;">Sterilization Program</h3>
<p style="font-size:0.92rem;color:#64748b;line-height:1.5;flex-grow:1;margin-bottom:16px;">Humane, systematic sterilization across 4 channels—including active collaboration with Humane World for Animals (HWA)—reaching ~1,200 dogs across Lucknow in 2 years.</p>
<a href="/what-we-do/" style="font-weight:600;font-size:0.88rem;color:var(--ast-global-color-0,#2563eb);text-decoration:none;">Learn More &rarr;</a>
</div>
<!-- /wp:column -->

<!-- Column 3: Vaccination Program -->
<!-- wp:column -->
<div class="wp-block-column" style="background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;padding:24px;box-shadow:0 4px 14px rgba(0,0,0,0.04);display:flex;flex-direction:column;">
<div style="font-size:2rem;margin-bottom:12px;" aria-hidden="true">💉</div>
<h3 style="font-size:1.2rem;font-weight:700;color:#1e293b;margin:0 0 10px 0;">Vaccination Program</h3>
<p style="font-size:0.92rem;color:#64748b;line-height:1.5;flex-grow:1;margin-bottom:16px;">Community-led requests and coordinated drives for 9-in-1 and anti-rabies immunizations, protecting 3,000+ community dogs over the past two years.</p>
<a href="/what-we-do/" style="font-weight:600;font-size:0.88rem;color:var(--ast-global-color-0,#2563eb);text-decoration:none;">Learn More &rarr;</a>
</div>
<!-- /wp:column -->

<!-- Column 4: Community Outreach -->
<!-- wp:column -->
<div class="wp-block-column" style="background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;padding:24px;box-shadow:0 4px 14px rgba(0,0,0,0.04);display:flex;flex-direction:column;">
<div style="font-size:2rem;margin-bottom:12px;" aria-hidden="true">🤝</div>
<h3 style="font-size:1.2rem;font-weight:700;color:#1e293b;margin:0 0 10px 0;">Community Outreach</h3>
<p style="font-size:0.92rem;color:#64748b;line-height:1.5;flex-grow:1;margin-bottom:16px;">Empowering street feeders, caregivers, local residents, and civic authorities to build safer, cruelty-free neighborhoods for community animals.</p>
<a href="/what-we-do/" style="font-weight:600;font-size:0.88rem;color:var(--ast-global-color-0,#2563eb);text-decoration:none;">Learn More &rarr;</a>
</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

<!-- SECTION: 2-COLUMN SPOTLIGHT (OUR SHELTER & FREE OPD) -->
<div style="margin-top:60px;padding-top:40px;border-top:1px solid #e2e8f0;">
<!-- wp:columns {"columns":2} -->
<div class="wp-block-columns" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:32px;">

<!-- Left Column: Our Shelter -->
<!-- wp:column -->
<div class="wp-block-column" style="background:linear-gradient(135deg,#ffffff 0%,#f8fafc 100%);border:1px solid #e2e8f0;border-radius:16px;padding:32px;box-shadow:0 6px 20px rgba(0,0,0,0.05);display:flex;flex-direction:column;">
<span style="display:inline-block;background:#eff6ff;color:#1d4ed8;font-size:0.75rem;font-weight:700;letter-spacing:0.05em;text-transform:uppercase;padding:4px 12px;border-radius:20px;margin-bottom:12px;width:fit-content;">Shelter Sanctuary</span>
<h3 style="font-size:1.75rem;font-weight:800;color:#1e293b;margin:0 0 12px 0;">Our Shelter</h3>
<p style="font-style:italic;color:#475569;font-size:1rem;margin-bottom:12px;">"Every life has a story. Every story deserves to be seen."</p>
<p style="font-size:0.95rem;color:#64748b;line-height:1.6;flex-grow:1;margin-bottom:24px;">Our shelter provides specialized medical recovery, post-operative care, rehabilitation, and a loving forever home for disabled and lifelong resident animals who cannot survive on the streets.</p>
<div>
<a href="/our-shelter/" class="ntr-btn" style="background:var(--ast-global-color-0,#2563eb);color:#ffffff!important;">Explore Shelter Stories &rarr;</a>
</div>
</div>
<!-- /wp:column -->

<!-- Right Column: Free OPD -->
<!-- wp:column -->
<div class="wp-block-column" style="background:linear-gradient(135deg,#f0fdf4 0%,#ffffff 100%);border:1px solid #bbf7d0;border-radius:16px;padding:32px;box-shadow:0 6px 20px rgba(22,163,74,0.06);display:flex;flex-direction:column;">
<span style="display:inline-block;background:#dcfce7;color:#15803d;font-size:0.75rem;font-weight:700;letter-spacing:0.05em;text-transform:uppercase;padding:4px 12px;border-radius:20px;margin-bottom:12px;width:fit-content;">Community Healthcare</span>
<h3 style="font-size:1.75rem;font-weight:800;color:#14532d;margin:0 0 12px 0;">Free Outpatient Department (OPD)</h3>
<p style="font-style:italic;color:#166534;font-size:1rem;margin-bottom:12px;">"Veterinary care should not be a privilege."</p>
<p style="font-size:0.95rem;color:#374151;line-height:1.6;flex-grow:1;margin-bottom:24px;">Providing free professional veterinary consultations, emergency wound treatment, medications, and dressings—treating ~1,000 community animals and pet patients of underprivileged caregivers every month.</p>
<div>
<a href="/free-opd/" class="ntr-btn" style="background:#16a34a;color:#ffffff!important;">Learn About Free OPD &rarr;</a>
</div>
</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->
</div>

</div>
</div>
<!-- /wp:uagb/container -->\n\n"""

    insta_container_marker = '<!-- wp:uagb/container {"block_id":"62a4f8ca"'
    content = content.replace(insta_container_marker, new_projects_and_spotlight_section + insta_container_marker, 1)

    # 4. Link CTA buttons in existing sections:
    # "Click here to adopt" in Be Their Hero -> /our-shelter/#waiting-for-a-family
    content = content.replace(
        '<!-- wp:uagb/buttons-child {"block_id":"cc2ca6ec","align":"right","label":"Click here to adopt ","link":"#"',
        '<!-- wp:uagb/buttons-child {"block_id":"cc2ca6ec","align":"right","label":"Click here to adopt ","link":"/our-shelter/#waiting-for-a-family"'
    )
    content = content.replace('href="#" rel="follow noopener" target="_self" role="button"><div class="uagb-button__link">Click here to adopt', 'href="/our-shelter/#waiting-for-a-family" rel="follow noopener" target="_self" role="button"><div class="uagb-button__link">Click here to adopt')

    # Instagram section - pair with [ntr_instagram_link]
    # Find self-closing essential-blocks/instagram-feed tag
    insta_self_close = '"}} /-->'
    if insta_self_close in content:
        content = content.replace(
            insta_self_close,
            insta_self_close + '\n\n<!-- wp:shortcode -->\n[ntr_instagram_link label="Follow Our Journey on Instagram @nawabitailsrescue"]\n<!-- /wp:shortcode -->',
            1
        )


    # Bottom donation appeal ("Support Our Mission"):
    # Button 1 ("Get Started") -> /donate/
    content = content.replace(
        '<!-- wp:uagb/buttons-child {"block_id":"hgysfk0i","label":"Get Started","link":"#"',
        '<!-- wp:uagb/buttons-child {"block_id":"hgysfk0i","label":"Donate Now","link":"/donate/"'
    )
    content = content.replace('>Get Started</div>', '>Donate Now</div>')
    content = content.replace('href="#" rel="follow noopener" target="_self" role="button"><div class="uagb-button__link">Donate Now', 'href="/donate/" rel="follow noopener" target="_self" role="button"><div class="uagb-button__link">Donate Now')

    # Button 2 ("Learn More") -> /about-us/
    content = content.replace(
        '<!-- wp:uagb/buttons-child {"buttonType":"secondary","block_id":"zdlxlqm9","label":"Learn More","link":"#"',
        '<!-- wp:uagb/buttons-child {"buttonType":"secondary","block_id":"zdlxlqm9","label":"Learn More","link":"/about-us/"'
    )
    content = content.replace('href="#" rel="follow noopener" target="_self" role="button"><div class="uagb-button__link">Learn More', 'href="/about-us/" rel="follow noopener" target="_self" role="button"><div class="uagb-button__link">Learn More')

    return content

def build_about_us():
    with open(".backup/about_1042.html", "r") as f:
        content = f.read()

    # 1. Update Opening Section
    # Replace old intro texts
    content = content.replace('Our Story of Hope', 'About Nawabi Tails Rescue Foundation')
    content = content.replace('Transforming lives, one rescue at a time.', "Building a world where rescue isn't needed.")

    # 2. Foundation Narrative update
    # Replace old text in Infobox 0 & 1 with complete organizational copy
    old_info0 = "Nawabi Tails Rescue Foundation was born from the vision of Dr. Vishakha Shukla, who believed that every creature deserves love, care, and a chance at a better life. What started as a small initiative in a 3-bedroom apartment has now blossomed into a registered non-profit organization, rescuing and rehabilitating thousands of animals in need."
    new_info0 = "Nawabi Tails Rescue Foundation is a Lucknow-based animal welfare organization working to protect, treat, rehabilitate, and advocate for animals who are injured, abandoned, sick, or left without care. Founded by Dr. Vishakha Shukla, the foundation evolved from an individual commitment into a registered non-profit and shelter sanctuary home to hundreds of animals."
    content = content.replace(old_info0, new_info0)

    old_info1 = "As the organization grew, so did its impact. Today, Nawabi Tails Rescue Foundation has rescued and rehabilitated over 5000 animals, including dogs, cats, and birds. Our dedicated team of animal lovers and experts works tirelessly to provide shelter, nutritious food, medical care, and love to every creature that crosses our path."
    new_info1 = "Our work extends far beyond emergency rescue: from complex medical treatments and specialized care for animals with permanent disabilities or chronic conditions, to post-operative recovery, adoption counseling, feeding drives, and humane population control. Through street-level vaccination and our Free Outpatient Department (OPD), we bring accessible veterinary care directly to communities."
    content = content.replace(old_info1, new_info1)

    # Closing line of foundation narrative:
    old_vision_lead = "At Nawabi Tails Rescue Foundation, we envision a world where every creature receives the love, care, and respect they deserve. Our mission is to make this vision a reality by providing a safe haven for animals in need, and by promoting animal welfare through education, advocacy, and community outreach."
    new_vision_lead = "We address root causes through humane sterilization, mass anti-rabies vaccination, legal advocacy, and compassionate education. We rescue because lives matter. We work for a future where fewer lives need rescuing."
    content = content.replace(old_vision_lead, new_vision_lead)

    # 3. Replace static impact block with [ntr_impact_strip]
    # The static impact container has block_id "hdzvuhht" and infoboxes 6, 7, 8, 9
    old_impact_match = re.search(
        r'<!-- wp:uagb/info-box \{[^\}]*?\"block_id\":\"hdzvuhht\".*?<!-- /wp:uagb/container -->\s*</div></div>\s*<!-- /wp:uagb/container -->',
        content,
        re.DOTALL
    )
    if old_impact_match:
        new_impact_strip_markup = """<!-- wp:shortcode -->
[ntr_impact_strip]
<!-- /wp:shortcode -->"""
        content = content.replace(old_impact_match.group(0), new_impact_strip_markup)


    # 4. Remove placeholder text in Founder section
    # "This is a flexible section where you can share anything you want..."
    content = re.sub(
        r'This is a flexible section where you can share anything you want.*?(?=</p>)',
        '',
        content,
        flags=re.DOTALL
    )

    # 5. Add closing "Our Belief" callout at the end
    our_belief_callout = """
<!-- wp:uagb/container {"block_id":"ntr_belief_wrap","topPaddingDesktop":40,"bottomPaddingDesktop":50,"leftPaddingDesktop":20,"rightPaddingDesktop":20,"isBlockRootParent":true} -->
<div class="wp-block-uagb-container uagb-block-ntr_belief_wrap alignfull uagb-is-root-container">
<div class="uagb-container-inner-blocks-wrap" style="max-width:900px;margin:0 auto;">
<div style="background:linear-gradient(135deg,#f8fafc 0%,#eff6ff 100%);border-left:5px solid var(--ast-global-color-0,#2563eb);border-radius:12px;padding:32px;box-shadow:0 6px 20px rgba(0,0,0,0.04);text-align:center;">
<span style="font-size:2rem;margin-bottom:8px;display:inline-block;" aria-hidden="true">🐾</span>
<h3 style="font-size:1.6rem;font-weight:800;color:#1e293b;margin:0 0 14px 0;">Our Core Belief</h3>
<p style="font-size:1.15rem;color:#334155;line-height:1.65;font-weight:500;margin:0 auto;max-width:750px;">
"Every rescue matters. Every vaccination matters. Every sterilization matters. Every person who chooses compassion makes a difference. At Nawabi Tails, we are working towards a future where animal welfare is not an isolated act of kindness, but an everyday community commitment."
</p>
<div style="margin-top:20px;">
<a href="/what-we-do/" class="ntr-btn" style="background:var(--ast-global-color-0,#2563eb);color:#ffffff!important;margin-right:12px;">See What We Do &rarr;</a>
<a href="/donate/" class="ntr-btn" style="background:#16a34a;color:#ffffff!important;">Support Our Work</a>
</div>
</div>
</div>
</div>
<!-- /wp:uagb/container -->
"""
    content += our_belief_callout

    return content

if __name__ == "__main__":
    home_updated = build_homepage()
    with open(".backup/home_updated.html", "w") as f:
        f.write(home_updated)
    print("Generated .backup/home_updated.html, size:", len(home_updated))

    about_updated = build_about_us()
    with open(".backup/about_updated.html", "w") as f:
        f.write(about_updated)
    print("Generated .backup/about_updated.html, size:", len(about_updated))
