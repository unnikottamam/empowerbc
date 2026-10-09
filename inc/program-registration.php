<?php
/**
 * Program Registration — dedicated module
 *
 * A self-contained registration system for program single pages, kept SEPARATE
 * from the generic Leads module (inc/leads.php). Registrations are stored on
 * their OWN private CPT `program_registration`, each with a human-readable
 * reference number (EMP-YYYY-XXXX), and surfaced under their own top-level
 * "Program Registrations" admin menu.
 *
 * Front-end: admin-ajax handler `empower_program_register`.
 *   • Spam: nonce, honeypot (_hp), per-IP rate-limit, time-trap (_ts, 3s),
 *           reCAPTCHA v3 (no-op until ACF recaptcha keys are set).
 *   • Phone is REQUIRED.
 *   • Duplicate prevention: one registration per person (email OR normalized
 *     phone) per program — scoped to the ISO week for weekly programs.
 *
 * Admin: top-level "Program Registrations" menu with a grouped-by-week view,
 * plus native list columns + a read-only detail meta box on the CPT edit screen.
 *
 * Reuses empower_email_row() (inc/ajax.php) and the ISO-week helpers below.
 *
 * @package empower
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const EMPOWER_PROGRAM_REGISTER_NONCE = 'empower_program_register_nonce';
const EMPOWER_REG_POST_TYPE          = 'program_registration';

// Reference-number alphabet — unambiguous (no 0/O/1/I/L).
const EMPOWER_REG_REF_ALPHABET = '23456789ABCDEFGHJKMNPQRSTUVWXYZ';

/**
 * Derive an ISO-8601 week string (e.g. "2026-W41") from a Y-m-d date.
 *
 * @param string $date A date string parseable by strtotime(), or ''.
 * @return string ISO week string, or '' when the date is empty/invalid.
 */
function empower_iso_week_from_date( string $date ): string {
	$date = trim( $date );
	if ( '' === $date ) {
		return '';
	}
	$ts = strtotime( $date );
	if ( false === $ts ) {
		return '';
	}
	// "o" = ISO-8601 year, "W" = ISO-8601 week number (01–53).
	return gmdate( 'o-\WW', $ts );
}

/**
 * Date (Y-m-d) of a given ISO weekday within the CURRENT ISO week.
 *
 * Weekly programs run on one fixed weekday set in the back end (default
 * Thursday); the session date for "this week" is derived from it — the visitor
 * never picks a date.
 *
 * @param int $iso_dow ISO weekday: 1 = Monday … 7 = Sunday.
 * @return string Y-m-d date of that weekday in the current ISO week.
 */
function empower_weekly_session_date( int $iso_dow ): string {
	$iso_dow   = min( 7, max( 1, $iso_dow ) );
	$today     = new DateTime( current_time( 'Y-m-d' ) );
	$today_dow = (int) $today->format( 'N' ); // 1 = Mon … 7 = Sun
	$offset    = ( $iso_dow - $today_dow + 7 ) % 7; // 0 = today, else days until the next occurrence
	if ( $offset > 0 ) {
		$today->modify( "+{$offset} days" );
	}
	return $today->format( 'Y-m-d' );
}

/**
 * Human label for an ISO week string, e.g. "Week of Mon, Oct 5 2026 (2026-W41)".
 *
 * @param string $week ISO week string like "2026-W41".
 * @return string Readable label (falls back to the raw string).
 */
function empower_iso_week_label( string $week ): string {
	if ( ! preg_match( '/^(\d{4})-W(\d{2})$/', $week, $m ) ) {
		return $week;
	}
	$dt = new DateTime();
	$dt->setISODate( (int) $m[1], (int) $m[2] );
	return sprintf(
		/* translators: 1: week start date, 2: ISO week string */
		__( 'Week of %1$s (%2$s)', 'empower' ),
		$dt->format( 'D, M j Y' ),
		$week
	);
}

/**
 * Normalize a phone number to digits only for comparison.
 *
 * @param string $phone Raw phone string.
 * @return string Digits only ('' when none).
 */
function empower_reg_normalize_phone( string $phone ): string {
	return preg_replace( '/\D+/', '', $phone );
}

/**
 * Generate a unique, human-readable reference like "EMP-2026-7Q4K".
 *
 * Uses an unambiguous alphabet and regenerates on collision against existing
 * program_registration records (matched by the _empower_reg_reference meta).
 *
 * @return string The unique reference.
 */
function empower_reg_generate_reference(): string {
	$year     = (int) current_time( 'Y' );
	$alphabet = EMPOWER_REG_REF_ALPHABET;
	$max      = strlen( $alphabet ) - 1;

	for ( $attempt = 0; $attempt < 50; $attempt++ ) {
		$code = '';
		for ( $i = 0; $i < 4; $i++ ) {
			$code .= $alphabet[ random_int( 0, $max ) ];
		}
		$ref = sprintf( 'EMP-%d-%s', $year, $code );

		$existing = get_posts( [
			'post_type'              => EMPOWER_REG_POST_TYPE,
			'post_status'            => 'any',
			'posts_per_page'         => 1,
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
			'meta_query'             => [
				[
					'key'   => '_empower_reg_reference',
					'value' => $ref,
				],
			],
		] );

		if ( empty( $existing ) ) {
			return $ref;
		}
	}

	// Extremely unlikely fallback: add entropy so it stays unique.
	return sprintf( 'EMP-%d-%s%s', $year, substr( $alphabet, 0, 4 ), (string) random_int( 1000, 9999 ) );
}


// ── Register the dedicated CPT ───────────────────────────────────────────────────

add_action( 'init', 'empower_register_registration_cpt' );

function empower_register_registration_cpt(): void {
	register_post_type(
		EMPOWER_REG_POST_TYPE,
		[
			'labels' => [
				'name'          => __( 'Program Registrations', 'empower' ),
				'singular_name' => __( 'Program Registration', 'empower' ),
				'menu_name'     => __( 'Program Registrations', 'empower' ),
				'all_items'     => __( 'All Registrations', 'empower' ),
				'search_items'  => __( 'Search Registrations', 'empower' ),
				'not_found'     => __( 'No registrations found.', 'empower' ),
				'edit_item'     => __( 'View Registration', 'empower' ),
			],
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => false,
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
			'has_archive'         => false,
			'hierarchical'        => false,
			'menu_position'       => 27,
			'menu_icon'           => 'dashicons-clipboard',
			'supports'            => [ 'title' ],
			// SAFETY: only PLURAL/primitive caps are remapped to manage_options so
			// the CPT is admin-only. The singular meta caps (edit_post/read_post/
			// delete_post) are deliberately LEFT AT DEFAULT — mapping a singular
			// meta cap to an existing primitive cap registers that cap as a post
			// meta-capability globally and locks admins out site-wide (e.g. every
			// Settings page). Copied verbatim from inc/leads.php (empower_lead).
			'capabilities'        => [
				'create_posts'        => 'do_not_allow', // never created by hand
				'edit_posts'          => 'manage_options',
				'edit_others_posts'   => 'manage_options',
				'delete_posts'        => 'manage_options',
				'delete_others_posts' => 'manage_options',
				'publish_posts'       => 'manage_options',
				'read_private_posts'  => 'manage_options',
			],
			'map_meta_cap' => true,
		]
	);
}


// ── Front-end AJAX handler ──────────────────────────────────────────────────────

add_action( 'wp_ajax_empower_program_register',        'empower_program_register_handler' );
add_action( 'wp_ajax_nopriv_empower_program_register', 'empower_program_register_handler' );

function empower_program_register_handler(): void {

	// ── 1. Nonce ──────────────────────────────────────────────────────────────
	if ( ! check_ajax_referer( EMPOWER_PROGRAM_REGISTER_NONCE, 'nonce', false ) ) {
		wp_send_json_error( [ 'message' => 'Security check failed. Please refresh the page and try again.' ], 403 );
	}

	// ── 2. Rate limiting — max 5 submissions per IP per 10 minutes ────────────
	$ip         = sanitize_text_field( $_SERVER['REMOTE_ADDR'] ?? 'unknown' );
	$rate_key   = 'empower_pr_rate_' . md5( $ip );
	$rate_count = (int) get_transient( $rate_key );
	if ( $rate_count >= 5 ) {
		wp_send_json_error( [ 'message' => 'Too many submissions. Please wait a few minutes and try again.' ], 429 );
	}

	// ── 3. Honeypot — bots fill hidden fields; silently "succeed" ─────────────
	if ( ! empty( $_POST['_hp'] ) ) {
		wp_send_json_success( [ 'message' => 'Your registration has been received.' ] );
	}

	// ── 4. Time-trap — reject submissions faster than 3s (mirrors CMG 3000ms) ─
	// The form renders _ts = time() at page build. A real human takes longer
	// than 3 seconds to fill the form; bots post instantly. Missing or future
	// timestamps are implausible. Silently "succeed" so the trap isn't revealed.
	$ts  = absint( $_POST['_ts'] ?? 0 );
	$now = time();
	if ( $ts <= 0 || $ts > ( $now + 60 ) || ( $now - $ts ) < 3 ) {
		wp_send_json_success( [ 'message' => 'Your registration has been received.' ] );
	}

	// ── 5. Sanitise ───────────────────────────────────────────────────────────
	$first_name     = sanitize_text_field(     wp_unslash( $_POST['first_name']     ?? '' ) );
	$last_name      = sanitize_text_field(     wp_unslash( $_POST['last_name']      ?? '' ) );
	$email          = sanitize_email(          wp_unslash( $_POST['email']          ?? '' ) );
	$phone          = sanitize_text_field(     wp_unslash( $_POST['phone']          ?? '' ) );
	$message        = sanitize_textarea_field( wp_unslash( $_POST['message']        ?? '' ) );
	// Weekly session date is derived server-side from the program's back-end
	// weekday (default Thursday) — it is NOT a visitor-chosen field.
	$preferred_date = '';
	$token          = sanitize_text_field(     wp_unslash( $_POST['recaptcha_token'] ?? '' ) );
	$program_id     = absint( $_POST['program_id'] ?? 0 );

	// ── 6. Validation ─────────────────────────────────────────────────────────
	$field_errors = [];

	if ( '' === $first_name ) {
		$field_errors['first_name'] = 'First Name is required.';
	}
	if ( '' === $last_name ) {
		$field_errors['last_name'] = 'Last Name is required.';
	}
	if ( '' === $email ) {
		$field_errors['email'] = 'Email Address is required.';
	} elseif ( ! is_email( $email ) ) {
		$field_errors['email'] = 'Please enter a valid email address.';
	}
	// Phone is now REQUIRED.
	if ( '' === $phone ) {
		$field_errors['phone'] = 'Phone Number is required.';
	} elseif ( ! preg_match( '/^[\d\s()+\-.]{7,25}$/', $phone ) ) {
		$field_errors['phone'] = 'Please enter a valid phone number.';
	}

	// Validate the program and its weekly flag.
	$program = $program_id ? get_post( $program_id ) : null;
	if ( ! $program || 'programs' !== $program->post_type || 'publish' !== $program->post_status ) {
		$field_errors['program_id'] = 'This program is no longer available.';
	}

	// Registration toggle — defaults to OPEN when never set; reject when explicitly closed.
	if ( $program ) {
		$reg_raw = get_field( 'program_registration_enabled', $program_id );
		$reg_open = ( '' === $reg_raw || null === $reg_raw ) ? true : (bool) $reg_raw;
		if ( ! $reg_open ) {
			wp_send_json_error( [ 'message' => 'Registration for this program is currently closed.' ], 403 );
		}
	}

	$is_weekly = $program ? (bool) get_field( 'program_is_weekly', $program_id ) : false;

	if ( ! empty( $field_errors ) ) {
		wp_send_json_error( [
			'message'      => 'Please correct the highlighted fields and try again.',
			'field_errors' => $field_errors,
		], 422 );
	}

	// ── 7. reCAPTCHA v3 verification (no-op until ACF keys are set) ───────────
	$secret_key = get_field( 'recaptcha_secret_key', 'option' );
	if ( $secret_key && $token ) {
		$verify = wp_remote_post( 'https://www.google.com/recaptcha/api/siteverify', [
			'timeout' => 10,
			'body'    => [
				'secret'   => $secret_key,
				'response' => $token,
				'remoteip' => $ip,
			],
		] );

		if ( ! is_wp_error( $verify ) ) {
			$result = json_decode( wp_remote_retrieve_body( $verify ), true );
			// Reject if score < 0.4 (0 = definitely bot, 1 = definitely human).
			if ( empty( $result['success'] ) || ( isset( $result['score'] ) && $result['score'] < 0.4 ) ) {
				wp_send_json_error( [ 'message' => 'Spam check failed. If you are human, please try again.' ], 403 );
			}
		}
	}

	// ── 8. Resolve the ISO week ────────────────────────────────────────────────
	// Prefer an explicit date, then an explicit week string, then (for weekly
	// programs with no date) the current ISO week, else '' (one-off program).
	if ( $is_weekly ) {
		// Session day is configured per program in the back end (ISO 1=Mon…7=Sun, default 4=Thu).
		$iso_dow        = (int) ( get_field( 'program_weekly_day', $program_id ) ?: 4 );
		$preferred_date = empower_weekly_session_date( $iso_dow ); // this week's session date
		$week           = empower_iso_week_from_date( $preferred_date );
	} else {
		$preferred_date = '';
		$week           = '';
	}

	$program_title = $program ? get_the_title( $program_id ) : '';
	$email_cmp     = strtolower( $email );
	$phone_norm    = empower_reg_normalize_phone( $phone );

	// ── 9. Duplicate prevention ────────────────────────────────────────────────
	// Same program AND (matching email OR matching normalized phone). Weekly
	// programs additionally scope the match to the SAME ISO week, so the same
	// person may register again in a DIFFERENT week — but only once per week.
	$id_clause = [
		'relation' => 'OR',
		[
			'key'     => '_empower_reg_email',
			'value'   => $email_cmp,
			'compare' => '=',
		],
	];
	if ( '' !== $phone_norm ) {
		$id_clause[] = [
			'key'     => '_empower_reg_phone',
			'value'   => $phone_norm,
			'compare' => '=',
		];
	}

	$meta_query = [
		'relation' => 'AND',
		[
			'key'     => '_empower_reg_program',
			'value'   => $program_id,
			'compare' => '=',
		],
		$id_clause,
	];
	if ( $is_weekly ) {
		$meta_query[] = [
			'key'     => '_empower_reg_week',
			'value'   => $week,
			'compare' => '=',
		];
	}

	$dupes = get_posts( [
		'post_type'      => EMPOWER_REG_POST_TYPE,
		'post_status'    => 'any',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'no_found_rows'  => true,
		'meta_query'     => $meta_query,
	] );

	if ( ! empty( $dupes ) ) {
		$existing_ref = get_post_meta( $dupes[0], '_empower_reg_reference', true );
		$msg = $is_weekly
			? sprintf(
				/* translators: 1: week label, 2: reference number */
				__( 'You\'re already registered for this program for %1$s. Your reference number is %2$s — please keep it for your records.', 'empower' ),
				empower_iso_week_label( $week ),
				$existing_ref
			)
			: sprintf(
				/* translators: %s: reference number */
				__( 'You\'re already registered for this program. Your reference number is %s — please keep it for your records.', 'empower' ),
				$existing_ref
			);

		// Flagged success: the form JS shows the message; no record is created,
		// no new notification is sent.
		wp_send_json_success( [
			'message'   => $msg,
			'duplicate' => true,
			'reference' => $existing_ref,
		] );
	}

	// ── 10. Increment rate-limit counter ───────────────────────────────────────
	set_transient( $rate_key, $rate_count + 1, 10 * MINUTE_IN_SECONDS );

	// ── 11. Generate a unique reference ─────────────────────────────────────────
	$reference = empower_reg_generate_reference();

	// ── 12. Compose and send the notification email ─────────────────────────────
	$site_name   = get_bloginfo( 'name' );
	$site_domain = wp_parse_url( home_url(), PHP_URL_HOST ) ?: 'localhost';
	$noreply     = 'noreply@' . $site_domain;
	$to          = get_field( 'contact_email', 'option' ) ?: get_option( 'admin_email' );
	$subject     = sprintf( '[%s] New program registration %s: %s', $site_name, $reference, $program_title ?: 'Program' );

	$body  = "<html><body style='font-family:sans-serif;color:#0f172a;'>";
	$body .= "<h2 style='margin-bottom:16px;'>New Program Registration</h2>";
	$body .= "<table style='border-collapse:collapse;width:100%;max-width:600px;'>";
	$body .= empower_email_row( 'Reference', esc_html( $reference ) );
	$body .= empower_email_row( 'Program', esc_html( $program_title ) );
	$body .= empower_email_row( 'Name',    esc_html( "$first_name $last_name" ) );
	$body .= empower_email_row( 'Email',   '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>' );
	$body .= empower_email_row( 'Phone', esc_html( $phone ) );
	if ( '' !== $preferred_date ) {
		$body .= empower_email_row( 'Session Date', esc_html( $preferred_date ) );
	}
	if ( $is_weekly ) {
		$sess_start = get_field( 'program_weekly_start_time', $program_id ) ?: '5:00 pm';
		$sess_end   = get_field( 'program_weekly_end_time', $program_id ) ?: '8:00 pm';
		$body .= empower_email_row( 'Session Time', esc_html( $sess_start . ' – ' . $sess_end ) );
	}
	if ( '' !== $week ) {
		$body .= empower_email_row( 'Week', esc_html( empower_iso_week_label( $week ) ) );
	}
	if ( '' !== $message ) {
		$body .= empower_email_row( 'Message', nl2br( esc_html( $message ) ), true );
	}
	$body .= "</table>";
	$body .= "<p style='margin-top:24px;font-size:12px;color:#64748b;'>Submitted from " . esc_html( home_url() ) . " · " . esc_html( current_time( 'mysql' ) ) . "</p>";
	$body .= "</body></html>";

	$headers = [
		'Content-Type: text/html; charset=UTF-8',
		'From: ' . $site_name . ' <' . $noreply . '>',
		'Reply-To: ' . $first_name . ' ' . $last_name . ' <' . $email . '>',
		'Message-ID: <' . time() . '-empower-program@' . $site_domain . '>',
		'X-Mailer: WordPress/' . get_bloginfo( 'version' ),
	];

	$sent = wp_mail( $to, $subject, $body, $headers );

	// ── 13. Persist the registration on the dedicated CPT ───────────────────────
	$reg_id = empower_record_registration( [
		'reference'      => $reference,
		'first_name'     => $first_name,
		'last_name'      => $last_name,
		'email'          => $email,
		'phone'          => $phone,
		'phone_norm'     => $phone_norm,
		'program_id'     => $program_id,
		'program_title'  => $program_title,
		'week'           => $week,
		'preferred_date' => $preferred_date,
		'message'        => $message,
		'delivered'      => $sent,
		'ip'             => $ip,
		'fields'         => $_POST,
	] );

	if ( ! $reg_id ) {
		wp_send_json_error( [ 'message' => 'We could not save your registration. Please try again.' ], 500 );
	}

	// ── 13b. Branded confirmation to the registrant (new registrations only) ──
	// Details are pulled from the back end: weekly day/time from the program's
	// ACF fields, session date derived server-side, location from the site option.
	$detail_rows = [
		'Program'   => $program_title,
		'Reference' => $reference,
	];
	if ( $is_weekly ) {
		$sess_start = get_field( 'program_weekly_start_time', $program_id ) ?: '5:00 pm';
		$sess_end   = get_field( 'program_weekly_end_time', $program_id ) ?: '8:00 pm';
		$location   = get_field( 'grocery_donation_address', 'option' );
		if ( '' !== $preferred_date ) {
			$ts = strtotime( $preferred_date );
			$detail_rows['Day']  = $ts ? gmdate( 'l', $ts ) : '';
			$detail_rows['Date'] = $ts ? gmdate( 'F j, Y', $ts ) : $preferred_date;
		}
		$detail_rows['Time'] = $sess_start . ' – ' . $sess_end;
		if ( $location ) {
			$detail_rows['Location'] = $location;
		}
		if ( '' !== $week ) {
			$detail_rows['Week'] = empower_iso_week_label( $week );
		}
	}

	$c_heading = 'You\'re registered: ' . $program_title;
	$c_body    = '<p style="margin:0 0 16px;">Hi ' . esc_html( $first_name ) . ',</p>'
		. '<p style="margin:0 0 20px;">Thank you for registering for <strong>' . esc_html( $program_title )
		. '</strong>. Your registration is confirmed. Please keep your reference number below for your records &mdash; our team will be in touch shortly.</p>'
		. '<div style="margin:0 0 20px;padding:16px 20px;background:#07334A;border-radius:8px;text-align:center;">'
		. '<div style="font-size:12px;letter-spacing:1px;text-transform:uppercase;color:#9fb8c4;margin-bottom:6px;">Reference number</div>'
		. '<div style="font-size:24px;font-weight:700;color:#F39B2E;letter-spacing:1px;">' . esc_html( $reference ) . '</div>'
		. '</div>'
		. '<p style="margin:16px 0 4px;color:#6B7280;font-size:13px;">Your registration details:</p>'
		. empower_email_detail_rows( $detail_rows );
	empower_send_html(
		$email,
		'You\'re registered: ' . $program_title,
		empower_email_shell( $c_heading, $c_body ),
		[ 'id_tag' => 'program' ]
	);

	$confirm = sprintf(
		/* translators: %s: reference number */
		__( 'You\'re registered! Your reference number is %s — please keep it for your records. Our team will be in touch shortly.', 'empower' ),
		$reference
	);

	if ( $sent ) {
		wp_send_json_success( [
			'message'   => $confirm,
			'reference' => $reference,
		] );
	} else {
		wp_send_json_success( [
			'message'   => $confirm . ' ' . __( '(We could not send a confirmation email, but your registration is saved and our team will follow up.)', 'empower' ),
			'reference' => $reference,
		] );
	}
}


// ── Persist a registration ────────────────────────────────────────────────────

// Internal/structural POST keys never stored in the "fields" snapshot.
function empower_reg_ignored_keys(): array {
	return [ 'action', 'nonce', '_hp', '_ts', 'recaptcha_token', 'program_id', '_wp_http_referer' ];
}

/**
 * Create a program_registration record from a submission.
 *
 * @param array $args Prepared, sanitized values (see call site).
 * @return int Registration post ID (0 on failure).
 */
function empower_record_registration( array $args ): int {
	$reference      = sanitize_text_field( $args['reference'] ?? '' );
	$first_name     = sanitize_text_field( $args['first_name'] ?? '' );
	$last_name      = sanitize_text_field( $args['last_name'] ?? '' );
	$email          = sanitize_email( $args['email'] ?? '' );
	$phone          = sanitize_text_field( $args['phone'] ?? '' );
	$phone_norm     = sanitize_text_field( $args['phone_norm'] ?? '' );
	$program_id     = absint( $args['program_id'] ?? 0 );
	$program_title  = sanitize_text_field( $args['program_title'] ?? '' );
	$week           = sanitize_text_field( $args['week'] ?? '' );
	$preferred_date = sanitize_text_field( $args['preferred_date'] ?? '' );
	$message        = sanitize_textarea_field( $args['message'] ?? '' );
	$delivered      = ! empty( $args['delivered'] );
	$ip             = sanitize_text_field( $args['ip'] ?? '' );
	$raw            = is_array( $args['fields'] ?? null ) ? $args['fields'] : [];

	$name = trim( "$first_name $last_name" );

	// Full sanitized field snapshot (like empower_record_lead), minus structural keys.
	$fields = [];
	foreach ( $raw as $key => $value ) {
		if ( in_array( $key, empower_reg_ignored_keys(), true ) ) {
			continue;
		}
		$label = ucwords( str_replace( [ '_', '-' ], ' ', sanitize_key( $key ) ) );
		if ( is_array( $value ) ) {
			$value = implode( ', ', array_map( 'sanitize_text_field', wp_unslash( $value ) ) );
		} else {
			$value = sanitize_text_field( wp_unslash( $value ) );
		}
		if ( '' !== $value ) {
			$fields[ $label ] = $value;
		}
	}

	// Title: "EMP-2026-7Q4K — {name} — {program}".
	$title = $reference
		. ' — ' . ( $name ?: ( $email ?: __( 'Unknown', 'empower' ) ) )
		. ( $program_title ? ' — ' . $program_title : '' );

	$reg_id = wp_insert_post( [
		'post_type'    => EMPOWER_REG_POST_TYPE,
		'post_status'  => 'private',
		'post_title'   => $title,
		'post_content' => $message,
	], true );

	if ( is_wp_error( $reg_id ) || ! $reg_id ) {
		return 0;
	}

	update_post_meta( $reg_id, '_empower_reg_reference', $reference );
	update_post_meta( $reg_id, '_empower_reg_first_name', $first_name );
	update_post_meta( $reg_id, '_empower_reg_last_name', $last_name );
	update_post_meta( $reg_id, '_empower_reg_name', $name );
	update_post_meta( $reg_id, '_empower_reg_email', strtolower( $email ) );
	update_post_meta( $reg_id, '_empower_reg_phone_display', $phone );
	update_post_meta( $reg_id, '_empower_reg_phone', $phone_norm ); // normalized — used for dedup queries
	update_post_meta( $reg_id, '_empower_reg_program', $program_id );
	update_post_meta( $reg_id, '_empower_reg_program_title', $program_title );
	update_post_meta( $reg_id, '_empower_reg_week', $week );
	update_post_meta( $reg_id, '_empower_reg_preferred_date', $preferred_date );
	update_post_meta( $reg_id, '_empower_reg_message', $message );
	update_post_meta( $reg_id, '_empower_reg_ip', $ip );
	update_post_meta( $reg_id, '_empower_reg_delivered', $delivered ? '1' : '0' );
	update_post_meta( $reg_id, '_empower_reg_fields', $fields );

	return (int) $reg_id;
}


// ── Admin list columns (native CPT list screen) ─────────────────────────────────

add_filter( 'manage_' . EMPOWER_REG_POST_TYPE . '_posts_columns', 'empower_reg_columns' );

function empower_reg_columns( array $columns ): array {
	return [
		'cb'            => $columns['cb'] ?? '<input type="checkbox" />',
		'title'         => __( 'Registration', 'empower' ),
		'reg_reference' => __( 'Reference', 'empower' ),
		'reg_email'     => __( 'Email', 'empower' ),
		'reg_phone'     => __( 'Phone', 'empower' ),
		'reg_program'   => __( 'Program', 'empower' ),
		'reg_week'      => __( 'Week', 'empower' ),
		'reg_sent'      => __( 'Delivered', 'empower' ),
		'date'          => __( 'Received', 'empower' ),
	];
}

add_action( 'manage_' . EMPOWER_REG_POST_TYPE . '_posts_custom_column', 'empower_reg_column_content', 10, 2 );

function empower_reg_column_content( string $column, int $post_id ): void {
	switch ( $column ) {
		case 'reg_reference':
			echo '<code>' . esc_html( get_post_meta( $post_id, '_empower_reg_reference', true ) ?: '—' ) . '</code>';
			break;
		case 'reg_email':
			$email = get_post_meta( $post_id, '_empower_reg_email', true );
			echo $email ? '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>' : '—';
			break;
		case 'reg_phone':
			echo esc_html( get_post_meta( $post_id, '_empower_reg_phone_display', true ) ?: '—' );
			break;
		case 'reg_program':
			echo esc_html( get_post_meta( $post_id, '_empower_reg_program_title', true ) ?: '—' );
			break;
		case 'reg_week':
			$week = get_post_meta( $post_id, '_empower_reg_week', true );
			echo esc_html( $week ? empower_iso_week_label( $week ) : __( 'One-off', 'empower' ) );
			break;
		case 'reg_sent':
			$sent = '1' === get_post_meta( $post_id, '_empower_reg_delivered', true );
			printf(
				'<span style="color:%s;font-weight:600;">%s</span>',
				$sent ? '#0a7c71' : '#c0392b',
				$sent ? esc_html__( 'Sent', 'empower' ) : esc_html__( 'Email failed', 'empower' )
			);
			break;
	}
}


// ── Detail meta box (native CPT edit screen) ────────────────────────────────────

add_action( 'add_meta_boxes', 'empower_reg_meta_box' );

function empower_reg_meta_box(): void {
	add_meta_box(
		'empower_reg_details',
		__( 'Registration Details', 'empower' ),
		'empower_reg_render_details',
		EMPOWER_REG_POST_TYPE,
		'normal',
		'high'
	);
}

function empower_reg_render_details( WP_Post $post ): void {
	$reference = get_post_meta( $post->ID, '_empower_reg_reference', true );
	$fields    = get_post_meta( $post->ID, '_empower_reg_fields', true );
	$email     = get_post_meta( $post->ID, '_empower_reg_email', true );
	$phone     = get_post_meta( $post->ID, '_empower_reg_phone_display', true );
	$program   = get_post_meta( $post->ID, '_empower_reg_program_title', true );
	$week      = get_post_meta( $post->ID, '_empower_reg_week', true );
	$pref_date = get_post_meta( $post->ID, '_empower_reg_preferred_date', true );
	$ip        = get_post_meta( $post->ID, '_empower_reg_ip', true );
	$delivered = '1' === get_post_meta( $post->ID, '_empower_reg_delivered', true );

	echo '<table class="widefat striped" style="margin-top:8px;">';
	printf( '<tr><th style="width:180px;">%s</th><td><code>%s</code></td></tr>', esc_html__( 'Reference', 'empower' ), esc_html( $reference ) );
	printf( '<tr><th>%s</th><td>%s</td></tr>', esc_html__( 'Program', 'empower' ), esc_html( $program ) );
	printf( '<tr><th>%s</th><td><a href="mailto:%2$s">%2$s</a></td></tr>', esc_html__( 'Email', 'empower' ), esc_html( $email ) );
	printf( '<tr><th>%s</th><td>%s</td></tr>', esc_html__( 'Phone', 'empower' ), esc_html( $phone ) );
	if ( $pref_date ) {
		printf( '<tr><th>%s</th><td>%s</td></tr>', esc_html__( 'Session Date', 'empower' ), esc_html( $pref_date ) );
	}
	printf(
		'<tr><th>%s</th><td>%s</td></tr>',
		esc_html__( 'Week', 'empower' ),
		esc_html( $week ? empower_iso_week_label( $week ) : __( 'One-off', 'empower' ) )
	);

	if ( is_array( $fields ) ) {
		foreach ( $fields as $label => $value ) {
			printf( '<tr><th>%s</th><td>%s</td></tr>', esc_html( $label ), nl2br( esc_html( $value ) ) );
		}
	}

	if ( $post->post_content ) {
		printf( '<tr><th>%s</th><td>%s</td></tr>', esc_html__( 'Message', 'empower' ), nl2br( esc_html( $post->post_content ) ) );
	}
	printf( '<tr><th>%s</th><td>%s</td></tr>', esc_html__( 'IP Address', 'empower' ), esc_html( $ip ) );
	printf(
		'<tr><th>%s</th><td style="color:%s;font-weight:600;">%s</td></tr>',
		esc_html__( 'Email Delivery', 'empower' ),
		$delivered ? '#0a7c71' : '#c0392b',
		$delivered ? esc_html__( 'Sent', 'empower' ) : esc_html__( 'Failed — follow up manually', 'empower' )
	);
	echo '</table>';
}


// ── Admin: grouped-by-week view (submenu under the CPT menu) ──────────────────────

add_action( 'admin_menu', 'empower_program_registrations_menu' );

function empower_program_registrations_menu(): void {
	add_submenu_page(
		'edit.php?post_type=' . EMPOWER_REG_POST_TYPE,
		__( 'By Week', 'empower' ),
		__( 'By Week', 'empower' ),
		'manage_options',
		'empower-program-registrations',
		'empower_render_program_registrations_page'
	);
}

function empower_render_program_registrations_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to view this page.', 'empower' ) );
	}

	$regs = get_posts( [
		'post_type'      => EMPOWER_REG_POST_TYPE,
		'post_status'    => 'private',
		'posts_per_page' => -1,
		'orderby'        => 'date',
		'order'          => 'DESC',
	] );

	// Group by ISO week; '' goes into the unscheduled bucket.
	$groups = [];
	foreach ( $regs as $reg ) {
		$week = (string) get_post_meta( $reg->ID, '_empower_reg_week', true );
		$groups[ $week ][] = $reg;
	}

	// Sort week keys newest first; keep the unscheduled bucket ('') last.
	$week_keys = array_keys( $groups );
	usort( $week_keys, static function ( $a, $b ) {
		if ( '' === $a ) {
			return 1;
		}
		if ( '' === $b ) {
			return -1;
		}
		return strcmp( $b, $a ); // descending
	} );

	echo '<div class="wrap">';
	echo '<h1>' . esc_html__( 'Program Registrations — By Week', 'empower' ) . '</h1>';
	echo '<p class="description">' . esc_html__( 'Registrations submitted through program pages, grouped by week. Weekly programs are scheduled by the preferred date; one-off programs appear under "Unscheduled / one-off".', 'empower' ) . '</p>';

	if ( empty( $regs ) ) {
		echo '<p>' . esc_html__( 'No program registrations yet.', 'empower' ) . '</p></div>';
		return;
	}

	foreach ( $week_keys as $week ) {
		$rows    = $groups[ $week ];
		$heading = ( '' === $week )
			? __( 'Unscheduled / one-off', 'empower' )
			: empower_iso_week_label( $week );

		printf(
			'<h2 style="margin-top:2em;">%s <span style="color:#646970;font-weight:400;">(%d)</span></h2>',
			esc_html( $heading ),
			count( $rows )
		);

		echo '<table class="widefat striped">';
		echo '<thead><tr>';
		echo '<th>' . esc_html__( 'Reference', 'empower' ) . '</th>';
		echo '<th>' . esc_html__( 'Name', 'empower' ) . '</th>';
		echo '<th>' . esc_html__( 'Email', 'empower' ) . '</th>';
		echo '<th>' . esc_html__( 'Phone', 'empower' ) . '</th>';
		echo '<th>' . esc_html__( 'Program', 'empower' ) . '</th>';
		echo '<th>' . esc_html__( 'Received', 'empower' ) . '</th>';
		echo '</tr></thead><tbody>';

		foreach ( $rows as $reg ) {
			$reference     = get_post_meta( $reg->ID, '_empower_reg_reference', true );
			$name          = get_post_meta( $reg->ID, '_empower_reg_name', true );
			$email         = get_post_meta( $reg->ID, '_empower_reg_email', true );
			$phone         = get_post_meta( $reg->ID, '_empower_reg_phone_display', true );
			$program_title = get_post_meta( $reg->ID, '_empower_reg_program_title', true );
			$edit_link     = get_edit_post_link( $reg->ID );

			echo '<tr>';
			printf( '<td><code>%s</code></td>', esc_html( $reference ?: '—' ) );
			printf(
				'<td>%s</td>',
				$edit_link
					? '<a href="' . esc_url( $edit_link ) . '">' . esc_html( $name ?: '—' ) . '</a>'
					: esc_html( $name ?: '—' )
			);
			printf(
				'<td>%s</td>',
				$email ? '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>' : '—'
			);
			printf( '<td>%s</td>', esc_html( $phone ?: '—' ) );
			printf( '<td>%s</td>', esc_html( $program_title ?: '—' ) );
			printf( '<td>%s</td>', esc_html( get_the_date( 'M j, Y g:i a', $reg ) ) );
			echo '</tr>';
		}

		echo '</tbody></table>';
	}

	echo '</div>';
}
