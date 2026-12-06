<?php
/**
 * Frontend Shortcodes for Nawabi Tails Rescue
 *
 * Implements:
 * 1. [ntr_impact_strip] - 4-column responsive impact metric strip
 * 2. [ntr_shelter_grid] - Filterable responsive 3-column CPT grid with adoption WhatsApp CTA
 * 3. [ntr_whatsapp_cta] - Specialized emergency and inquiry WhatsApp CTAs
 * 4. [ntr_donate_box]   - 3-card static donation info grid (UPI, Bank, Cheque) + 80G & FCRA details
 * 5. [ntr_rescue_count] - Inline rescue count metric
 * 6. [ntr_instagram_link] - Styled Instagram link button
 *
 * @package Astra
 * @subpackage NTR
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Helper: Clean and format phone number for WhatsApp wa.me links
 *
 * @param string $raw_number Raw phone number from settings.
 * @return string Digits-only phone number with country code.
 */
function ntr_clean_whatsapp_number( $raw_number ) {
	$clean = preg_replace( '/[^0-9]/', '', (string) $raw_number );
	if ( empty( $clean ) ) {
		return '917905934763';
	}
	// If standard 10 digit Indian number without country code, prepend 91
	if ( strlen( $clean ) === 10 ) {
		$clean = '91' . $clean;
	}
	return $clean;
}

/**
 * 1. Shortcode: [ntr_impact_strip]
 *
 * Renders a responsive 4-column metric bar with impact figures.
 */
function ntr_shortcode_impact_strip( $atts ) {
	$rescue_count     = ntr_get_option( 'running_rescue_count', '7,000+' );
	$opd_count        = ntr_get_option( 'monthly_opd_count', '~1,000' );
	$sterilized_count = ntr_get_option( 'sterilized_count', '~1,200' );
	$vaccinated_count = ntr_get_option( 'vaccinated_count', '3,000+' );

	ob_start();
	?>
	<div class="ntr-impact-strip" role="region" aria-label="<?php esc_attr_e( 'Nawabi Tails Rescue Impact Statistics', 'astra' ); ?>">
		<div class="ntr-impact-grid">
			<div class="ntr-impact-col">
				<div class="ntr-impact-number"><?php echo esc_html( $rescue_count ); ?></div>
				<div class="ntr-impact-label"><?php esc_html_e( 'Animals Rescued', 'astra' ); ?></div>
			</div>
			<div class="ntr-impact-col">
				<div class="ntr-impact-number"><?php echo esc_html( $opd_count ); ?></div>
				<div class="ntr-impact-label"><?php esc_html_e( 'Animals Helped Monthly via Free OPD', 'astra' ); ?></div>
			</div>
			<div class="ntr-impact-col">
				<div class="ntr-impact-number"><?php echo esc_html( $sterilized_count ); ?></div>
				<div class="ntr-impact-label"><?php esc_html_e( 'Dogs Sterilized Across Lucknow (2 Years)', 'astra' ); ?></div>
			</div>
			<div class="ntr-impact-col">
				<div class="ntr-impact-number"><?php echo esc_html( $vaccinated_count ); ?></div>
				<div class="ntr-impact-label"><?php esc_html_e( 'Dogs Vaccinated (2 Years)', 'astra' ); ?></div>
			</div>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'ntr_impact_strip', 'ntr_shortcode_impact_strip' );

/**
 * 2. Shortcode: [ntr_shelter_grid category="" limit="6"]
 *
 * Displays a 3-column card grid of shelter stories.
 */
function ntr_shortcode_shelter_grid( $atts ) {
	$atts = shortcode_atts(
		array(
			'category' => '',
			'limit'    => 6,
			'columns'  => 3,
		),
		$atts,
		'ntr_shelter_grid'
	);

	$limit    = max( 1, absint( $atts['limit'] ) );
	$category = sanitize_title( $atts['category'] );

	$args = array(
		'post_type'      => 'shelter_story',
		'post_status'    => 'publish',
		'posts_per_page' => $limit,
		'orderby'        => 'date',
		'order'          => 'DESC',
	);

	if ( ! empty( $category ) ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'story_category',
				'field'    => 'slug',
				'terms'    => $category,
			),
		);
	}

	$query = new WP_Query( $args );
	$whatsapp_number = ntr_clean_whatsapp_number( ntr_get_option( 'whatsapp_number', '917905934763' ) );

	ob_start();
	?>
	<div class="ntr-shelter-container">
		<?php if ( $query->have_posts() ) : ?>
			<div class="ntr-shelter-grid">
				<?php
				while ( $query->have_posts() ) :
					$query->the_post();
					$post_id          = get_the_ID();
					$animal_name      = get_field( 'animal_name', $post_id );
					if ( empty( $animal_name ) ) {
						$animal_name = get_the_title();
					}
					$adoption_status  = get_field( 'adoption_status', $post_id );
					if ( empty( $adoption_status ) ) {
						$adoption_status = 'In Treatment';
					}
					$rescue_location  = get_field( 'rescue_location', $post_id );
					$medical_status   = get_field( 'medical_status', $post_id );
					$progress_notes   = get_field( 'progress_notes', $post_id );
					$excerpt          = ! empty( $progress_notes ) ? wp_strip_all_tags( $progress_notes ) : get_the_excerpt();

					// Normalize badge status class
					$status_class = sanitize_html_class( 'status-' . strtolower( str_replace( ' ', '-', $adoption_status ) ) );
					$is_waiting   = ( $category === 'waiting-for-a-family' || $adoption_status === 'Waiting for a Family' );
					?>
					<article class="ntr-story-card" id="story-<?php echo esc_attr( $post_id ); ?>">
						<div class="ntr-card-media">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'medium_large', array( 'class' => 'ntr-card-img', 'alt' => esc_attr( $animal_name ) ) ); ?>
							<?php else : ?>
								<div class="ntr-card-img-placeholder" aria-hidden="true">
									<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
										<circle cx="12" cy="12" r="3"></circle>
										<path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
									</svg>
									<span><?php esc_html_e( 'Nawabi Tails Rescue', 'astra' ); ?></span>
								</div>
							<?php endif; ?>
							<span class="ntr-badge <?php echo esc_attr( $status_class ); ?>">
								<?php echo esc_html( $adoption_status ); ?>
							</span>
						</div>

						<div class="ntr-card-body">
							<h3 class="ntr-card-title"><?php echo esc_html( $animal_name ); ?></h3>

							<div class="ntr-card-meta">
								<?php if ( ! empty( $rescue_location ) ) : ?>
									<div class="ntr-meta-item ntr-meta-location">
										<span class="ntr-meta-icon" aria-hidden="true">📍</span>
										<span><strong><?php esc_html_e( 'Location:', 'astra' ); ?></strong> <?php echo esc_html( $rescue_location ); ?></span>
									</div>
								<?php endif; ?>

								<?php if ( ! empty( $medical_status ) ) : ?>
									<div class="ntr-meta-item ntr-meta-medical">
										<span class="ntr-meta-icon" aria-hidden="true">🩺</span>
										<span><strong><?php esc_html_e( 'Medical Status:', 'astra' ); ?></strong> <?php echo esc_html( $medical_status ); ?></span>
									</div>
								<?php endif; ?>
							</div>

							<?php if ( ! empty( $excerpt ) ) : ?>
								<p class="ntr-card-excerpt">
									<?php echo esc_html( wp_trim_words( $excerpt, 22, '...' ) ); ?>
								</p>
							<?php endif; ?>

							<?php if ( $is_waiting ) : ?>
								<?php
								$wa_adopt_msg = sprintf(
									/* translators: %s: animal name */
									__( 'Hi Nawabi Tails team, I would like to inquire about adopting %s.', 'astra' ),
									$animal_name
								);
								$wa_adopt_url = 'https://wa.me/' . $whatsapp_number . '?text=' . rawurlencode( $wa_adopt_msg );
								?>
								<div class="ntr-card-cta">
									<a href="<?php echo esc_url( $wa_adopt_url ); ?>" class="ntr-btn ntr-btn-whatsapp" target="_blank" rel="noopener noreferrer">
										<span class="ntr-wa-icon" aria-hidden="true">💬</span>
										<?php esc_html_e( 'Inquire to Adopt', 'astra' ); ?>
									</a>
								</div>
							<?php endif; ?>
						</div>
					</article>
				<?php endwhile; ?>
				<?php wp_reset_postdata(); ?>
			</div>
		<?php else : ?>
			<div class="ntr-empty-card" role="status">
				<div class="ntr-empty-icon" aria-hidden="true">🐾</div>
				<h4 class="ntr-empty-title"><?php esc_html_e( 'Stories Coming Soon', 'astra' ); ?></h4>
				<p class="ntr-empty-text">
					<?php esc_html_e( 'Stories and rescue updates for this section are being documented and will be published shortly. Stay tuned to our journey!', 'astra' ); ?>
				</p>
			</div>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'ntr_shelter_grid', 'ntr_shortcode_shelter_grid' );

/**
 * 3. Shortcode: [ntr_whatsapp_cta type="general" label="" class=""]
 *
 * Renders dedicated pre-filled WhatsApp links for rapid rescue reporting and inquiries.
 */
function ntr_shortcode_whatsapp_cta( $atts ) {
	$atts = shortcode_atts(
		array(
			'type'  => 'general',
			'label' => '',
			'class' => '',
		),
		$atts,
		'ntr_whatsapp_cta'
	);

	$type  = sanitize_key( $atts['type'] );
	$class = sanitize_html_class( $atts['class'] );
	$whatsapp_number = ntr_clean_whatsapp_number( ntr_get_option( 'whatsapp_number', '917905934763' ) );

	$messages = array(
		'cruelty-live'    => '[CRUELTY REPORT - HAPPENING NOW] I have called 112. Location: | Details: | Evidence attached:',
		'cruelty-fir'     => '[CRUELTY REPORT - FIR FILED] Police Station: | FIR/Ref No.: | Date Filed: | Incident Location: | Contact No.:',
		'cruelty-witness' => '[CRUELTY REPORT - WITNESS] Name & Contact: | Exact Location: | Date & Time: | What Happened: | Animal Condition/Urgency:',
		'adopt'           => '[ADOPTION INQUIRY] Hi Nawabi Tails team, I would like to inquire about adopting a dog.',
		'opd'             => '[FREE OPD INQUIRY] Hi Nawabi Tails team, I need details about the Free OPD.',
		'vaccine'         => '[COMMUNITY VACCINATION REQUEST] Area/Locality in Lucknow: | Approx. number of community dogs: | Feeder Name & Contact:',
		'general'         => 'Hi Nawabi Tails Rescue Foundation, I would like to connect with your team.',
	);

	$default_labels = array(
		'cruelty-live'    => __( 'Report Live Cruelty (Emergency)', 'astra' ),
		'cruelty-fir'     => __( 'Submit FIR / Police Details', 'astra' ),
		'cruelty-witness' => __( 'Report Cruelty Witness Statement', 'astra' ),
		'adopt'           => __( 'Inquire About Adoption', 'astra' ),
		'opd'             => __( 'Free OPD Clinic Inquiries', 'astra' ),
		'vaccine'         => __( 'Request Community Vaccination', 'astra' ),
		'general'         => __( 'Message on WhatsApp', 'astra' ),
	);

	$message = isset( $messages[ $type ] ) ? $messages[ $type ] : $messages['general'];
	$label   = ! empty( $atts['label'] ) ? $atts['label'] : ( isset( $default_labels[ $type ] ) ? $default_labels[ $type ] : $default_labels['general'] );

	$url = 'https://wa.me/' . $whatsapp_number . '?text=' . rawurlencode( $message );

	// Emergency styling modifier
	$is_emergency = in_array( $type, array( 'cruelty-live', 'cruelty-fir', 'cruelty-witness' ), true );
	$btn_classes  = 'ntr-btn ntr-btn-whatsapp ' . ( $is_emergency ? 'ntr-btn-emergency ' : '' ) . $class;

	ob_start();
	?>
	<a href="<?php echo esc_url( $url ); ?>" class="<?php echo esc_attr( trim( $btn_classes ) ); ?>" target="_blank" rel="noopener noreferrer">
		<svg class="ntr-svg-wa" width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
			<path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2zm5.8 14.15c-.24.68-1.4 1.26-1.92 1.34-.49.07-1.12.1-3.23-.77-2.69-1.11-4.43-3.86-4.57-4.04-.14-.18-1.1-1.46-1.1-2.79 0-1.33.7-1.98.94-2.25.24-.27.53-.34.71-.34.18 0 .36 0 .52.01.17.01.39-.06.61.47.24.57.81 1.98.88 2.13.07.14.12.31.02.5-.1.18-.15.3-.3.47-.14.18-.31.39-.44.53-.15.15-.3.31-.13.61.17.29.77 1.26 1.64 2.04 1.12.99 2.07 1.3 2.36 1.45.29.14.46.12.63-.07.17-.2.74-.86.94-1.16.2-.29.41-.24.68-.14.28.1 1.76.83 2.06.98.3.15.5.22.58.34.07.13.07.74-.17 1.42z"/>
		</svg>
		<span><?php echo esc_html( $label ); ?></span>
	</a>
	<?php
	return ob_get_clean();
}
add_shortcode( 'ntr_whatsapp_cta', 'ntr_shortcode_whatsapp_cta' );

/**
 * 4. Shortcode: [ntr_donate_box]
 *
 * Renders static donation methods (UPI, Bank Transfer, Cheque) + 80G Tax Exemption & FCRA details.
 */
function ntr_shortcode_donate_box() {
	// Bank details
	$bank_name        = ntr_get_option( 'bank_account_name', 'Nawabi Tails Rescue Foundation' );
	$bank_acc_num     = ntr_get_option( 'bank_account_number', '' );
	$bank_ifsc        = ntr_get_option( 'bank_ifsc', '' );
	$bank_branch      = ntr_get_option( 'bank_name_branch', '' );

	// UPI details
	$upi_id           = ntr_get_option( 'upi_id', '7905934763' );
	$upi_qr_image     = ntr_get_option( 'upi_qr_image', '' );
	$paypal_url       = ntr_get_option( 'paypal_url', 'https://www.paypal.me/nawabitailsrescue' );

	// Cheque & Legal details
	$cheque_details   = ntr_get_option( 'cheque_details', '' );
	$shelter_address  = ntr_get_option( 'shelter_address', 'Nawabi Tails Rescue Foundation, Sandhu Farms Road, Makhdoompur Kaithi, Lucknow, Uttar Pradesh 226301' );
	$sec_80g_details  = ntr_get_option( 'section_80g_details', '' );
	$fcra_details     = ntr_get_option( 'fcra_details', '' );
	$reg_number       = ntr_get_option( 'registration_number', '' );
	$darpan_id        = ntr_get_option( 'darpan_id', 'UP/2026/1159491' );
	$whatsapp_number  = ntr_clean_whatsapp_number( ntr_get_option( 'whatsapp_number', '917905934763' ) );
	$email            = ntr_get_option( 'email', 'info@nawabitailsrescue.org' );

	// Extract QR Image URL if stored as array or string
	$qr_url = '';
	if ( is_array( $upi_qr_image ) && ! empty( $upi_qr_image['url'] ) ) {
		$qr_url = $upi_qr_image['url'];
	} elseif ( is_string( $upi_qr_image ) && ! empty( $upi_qr_image ) ) {
		$qr_url = $upi_qr_image;
	}

	ob_start();
	?>
	<div class="ntr-donate-wrapper" id="donate-methods">
		<div class="ntr-donate-grid">
			<!-- CARD 1: UPI & QR Code -->
			<div class="ntr-donate-card ntr-card-upi">
				<div class="ntr-donate-card-header">
					<div class="ntr-card-icon" aria-hidden="true">📱</div>
					<h3><?php esc_html_e( 'Scan & Pay via UPI', 'astra' ); ?></h3>
					<p class="ntr-card-sub"><?php esc_html_e( 'Instant transfer with Google Pay, PhonePe, Paytm, BHIM', 'astra' ); ?></p>
				</div>
				<div class="ntr-donate-card-body">
					<?php if ( ! empty( $qr_url ) ) : ?>
						<div class="ntr-qr-box">
							<img src="<?php echo esc_url( $qr_url ); ?>" alt="<?php esc_attr_e( 'Nawabi Tails Rescue Foundation Official UPI QR Code', 'astra' ); ?>" class="ntr-qr-image" />
						</div>
					<?php else : ?>
						<div class="ntr-qr-placeholder">
							<div class="ntr-qr-icon-large" aria-hidden="true">📷</div>
							<p><?php esc_html_e( 'Scan with any UPI App or use the VPA below', 'astra' ); ?></p>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $upi_id ) ) : ?>
						<div class="ntr-copy-row">
							<span class="ntr-copy-label"><?php esc_html_e( 'GPay / Paytm / PhonePe:', 'astra' ); ?></span>
							<code class="ntr-copy-code"><?php echo esc_html( $upi_id ); ?></code>
							<button type="button" class="ntr-copy-btn" data-copy="<?php echo esc_attr( $upi_id ); ?>" aria-label="<?php esc_attr_e( 'Copy UPI Number / ID', 'astra' ); ?>">
								<?php esc_html_e( 'Copy UPI ID', 'astra' ); ?>
							</button>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<!-- CARD 2: Direct Bank Transfer (NEFT / IMPS / RTGS) -->
			<div class="ntr-donate-card ntr-card-bank">
				<div class="ntr-donate-card-header">
					<div class="ntr-card-icon" aria-hidden="true">🏦</div>
					<h3><?php esc_html_e( 'Direct Bank Transfer', 'astra' ); ?></h3>
					<p class="ntr-card-sub"><?php esc_html_e( 'Domestic NEFT, RTGS, IMPS, and Net Banking', 'astra' ); ?></p>
				</div>
				<div class="ntr-donate-card-body">
					<?php if ( ! empty( $bank_acc_num ) ) : ?>
						<ul class="ntr-bank-details-list">
							<li>
								<span class="ntr-label"><?php esc_html_e( 'Account Name:', 'astra' ); ?></span>
								<strong class="ntr-value"><?php echo esc_html( $bank_name ); ?></strong>
							</li>
							<li>
								<span class="ntr-label"><?php esc_html_e( 'Account Number:', 'astra' ); ?></span>
								<div class="ntr-copy-inline">
									<code class="ntr-value ntr-acc-number"><?php echo esc_html( $bank_acc_num ); ?></code>
									<button type="button" class="ntr-copy-btn ntr-copy-btn-sm" data-copy="<?php echo esc_attr( $bank_acc_num ); ?>">
										<?php esc_html_e( 'Copy', 'astra' ); ?>
									</button>
								</div>
							</li>
							<?php if ( ! empty( $bank_ifsc ) ) : ?>
								<li>
									<span class="ntr-label"><?php esc_html_e( 'IFSC Code:', 'astra' ); ?></span>
									<div class="ntr-copy-inline">
										<code class="ntr-value"><?php echo esc_html( $bank_ifsc ); ?></code>
										<button type="button" class="ntr-copy-btn ntr-copy-btn-sm" data-copy="<?php echo esc_attr( $bank_ifsc ); ?>">
											<?php esc_html_e( 'Copy', 'astra' ); ?>
										</button>
									</div>
								</li>
							<?php endif; ?>
							<?php if ( ! empty( $bank_branch ) ) : ?>
								<li>
									<span class="ntr-label"><?php esc_html_e( 'Bank & Branch:', 'astra' ); ?></span>
									<span class="ntr-value"><?php echo esc_html( $bank_branch ); ?></span>
								</li>
							<?php endif; ?>
							<li>
								<span class="ntr-label"><?php esc_html_e( 'Account Type:', 'astra' ); ?></span>
								<span class="ntr-value"><?php esc_html_e( 'Current Account', 'astra' ); ?></span>
							</li>
						</ul>
					<?php else : ?>
						<div class="ntr-bank-pending-note" style="padding: 18px 12px; text-align: center;">
							<p style="color: #64748b; font-size: 0.95rem; line-height: 1.6; margin: 0 0 14px 0;">
								<?php esc_html_e( 'Direct bank transfer details are being updated. Please use UPI or PayPal in the meantime.', 'astra' ); ?>
							</p>
							<div style="display: flex; justify-content: center; gap: 8px; flex-wrap: wrap;">
								<a href="#donate-methods" class="ntr-btn" style="font-size: 0.85rem; padding: 6px 14px; background: #046bd2; color: #ffffff !important; border-radius: 4px; text-decoration: none;">
									<?php esc_html_e( 'Pay via UPI', 'astra' ); ?>
								</a>
								<?php if ( ! empty( $paypal_url ) ) : ?>
									<a href="<?php echo esc_url( $paypal_url ); ?>" target="_blank" rel="noopener noreferrer" class="ntr-btn" style="font-size: 0.85rem; padding: 6px 14px; background: #0070ba; color: #ffffff !important; border-radius: 4px; text-decoration: none;">
										<?php esc_html_e( 'Donate via PayPal', 'astra' ); ?>
									</a>
								<?php endif; ?>
							</div>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<!-- CARD 3: Cheque / Demand Draft -->
			<div class="ntr-donate-card ntr-card-cheque">
				<div class="ntr-donate-card-header">
					<div class="ntr-card-icon" aria-hidden="true">✉️</div>
					<h3><?php esc_html_e( 'Cheque / Offline Payment', 'astra' ); ?></h3>
					<p class="ntr-card-sub"><?php esc_html_e( 'Deliver or mail physical cheques to shelter', 'astra' ); ?></p>
				</div>
				<div class="ntr-donate-card-body">
					<?php if ( ! empty( $cheque_details ) ) : ?>
						<div class="ntr-cheque-text">
							<?php echo wp_kses_post( wpautop( $cheque_details ) ); ?>
						</div>
					<?php else : ?>
						<p class="ntr-cheque-lead">
							<?php esc_html_e( 'Please draw cheques or demand drafts in favor of:', 'astra' ); ?>
						</p>
						<p class="ntr-highlight-box">
							<strong><?php echo esc_html( $bank_name ); ?></strong>
						</p>
					<?php endif; ?>

					<div class="ntr-cheque-address">
						<span class="ntr-label"><?php esc_html_e( 'Mailing / Courier Address:', 'astra' ); ?></span>
						<address><?php echo esc_html( $shelter_address ); ?></address>
					</div>
				</div>
			</div>
		</div>

		<?php if ( ! empty( $paypal_url ) ) : ?>
			<!-- PAYPAL / INTERNATIONAL DONATIONS BANNER -->
			<div class="ntr-paypal-callout" style="margin-top: 24px; margin-bottom: 24px; background: #f0f7ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 20px 24px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px;">
				<div class="ntr-paypal-info" style="max-width: 620px;">
					<strong style="display: block; font-size: 1.1rem; color: #003087; margin-bottom: 6px;"><?php esc_html_e( 'International Donors — Give via PayPal', 'astra' ); ?></strong>
					<p style="margin: 0; color: #334155; font-size: 0.95rem; line-height: 1.5;"><?php esc_html_e( 'Supporters outside India can contribute safely using PayPal or international debit/credit cards. Every donation directly sustains rescues, medicine, and food.', 'astra' ); ?></p>
				</div>
				<div class="ntr-paypal-btn-wrap">
					<a href="<?php echo esc_url( $paypal_url ); ?>" class="ntr-btn ntr-btn-paypal" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; gap: 8px; background-color: #0070ba; color: #ffffff; padding: 12px 24px; border-radius: 6px; font-weight: 600; text-decoration: none; font-size: 1rem; box-shadow: 0 2px 4px rgba(0,112,186,0.25);">
						<span><?php esc_html_e( 'Donate via PayPal', 'astra' ); ?></span>
						<span aria-hidden="true">&rarr;</span>
					</a>
				</div>
			</div>
		<?php endif; ?>

		<!-- TAX EXEMPTION & FCRA INFORMATION BOX -->
		<div class="ntr-tax-box" role="complementary" aria-label="<?php esc_attr_e( 'Tax Exemption and Compliance Information', 'astra' ); ?>">
			<div class="ntr-tax-header">
				<span class="ntr-tax-badge"><?php esc_html_e( 'Tax Benefits Under Section 80G', 'astra' ); ?></span>
				<h4><?php esc_html_e( 'Claim 50% Tax Exemption on Your Contribution', 'astra' ); ?></h4>
			</div>
			<div class="ntr-tax-content">
				<p>
					<?php esc_html_e( 'Donations to Nawabi Tails Rescue Foundation are eligible for 50% tax deduction under Section 80G of the Income Tax Act, 1961.', 'astra' ); ?>
				</p>

				<?php if ( ! empty( $sec_80g_details ) ) : ?>
					<div class="ntr-80g-details">
						<?php echo wp_kses_post( wpautop( $sec_80g_details ) ); ?>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $reg_number ) || ! empty( $darpan_id ) ) : ?>
					<div class="ntr-legal-badges">
						<?php if ( ! empty( $reg_number ) ) : ?>
							<span><strong><?php esc_html_e( 'Registration No:', 'astra' ); ?></strong> <?php echo esc_html( $reg_number ); ?></span>
						<?php endif; ?>
						<?php if ( ! empty( $darpan_id ) ) : ?>
							<span><strong><?php esc_html_e( 'NGO Darpan ID:', 'astra' ); ?></strong> <?php echo esc_html( $darpan_id ); ?></span>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $fcra_details ) || ! empty( $paypal_url ) ) : ?>
					<div class="ntr-fcra-note">
						<strong><?php esc_html_e( 'International Contributions (FCRA & PayPal):', 'astra' ); ?></strong>
						<div>
							<?php
							if ( ! empty( $fcra_details ) ) {
								echo wp_kses_post( wpautop( $fcra_details ) );
							} else {
								esc_html_e( 'Nawabi Tails Rescue Foundation is FCRA compliant and welcomes donations from supporters around the world.', 'astra' );
							}
							?>
						</div>
						<?php if ( ! empty( $paypal_url ) ) : ?>
							<p style="margin-top: 10px; margin-bottom: 0;">
								<a href="<?php echo esc_url( $paypal_url ); ?>" class="ntr-btn ntr-btn-paypal-inline" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; gap: 6px; color: #0070ba; font-weight: 600; text-decoration: underline;">
									<span><?php esc_html_e( 'Donate via PayPal', 'astra' ); ?> (<?php echo esc_html( preg_replace( '#^https?://(www\.)?#', '', $paypal_url ) ); ?>)</span>
									<span aria-hidden="true">&rarr;</span>
								</a>
							</p>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<!-- Step to get 80G receipt -->
				<div class="ntr-receipt-instructions">
					<span class="ntr-receipt-icon" aria-hidden="true">🧾</span>
					<div class="ntr-receipt-text">
						<strong><?php esc_html_e( 'How to Receive Your 80G Tax Exemption Certificate:', 'astra' ); ?></strong>
						<p>
							<?php
							$wa_receipt_msg = '[DONATION RECEIPT REQUEST] Hi Nawabi Tails team, I have made a donation. Here are my details: Name: | PAN Card Number: | Amount: | Transaction ID:';
							$wa_receipt_url = 'https://wa.me/' . $whatsapp_number . '?text=' . rawurlencode( $wa_receipt_msg );
							printf(
								/* translators: 1: WhatsApp link, 2: email address */
								__( 'After completing your transfer, please share your payment screenshot, full name, address, and PAN card number via <a href="%1$s" target="_blank" rel="noopener noreferrer">WhatsApp</a> or email to <a href="mailto:%2$s">%2$s</a>. Your 80G donation receipt will be emailed within 24-48 hours.', 'astra' ),
								esc_url( $wa_receipt_url ),
								esc_html( $email )
							);
							?>
						</p>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'ntr_donate_box', 'ntr_shortcode_donate_box' );

/**
 * 5. Shortcode: [ntr_rescue_count]
 *
 * Inline shortcode returning the current rescue count.
 */
function ntr_shortcode_rescue_count() {
	return esc_html( ntr_get_option( 'running_rescue_count', '7,000+' ) );
}
add_shortcode( 'ntr_rescue_count', 'ntr_shortcode_rescue_count' );

/**
 * 6. Shortcode: [ntr_instagram_link label="Follow Our Shelter Journey on Instagram" class=""]
 *
 * Renders a styled Instagram button linking to official handle.
 */
function ntr_shortcode_instagram_link( $atts ) {
	$atts = shortcode_atts(
		array(
			'label' => __( 'Follow Our Shelter Journey on Instagram', 'astra' ),
			'class' => '',
		),
		$atts,
		'ntr_instagram_link'
	);

	$url   = ntr_get_option( 'instagram_url', '' );
	$class = sanitize_html_class( $atts['class'] );
	$label = ! empty( $atts['label'] ) ? $atts['label'] : __( 'Follow Our Shelter Journey on Instagram', 'astra' );

	$is_configured = ! empty( $url );
	$link_target   = $is_configured ? esc_url( $url ) : '#';

	ob_start();
	?>
	<div class="ntr-instagram-wrap <?php echo esc_attr( $class ); ?>">
		<a href="<?php echo esc_url( $link_target ); ?>" class="ntr-btn ntr-btn-instagram" <?php echo $is_configured ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
			<svg class="ntr-svg-insta" width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
				<path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
			</svg>
			<span><?php echo esc_html( $label ); ?></span>
		</a>
		<?php if ( ! $is_configured && current_user_can( 'manage_options' ) ) : ?>
			<small class="ntr-admin-hint">
				(<?php esc_html_e( 'Admin Note: Set Instagram URL in NTR Settings', 'astra' ); ?>)
			</small>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'ntr_instagram_link', 'ntr_shortcode_instagram_link' );

/**
 * 7. Shortcode: [ntr_footer_legal]
 *
 * Dynamically outputs the legal, tax exemption, and NGO registration disclosure for the footer.
 */
function ntr_shortcode_footer_legal() {
	$reg_number  = ntr_get_option( 'registration_number', '' );
	$darpan_id   = ntr_get_option( 'darpan_id', 'UP/2026/1159491' );
	$sec_80g     = ntr_get_option( 'section_80g_details', 'Donations are exempt from Income Tax under Section 80-G of Indian IT Act 1961 No. AADTA0943KE2014 up to A.Y. 2026-27 Cert No F/41718/Lucknow.' );
	$fcra        = ntr_get_option( 'fcra_details', 'NTR is FCRA registered and can accept international donations.' );

	ob_start();
	?>
	<div class="elementor-widget-container ntr-footer-legal-container">
		<p style="text-align: left; margin-bottom: 6px;">
			<span style="font-size: 10pt; color: inherit;"><?php esc_html_e( 'Nawabi Tails Rescue Foundation (NTR) is a not-for-profit, legally registered charitable organisation.', 'astra-child' ); ?></span>
		</p>
		<?php if ( ! empty( $reg_number ) ) : ?>
			<p style="text-align: left; margin-bottom: 6px;">
				<span style="font-size: 10pt; color: inherit;"><strong><?php esc_html_e( 'Registration No:', 'astra-child' ); ?></strong> <?php echo esc_html( $reg_number ); ?></span>
			</p>
		<?php endif; ?>
		<?php if ( ! empty( $sec_80g ) ) : ?>
			<p style="text-align: left; margin-bottom: 6px;">
				<span style="font-size: 10pt; color: inherit;"><?php echo esc_html( $sec_80g ); ?></span>
			</p>
		<?php endif; ?>
		<?php if ( ! empty( $darpan_id ) ) : ?>
			<p style="text-align: left; margin-bottom: 6px;">
				<span style="font-size: 10pt; color: inherit;"><strong><?php esc_html_e( 'NGO Darpan ID:', 'astra-child' ); ?></strong> <?php echo esc_html( $darpan_id ); ?></span>
			</p>
		<?php endif; ?>
		<?php if ( ! empty( $fcra ) ) : ?>
			<p style="text-align: left; margin-bottom: 0;">
				<span style="font-size: 10pt; color: inherit;"><?php echo esc_html( $fcra ); ?></span>
			</p>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'ntr_footer_legal', 'ntr_shortcode_footer_legal' );

/**
 * 8. Shortcode: [ntr_footer_socials]
 *
 * Dynamically outputs clean social profile & map links for the footer.
 */
function ntr_shortcode_footer_socials() {
	$instagram = ntr_get_option( 'instagram_url', 'https://www.instagram.com/nawabitailsrescue/' );
	$facebook  = ntr_get_option( 'facebook_url', 'https://www.facebook.com/nawabitailsrescue/' );
	$gbp_url   = ntr_get_option( 'gbp_url', 'https://share.google/J8FKkqkOP1nYeEJKW' );

	ob_start();
	?>
	<div class="ntr-footer-socials-wrap" style="display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; gap: 14px;">
		<?php if ( ! empty( $facebook ) ) : ?>
			<a href="<?php echo esc_url( $facebook ); ?>" class="ntr-footer-social-link ntr-social-facebook" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Facebook', 'astra-child' ); ?>" style="display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: 6px; background-color: var(--ast-global-color-0, #046bd2); color: #ffffff; text-decoration: none;">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
			</a>
		<?php endif; ?>
		<?php if ( ! empty( $instagram ) ) : ?>
			<a href="<?php echo esc_url( $instagram ); ?>" class="ntr-footer-social-link ntr-social-instagram" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Instagram', 'astra-child' ); ?>" style="display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: 6px; background-color: var(--ast-global-color-0, #046bd2); color: #ffffff; text-decoration: none;">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
			</a>
		<?php endif; ?>
		<?php if ( ! empty( $gbp_url ) ) : ?>
			<a href="<?php echo esc_url( $gbp_url ); ?>" class="ntr-footer-social-link ntr-social-maps" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Google Maps', 'astra-child' ); ?>" style="display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: 6px; background-color: var(--ast-global-color-0, #046bd2); color: #ffffff; text-decoration: none;">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
			</a>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'ntr_footer_socials', 'ntr_shortcode_footer_socials' );

