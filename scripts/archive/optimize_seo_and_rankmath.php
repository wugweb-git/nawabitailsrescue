<?php
/**
 * Optimize SEO, Metadata, Focus Keywords, OG Images, and Rank Math Settings
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

echo "=== 1. Setting Page-Specific Rank Math Metadata, Focus Keywords & OG Images ===\n";

$pages_seo = array(
	1040 => array( // Home
		'title'       => 'Nawabi Tails Rescue Foundation | Animal Shelter & Rescue in Lucknow',
		'description' => 'Nawabi Tails Rescue Foundation is a registered Lucknow animal shelter providing emergency rescue, critical veterinary care, humane sterilization, and lifelong refuge for animals in need.',
		'keyword'     => 'animal shelter Lucknow, animal rescue Lucknow',
		'og_image'    => 'https://nawabitailsrescue.org/wp-content/uploads/2024/09/home.jpg',
		'thumb_id'    => 1881,
	),
	1042 => array( // About Us
		'title'       => 'About Us | Nawabi Tails Rescue Foundation Lucknow',
		'description' => 'Learn about Nawabi Tails Rescue Foundation in Lucknow — our mission to end animal suffering, our dedicated rescue team, and our sanctuary providing lifelong care for vulnerable animals.',
		'keyword'     => 'about Nawabi Tails, animal rescue Lucknow',
		'og_image'    => 'https://nawabitailsrescue.org/wp-content/uploads/2024/09/group.jpg',
		'thumb_id'    => 1884,
	),
	5370 => array( // Our Shelter
		'title'       => 'Our Shelter & Rescue Stories | Nawabi Tails Rescue Lucknow',
		'description' => 'Visit our Lucknow animal shelter: explore real rescue stories, witness recovery milestones, and meet loving dogs waiting for adoption or lifelong sanctuary care.',
		'keyword'     => 'Nawabi Tails shelter, adopt dog Lucknow',
		'og_image'    => 'https://nawabitailsrescue.org/wp-content/uploads/2024/09/IMG_7968.jpg',
		'thumb_id'    => 1893,
	),
	5372 => array( // Free OPD
		'title'       => 'Free Veterinary OPD in Lucknow | Nawabi Tails Rescue Foundation',
		'description' => 'Free veterinary outpatient department (OPD) in Lucknow by Nawabi Tails Rescue. Free consultations, wound treatment, and basic medical care for community and pet animals.',
		'keyword'     => 'free veterinary opd Lucknow, free vet Lucknow',
		'og_image'    => 'https://nawabitailsrescue.org/wp-content/uploads/2024/08/neu-1.jpg',
		'thumb_id'    => 1838,
	),
	1504 => array( // What We Do
		'title'       => 'Our Projects & Animal Welfare Programs | Nawabi Tails Rescue',
		'description' => 'Discover Nawabi Tails Rescue\'s four programs: Compassionate Lucknow school education, humane street dog sterilization, anti-rabies vaccination, and feeder community outreach.',
		'keyword'     => 'animal welfare projects Lucknow, dog sterilization Lucknow',
		'og_image'    => 'https://nawabitailsrescue.org/wp-content/uploads/2024/09/knocksense_2023-12_95aa577a-58b7-4fef-a6cc-f5e105945686_dogs.avif',
		'thumb_id'    => 1890,
	),
	5377 => array( // Report Animal Cruelty
		'title'       => 'How to Report Animal Cruelty in Lucknow | Police FIR & Legal Guide',
		'description' => 'Step-by-step guide on reporting animal abuse in Lucknow. Learn how to call 112, file a police FIR under IPC and PCA Act 1960, gather legal evidence, and protect community animals.',
		'keyword'     => 'report animal cruelty Lucknow, animal cruelty laws India',
		'og_image'    => 'https://nawabitailsrescue.org/wp-content/uploads/2024/08/police-book-woman-for-feeding-meat-to-stray-animals-near-v0-gqR2AS23JRkmmfEtGJ8Y-pMVpysj0OWdJOabyQMA-Nw.webp',
		'thumb_id'    => 1855,
	),
	5380 => array( // Donate Now
		'title'       => 'Donate to Nawabi Tails Rescue | Section 80G Tax Exemption | Lucknow',
		'description' => 'Donate to support injured, sick, and rescued animals in Lucknow. Contribute via UPI, direct bank transfer, or PayPal. 50% income tax deduction under Section 80G.',
		'keyword'     => 'donate animal rescue Lucknow, 80G donation Lucknow',
		'og_image'    => 'https://nawabitailsrescue.org/wp-content/uploads/2024/09/home.jpg',
		'thumb_id'    => 1881,
	),
	1648 => array( // Contact Us
		'title'       => 'Contact Nawabi Tails Rescue Foundation | Shelter Address & Timings',
		'description' => 'Contact Nawabi Tails Rescue in Lucknow. Physical shelter address, Google Maps directions, visiting hours, emergency WhatsApp, phone, and email information.',
		'keyword'     => 'contact Nawabi Tails Lucknow, animal shelter contact Lucknow',
		'og_image'    => 'https://nawabitailsrescue.org/wp-content/uploads/2024/09/home.jpg',
		'thumb_id'    => 1881,
	),
	1501 => array( // How to Help
		'title'       => 'How to Help Animals in Lucknow | Nawabi Tails Rescue Foundation',
		'description' => 'Discover meaningful ways to help Lucknow\'s community animals: volunteer, foster, sponsor a resident dog, donate food and medicine, or become a community feeder.',
		'keyword'     => 'help animals Lucknow, volunteer animal shelter Lucknow',
		'og_image'    => 'https://nawabitailsrescue.org/wp-content/uploads/2024/09/sad-rescue-dog-fence-adoption-shelter_23-2148683043.jpg',
		'thumb_id'    => 1902,
	),
);

foreach ( $pages_seo as $id => $meta ) {
	$post = get_post( $id );
	if ( ! $post ) {
		continue;
	}

	// Rank Math core SEO fields
	update_post_meta( $id, 'rank_math_title', $meta['title'] );
	update_post_meta( $id, 'rank_math_description', $meta['description'] );
	update_post_meta( $id, 'rank_math_focus_keyword', $meta['keyword'] );
	update_post_meta( $id, 'rank_math_robots', array( 'index' ) );

	// OpenGraph (Facebook)
	update_post_meta( $id, 'rank_math_facebook_title', $meta['title'] );
	update_post_meta( $id, 'rank_math_facebook_description', $meta['description'] );
	update_post_meta( $id, 'rank_math_facebook_image', $meta['og_image'] );
	update_post_meta( $id, 'rank_math_facebook_image_id', $meta['thumb_id'] );

	// Twitter Cards
	update_post_meta( $id, 'rank_math_twitter_title', $meta['title'] );
	update_post_meta( $id, 'rank_math_twitter_description', $meta['description'] );
	update_post_meta( $id, 'rank_math_twitter_image', $meta['og_image'] );
	update_post_meta( $id, 'rank_math_twitter_image_id', $meta['thumb_id'] );
	update_post_meta( $id, 'rank_math_twitter_card_type', 'summary_large_image' );

	// Set WordPress Featured Image
	set_post_thumbnail( $id, $meta['thumb_id'] );

	echo "  - Page [{$id}] ({$post->post_name}): SEO Title, Meta Description, Focus Keyword & OG Image updated.\n";
}

echo "\n=== 2. Configuring Global Rank Math Options (Titles & Meta) ===\n";
$titles_opt = get_option( 'rank-math-options-titles', array() );
$titles_opt['homepage_title']           = 'Nawabi Tails Rescue Foundation | Animal Shelter & Rescue in Lucknow';
$titles_opt['homepage_description']     = 'Nawabi Tails Rescue Foundation is a registered Lucknow animal shelter providing emergency rescue, critical veterinary care, humane sterilization, and lifelong refuge for animals in need.';
$titles_opt['homepage_facebook_image']  = 'https://nawabitailsrescue.org/wp-content/uploads/2024/09/home.jpg';
$titles_opt['homepage_facebook_image_id'] = 1881;
$titles_opt['open_graph_image']         = 'https://nawabitailsrescue.org/wp-content/uploads/2024/09/home.jpg';
$titles_opt['open_graph_image_id']      = 1881;
$titles_opt['twitter_card_type']        = 'summary_large_image';
$titles_opt['author_archive_robots']    = array( 'noindex' );
$titles_opt['date_archive_robots']      = array( 'noindex' );
update_option( 'rank-math-options-titles', $titles_opt );
echo "  - Global open_graph_image, homepage meta, and noindex for author/date archives configured.\n";

echo "\n=== 3. Configuring Rank Math XML Sitemap ===\n";
$sitemap_opt = get_option( 'rank-math-options-sitemap', array() );
$sitemap_opt['pt_shelter_story_sitemap'] = 'on';
$sitemap_opt['authors_sitemap']          = 'off';
$sitemap_opt['include_featured_image']   = 'on';
update_option( 'rank-math-options-sitemap', $sitemap_opt );
echo "  - Sitemap options updated: shelter_story included, authors sitemap disabled, featured images included.\n";

echo "\n=== 4. Scanning for Internal Error Links (e.g., stale slugs) ===\n";
$stale_links_found = 0;
foreach ( array( 1040, 1042, 5370, 5372, 1504, 5377, 5380, 1648, 1501 ) as $pid ) {
	$p = get_post( $pid );
	if ( ! $p ) continue;
	$content = $p->post_content;
	$updated = false;

	if ( strpos( $content, '/about-me/' ) !== false ) {
		$content = str_replace( '/about-me/', '/about-us/', $content );
		$updated = true;
		echo "  - Replaced /about-me/ with /about-us/ in post {$pid} ({$p->post_name})\n";
		$stale_links_found++;
	}
	if ( strpos( $content, '/1648-2/' ) !== false ) {
		$content = str_replace( '/1648-2/', '/contact-us/', $content );
		$updated = true;
		echo "  - Replaced /1648-2/ with /contact-us/ in post {$pid} ({$p->post_name})\n";
		$stale_links_found++;
	}

	if ( $updated ) {
		wp_update_post( array(
			'ID'           => $pid,
			'post_content' => $content,
		) );
	}
}
if ( $stale_links_found === 0 ) {
	echo "  - No stale internal links found in post content.\n";
}

echo "\nSEO Optimization Complete!\n";
