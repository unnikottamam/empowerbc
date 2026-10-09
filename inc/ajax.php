<?php
/**
 * AJAX Handlers
 *
 * Sections:
 *  • Contact Form — submission, validation, reCAPTCHA, email dispatch
 *  • Post Grid    — load-more endpoint
 *  • Post Grid    — title search endpoint
 *
 * @package empower
 */


// ── Contact Form ──────────────────────────────────────────────────────────────

add_action( 'wp_ajax_empower_contact_form',        'empower_contact_form_handler' );
add_action( 'wp_ajax_nopriv_empower_contact_form', 'empower_contact_form_handler' );

function empower_contact_form_handler(): void {

	// ── 1. Nonce ──────────────────────────────────────────────────────────────
	if ( ! check_ajax_referer( 'empower_contact_nonce', 'nonce', false ) ) {
		wp_send_json_error( [ 'message' => 'Security check failed. Please refresh the page and try again.' ], 403 );
	}

	// ── 2. Rate limiting — max 5 submissions per IP per 10 minutes ────────────
	$ip          = sanitize_text_field( $_SERVER['REMOTE_ADDR'] ?? 'unknown' );
	$rate_key    = 'empower_cf_rate_' . md5( $ip );
	$rate_count  = (int) get_transient( $rate_key );
	if ( $rate_count >= 5 ) {
		wp_send_json_error( [ 'message' => 'Too many submissions. Please wait a few minutes and try again.' ], 429 );
	}

	// ── 3. Honeypot — bots fill hidden fields, humans leave them empty ────────
	if ( ! empty( $_POST['_hp'] ) ) {
		// Silently succeed to avoid revealing the trap
		wp_send_json_success( [ 'message' => 'Your message has been sent.' ] );
	}

	// ── 4. Sanitise raw input ─────────────────────────────────────────────────
	$first_name = sanitize_text_field( wp_unslash( $_POST['first_name'] ?? '' ) );
	$last_name  = sanitize_text_field( wp_unslash( $_POST['last_name']  ?? '' ) );
	$email      = sanitize_email(      wp_unslash( $_POST['email']      ?? '' ) );
	$phone      = sanitize_text_field( wp_unslash( $_POST['phone']      ?? '' ) );
	$message    = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );
	$token      = sanitize_text_field( wp_unslash( $_POST['recaptcha_token'] ?? '' ) );

	// ── 5. Server-side field validation ──────────────────────────────────────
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
	if ( '' === $phone ) {
		$field_errors['phone'] = 'Contact Number is required.';
	} elseif ( ! preg_match( '/^[\d\s()+\-.]{7,25}$/', $phone ) ) {
		$field_errors['phone'] = 'Please enter a valid phone number.';
	}
	if ( '' === $message ) {
		$field_errors['message'] = 'Message is required.';
	} elseif ( mb_strlen( $message ) < 10 ) {
		$field_errors['message'] = 'Message must be at least 10 characters.';
	}

	if ( ! empty( $field_errors ) ) {
		wp_send_json_error( [
			'message'      => 'Please correct the highlighted fields and try again.',
			'field_errors' => $field_errors,
		], 422 );
	}

	// ── 6. reCAPTCHA v3 verification ─────────────────────────────────────────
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
			// Reject if score < 0.4 (0 = definitely bot, 1 = definitely human)
			if ( empty( $result['success'] ) || ( isset( $result['score'] ) && $result['score'] < 0.4 ) ) {
				wp_send_json_error( [ 'message' => 'Spam check failed. If you are human, please try again.' ], 403 );
			}
		}
	}

	// ── 7. Increment rate-limit counter ──────────────────────────────────────
	set_transient( $rate_key, $rate_count + 1, 10 * MINUTE_IN_SECONDS );

	// ── 8. Compose and send email ─────────────────────────────────────────────
	$site_name   = get_bloginfo( 'name' );
	$site_domain = wp_parse_url( home_url(), PHP_URL_HOST ) ?: 'localhost';
	$noreply     = 'noreply@' . $site_domain;

	// $to will be replaced with the real address later
	$to          = get_field( 'contact_email', 'option' ) ?: get_option( 'admin_email' );
	$subject     = sprintf( '[%s] New contact form submission from %s %s', $site_name, $first_name, $last_name );

	$body  = "<html><body style='font-family:sans-serif;color:#0f172a;'>";
	$body .= "<h2 style='margin-bottom:16px;'>New Contact Form Submission</h2>";
	$body .= "<table style='border-collapse:collapse;width:100%;max-width:600px;'>";
	$body .= empower_email_row( 'Name',    esc_html( "$first_name $last_name" ) );
	$body .= empower_email_row( 'Email',   '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>' );
	$body .= empower_email_row( 'Phone',   esc_html( $phone ) );
	$body .= empower_email_row( 'Message', nl2br( esc_html( $message ) ), true );
	$body .= "</table>";
	$body .= "<p style='margin-top:24px;font-size:12px;color:#64748b;'>Submitted from " . esc_html( home_url() ) . " · " . esc_html( current_time( 'mysql' ) ) . "</p>";
	$body .= "</body></html>";

	$headers = [
		'Content-Type: text/html; charset=UTF-8',
		// From: site noreply — avoids SPF/DKIM failures from using the visitor's address
		'From: ' . $site_name . ' <' . $noreply . '>',
		// Reply-To: visitor's address so clicking Reply goes to them
		'Reply-To: ' . $first_name . ' ' . $last_name . ' <' . $email . '>',
		// Message-ID helps with threading and avoids spam heuristics
		'Message-ID: <' . time() . '-empower-contact@' . $site_domain . '>',
		// X-Mailer signals a legitimate mail client
		'X-Mailer: WordPress/' . get_bloginfo( 'version' ),
	];

	$sent = wp_mail( $to, $subject, $body, $headers );

	// ── 8b. Branded confirmation to the submitter ────────────────────────────
	$c_heading = 'We\'ve received your message';
	$c_body    = '<p style="margin:0 0 16px;">Hi ' . esc_html( $first_name ) . ',</p>'
		. '<p style="margin:0 0 16px;">Thank you for reaching out to ' . esc_html( $site_name )
		. '. We\'ve received your message and a member of our team will reply as soon as possible.</p>'
		. '<p style="margin:0 0 8px;color:#6B7280;font-size:13px;">Here\'s a copy of what you sent:</p>'
		. '<div style="margin:0 0 4px;padding:14px 16px;background:#f6f7f8;border-left:3px solid #0A7C71;border-radius:4px;white-space:pre-wrap;color:#374151;font-size:14px;">'
		. nl2br( esc_html( $message ) ) . '</div>';
	empower_send_html( $email, 'We\'ve received your message', empower_email_shell( $c_heading, $c_body ), [ 'id_tag' => 'contact' ] );

	// Persist the lead regardless of mail outcome.
	empower_record_lead( [
		'type'      => 'Contact',
		'name'      => trim( "$first_name $last_name" ),
		'email'     => $email,
		'message'   => $message,
		'delivered' => $sent,
		'fields'    => $_POST,
	] );

	if ( $sent ) {
		wp_send_json_success( [
			'message' => 'Thank you! Your message has been sent successfully. We will get back to you as soon as possible.',
		] );
	} else {
		wp_send_json_error( [
			'message' => 'Your message could not be sent due to a mail server issue. Please try contacting us directly.',
		], 500 );
	}
}

// ── Generic Form Submission ──────────────────────────────────────────────────

add_action( 'wp_ajax_empower_submit_form',        'empower_submit_form_handler' );
add_action( 'wp_ajax_nopriv_empower_submit_form', 'empower_submit_form_handler' );

function empower_submit_form_handler(): void {

	// 1. Nonce
	if ( ! check_ajax_referer( 'empower_form_nonce', 'nonce', false ) ) {
		wp_send_json_error( [ 'message' => 'Security check failed. Please refresh the page and try again.' ], 403 );
	}

	// 2. Rate limiting
	$ip          = sanitize_text_field( $_SERVER['REMOTE_ADDR'] ?? 'unknown' );
	$rate_key    = 'empower_form_rate_' . md5( $ip );
	$rate_count  = (int) get_transient( $rate_key );
	if ( $rate_count >= 5 ) {
		wp_send_json_error( [ 'message' => 'Too many submissions. Please wait a few minutes and try again.' ], 429 );
	}

	$form_type = sanitize_text_field( $_POST['form_type'] ?? '' );
	$field_errors = [];
	$email_body = '';
	$subject = '';

	$site_name = get_bloginfo( 'name' );

	// Submitter-confirmation payload, filled per form type inside the switch.
	$confirm_subject = '';
	$confirm_heading = '';
	$confirm_intro   = '';
	$confirm_greet   = '';
	$confirm_rows    = [];

	// Common fields
	$email = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	if ( '' === $email || ! is_email( $email ) ) {
		$field_errors['email'] = 'Please enter a valid email address.';
	}

	switch ( $form_type ) {
		case 'contact':
			$full_name = sanitize_text_field( wp_unslash( $_POST['full_name'] ?? '' ) );
			$subject_field = sanitize_text_field( wp_unslash( $_POST['subject'] ?? '' ) );
			$message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );

			if ( '' === $full_name ) $field_errors['full_name'] = 'Full Name is required.';
			if ( '' === $message ) $field_errors['message'] = 'Message is required.';

			$subject = "[Empower] Contact Form: " . $subject_field;
			$email_body .= empower_email_row( 'Name', $full_name );
			$email_body .= empower_email_row( 'Email', $email );
			$email_body .= empower_email_row( 'Subject', $subject_field );
			$email_body .= empower_email_row( 'Message', nl2br( $message ), true );

			$confirm_subject = 'We\'ve received your message';
			$confirm_heading = 'We\'ve received your message';
			$confirm_greet   = $full_name;
			$confirm_intro   = 'Thank you for contacting ' . esc_html( $site_name )
				. '. We\'ve received your message and our team will get back to you soon.';
			$confirm_rows    = [
				'Subject' => $subject_field,
				'Message' => $message,
			];
			break;

		case 'mentor':
			$first_name = sanitize_text_field( wp_unslash( $_POST['first_name'] ?? '' ) );
			$last_name = sanitize_text_field( wp_unslash( $_POST['last_name'] ?? '' ) );
			$phone = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
			$field = sanitize_text_field( wp_unslash( $_POST['field'] ?? '' ) );
			$hours = sanitize_text_field( wp_unslash( $_POST['hours'] ?? '' ) );

			if ( '' === $first_name ) $field_errors['first_name'] = 'First Name is required.';
			if ( '' === $last_name ) $field_errors['last_name'] = 'Last Name is required.';
			if ( '' === $field ) $field_errors['field'] = 'Field is required.';

			$subject = "[Empower] Mentor Application: " . $first_name . " " . $last_name;
			$email_body .= empower_email_row( 'Name', $first_name . ' ' . $last_name );
			$email_body .= empower_email_row( 'Email', $email );
			$email_body .= empower_email_row( 'Phone', $phone );
			$email_body .= empower_email_row( 'Field', $field );
			$email_body .= empower_email_row( 'Hours', $hours );

			$confirm_subject = 'Your mentor application — received';
			$confirm_heading = 'Your mentor application — received';
			$confirm_greet   = $first_name;
			$confirm_intro   = 'Thank you for offering to mentor with ' . esc_html( $site_name )
				. '. We\'ve received your application and our team will review it and reach out with next steps.';
			$confirm_rows    = [
				'Field of mentorship' => $field,
				'Availability'        => $hours,
			];
			break;

		case 'mentee':
			$first_name = sanitize_text_field( wp_unslash( $_POST['first_name'] ?? '' ) );
			$last_name = sanitize_text_field( wp_unslash( $_POST['last_name'] ?? '' ) );
			$phone = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
			$background = sanitize_text_field( wp_unslash( $_POST['background'] ?? '' ) );

			if ( '' === $first_name ) $field_errors['first_name'] = 'First Name is required.';
			if ( '' === $last_name ) $field_errors['last_name'] = 'Last Name is required.';
			if ( '' === $background ) $field_errors['background'] = 'Background is required.';

			$subject = "[Empower] Mentee Application: " . $first_name . " " . $last_name;
			$email_body .= empower_email_row( 'Name', $first_name . ' ' . $last_name );
			$email_body .= empower_email_row( 'Email', $email );
			$email_body .= empower_email_row( 'Phone', $phone );
			$email_body .= empower_email_row( 'Background', $background );

			$confirm_subject = 'Your mentorship request — received';
			$confirm_heading = 'Your mentorship request — received';
			$confirm_greet   = $first_name;
			$confirm_intro   = 'Thank you for your interest in being mentored through ' . esc_html( $site_name )
				. '. We\'ve received your request and our team will be in touch about matching you with a mentor.';
			$confirm_rows    = [
				'Background' => $background,
			];
			break;

		case 'volunteer':
			$first_name = sanitize_text_field( wp_unslash( $_POST['first_name'] ?? '' ) );
			$last_name = sanitize_text_field( wp_unslash( $_POST['last_name'] ?? '' ) );
			$phone = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
			$interest = sanitize_text_field( wp_unslash( $_POST['interest'] ?? '' ) );
			$message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );

			if ( '' === $first_name ) $field_errors['first_name'] = 'First Name is required.';
			if ( '' === $last_name ) $field_errors['last_name'] = 'Last Name is required.';
			if ( '' === $message ) $field_errors['message'] = 'Message is required.';

			$subject = "[Empower] Volunteer Application: " . $first_name . " " . $last_name;
			$email_body .= empower_email_row( 'Name', $first_name . ' ' . $last_name );
			$email_body .= empower_email_row( 'Email', $email );
			$email_body .= empower_email_row( 'Phone', $phone );
			$email_body .= empower_email_row( 'Interest', $interest );
			$email_body .= empower_email_row( 'Message', nl2br( $message ), true );

			$confirm_subject = 'Thanks for volunteering with ' . $site_name;
			$confirm_heading = 'Thanks for volunteering with ' . $site_name;
			$confirm_greet   = $first_name;
			$confirm_intro   = 'Thank you for offering your time to ' . esc_html( $site_name )
				. '. We\'ve received your details and our team will follow up about how you can help.';
			$confirm_rows    = [
				'Area of interest' => $interest,
				'Message'          => $message,
			];
			break;

		case 'donate':
			$first_name = sanitize_text_field( wp_unslash( $_POST['first_name'] ?? '' ) );
			$last_name = sanitize_text_field( wp_unslash( $_POST['last_name'] ?? '' ) );
			$phone = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
			$amount_val = sanitize_text_field( wp_unslash( $_POST['amount'] ?? '' ) );
			$custom_amount = sanitize_text_field( wp_unslash( $_POST['custom_amount'] ?? '' ) );
			$message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );

			if ( '' === $first_name ) $field_errors['first_name'] = 'First Name is required.';
			if ( '' === $last_name ) $field_errors['last_name'] = 'Last Name is required.';

			$final_amount = ( 'custom' === $amount_val ) ? $custom_amount : $amount_val;
			if ( '' === $final_amount ) {
				$field_errors['amount'] = 'Pledge amount is required.';
			}

			$subject = "[Empower] Donation Pledge: " . $first_name . " " . $last_name . " ($" . $final_amount . ")";
			$email_body .= empower_email_row( 'Name', $first_name . ' ' . $last_name );
			$email_body .= empower_email_row( 'Email', $email );
			$email_body .= empower_email_row( 'Phone', $phone );
			$email_body .= empower_email_row( 'Pledge Amount', '$' . $final_amount );
			if ( ! empty( $message ) ) {
				$email_body .= empower_email_row( 'Message/Notes', nl2br( $message ), true );
			}

			$confirm_subject = 'Thank you for your pledge';
			$confirm_heading = 'Thank you for your pledge';
			$confirm_greet   = $first_name;
			$confirm_intro   = 'Thank you for pledging to support ' . esc_html( $site_name )
				. '. We\'ve received your pledge and our team will follow up with you to complete it.';
			$confirm_rows    = [
				'Pledge amount' => '$' . $final_amount,
			];
			if ( ! empty( $message ) ) {
				$confirm_rows['Your note'] = $message;
			}
			break;

		default:
			wp_send_json_error( [ 'message' => 'Invalid form type.' ], 400 );
	}

	if ( ! empty( $field_errors ) ) {
		wp_send_json_error( [
			'message'      => 'Please correct the highlighted fields and try again.',
			'field_errors' => $field_errors,
		], 422 );
	}

	// Increment rate-limit counter
	set_transient( $rate_key, $rate_count + 1, 10 * MINUTE_IN_SECONDS );

	// Send email
	$site_name   = get_bloginfo( 'name' );
	$to          = get_field( 'contact_email', 'option' ) ?: get_option( 'admin_email' );
	
	$body  = "<html><body style='font-family:sans-serif;color:#0f172a;'>";
	$body .= "<h2 style='margin-bottom:16px;'>New Form Submission</h2>";
	$body .= "<table style='border-collapse:collapse;width:100%;max-width:600px;'>";
	$body .= $email_body;
	$body .= "</table>";
	$body .= "<p style='margin-top:24px;font-size:12px;color:#64748b;'>Submitted from " . esc_html( home_url() ) . "</p>";
	$body .= "</body></html>";

	$headers = [
		'Content-Type: text/html; charset=UTF-8',
		'From: ' . $site_name . ' <noreply@' . wp_parse_url( home_url(), PHP_URL_HOST ) . '>',
		'Reply-To: ' . $email,
	];

	$sent = wp_mail( $to, $subject, $body, $headers );

	// Branded confirmation to the submitter (context-specific copy set above).
	if ( '' !== $confirm_subject ) {
		$c_body = '';
		if ( '' !== $confirm_greet ) {
			$c_body .= '<p style="margin:0 0 16px;">Hi ' . esc_html( $confirm_greet ) . ',</p>';
		}
		$c_body .= '<p style="margin:0 0 16px;">' . $confirm_intro . '</p>';
		$rows_html = empower_email_detail_rows( $confirm_rows );
		if ( '' !== $rows_html ) {
			$c_body .= '<p style="margin:16px 0 4px;color:#6B7280;font-size:13px;">Your details:</p>' . $rows_html;
		}
		empower_send_html( $email, $confirm_subject, empower_email_shell( $confirm_heading, $c_body ), [ 'id_tag' => 'form-' . $form_type ] );
	}

	// Persist the full submission (captures fields the email above omits).
	$empower_type_labels = [
		'contact'   => 'Contact',
		'mentor'    => 'Mentor Application',
		'mentee'    => 'Mentee Application',
		'volunteer' => 'Volunteer Application',
		'donate'    => 'Donation Pledge',
	];
	empower_record_lead( [
		'type'      => $empower_type_labels[ $form_type ] ?? ucfirst( $form_type ),
		'email'     => $email,
		'message'   => isset( $message ) ? $message : '',
		'delivered' => $sent,
		'fields'    => $_POST,
	] );

	if ( $sent ) {
		wp_send_json_success( [
			'message' => 'Thank you! Your submission has been received successfully.',
		] );
	} else {
		wp_send_json_error( [
			'message' => 'Your submission could not be sent due to a mail server issue.',
		], 500 );
	}
}

// ── Request Access Form ───────────────────────────────────────────────────────

add_action( 'wp_ajax_empower_request_access',        'empower_request_access_handler' );
add_action( 'wp_ajax_nopriv_empower_request_access', 'empower_request_access_handler' );

function empower_request_access_handler(): void {

	// ── 1. Nonce ──────────────────────────────────────────────────────────────
	if ( ! check_ajax_referer( 'empower_request_access_nonce', 'nonce', false ) ) {
		wp_send_json_error( [ 'message' => 'Security check failed. Please refresh the page and try again.' ], 403 );
	}

	// ── 2. Rate limiting — max 5 submissions per IP per 10 minutes ────────────
	$ip         = sanitize_text_field( $_SERVER['REMOTE_ADDR'] ?? 'unknown' );
	$rate_key   = 'empower_ra_rate_' . md5( $ip );
	$rate_count = (int) get_transient( $rate_key );
	if ( $rate_count >= 5 ) {
		wp_send_json_error( [ 'message' => 'Too many submissions. Please wait a few minutes and try again.' ], 429 );
	}

	// ── 3. Honeypot ───────────────────────────────────────────────────────────
	if ( ! empty( $_POST['_hp'] ) ) {
		wp_send_json_success( [ 'message' => 'Your request has been submitted.' ] );
	}

	// ── 4. Sanitise ───────────────────────────────────────────────────────────
	$first_name   = sanitize_text_field(    wp_unslash( $_POST['first_name']    ?? '' ) );
	$last_name    = sanitize_text_field(    wp_unslash( $_POST['last_name']     ?? '' ) );
	$email        = sanitize_email(         wp_unslash( $_POST['email']         ?? '' ) );
	$request_info = sanitize_textarea_field( wp_unslash( $_POST['request_info'] ?? '' ) );
	$doc_id       = absint( $_POST['doc_id']    ?? 0 );
	$doc_title    = sanitize_text_field(    wp_unslash( $_POST['doc_title']    ?? '' ) );
	$token        = sanitize_text_field(    wp_unslash( $_POST['recaptcha_token'] ?? '' ) );

	// ── 5. Server-side field validation ──────────────────────────────────────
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
	if ( '' === $request_info ) {
		$field_errors['request_info'] = 'Request Information is required.';
	} elseif ( mb_strlen( $request_info ) < 10 ) {
		$field_errors['request_info'] = 'Please provide at least 10 characters — a little more detail helps us process your request faster.';
	}

	if ( ! empty( $field_errors ) ) {
		wp_send_json_error( [
			'message'      => 'Please correct the highlighted fields and try again.',
			'field_errors' => $field_errors,
		], 422 );
	}

	// ── 6. reCAPTCHA v3 verification ─────────────────────────────────────────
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
			if ( empty( $result['success'] ) || ( isset( $result['score'] ) && $result['score'] < 0.4 ) ) {
				wp_send_json_error( [ 'message' => 'Spam check failed. If you are human, please try again.' ], 403 );
			}
		}
	}

	// ── 7. Increment rate-limit counter ──────────────────────────────────────
	set_transient( $rate_key, $rate_count + 1, 10 * MINUTE_IN_SECONDS );

	// ── 8. Compose and send email ─────────────────────────────────────────────
	$site_name   = get_bloginfo( 'name' );
	$site_domain = wp_parse_url( home_url(), PHP_URL_HOST ) ?: 'localhost';
	$noreply     = 'noreply@' . $site_domain;

	$to      = get_field( 'contact_email', 'option' ) ?: get_option( 'admin_email' );
	$subject = sprintf( '[%s] Document Access Request: %s', $site_name, $doc_title ?: 'Unknown Document' );

	$doc_link = ( $doc_id > 0 ) ? get_permalink( $doc_id ) : '';

	$body  = "<html><body style='font-family:sans-serif;color:#0f172a;'>";
	$body .= "<h2 style='margin-bottom:16px;'>Document Access Request</h2>";
	$body .= "<table style='border-collapse:collapse;width:100%;max-width:600px;'>";
	if ( $doc_title ) {
		$doc_cell = esc_html( $doc_title );
		if ( $doc_link ) {
			$doc_cell .= ' &mdash; <a href="' . esc_url( $doc_link ) . '">View document</a>';
		}
		$body .= empower_email_row( 'Document', $doc_cell );
	}
	$body .= empower_email_row( 'Name',  esc_html( "$first_name $last_name" ) );
	$body .= empower_email_row( 'Email', '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>' );
	$body .= "</table>";
	$body .= "<h3 style='margin:24px 0 8px;font-size:14px;'>Request Information</h3>";
	$body .= "<p style='margin:0;padding:12px 16px;background:#f8f7f6;border-left:3px solid #4d4637;border-radius:4px;white-space:pre-wrap;'>" . esc_html( $request_info ) . "</p>";
	$body .= "<p style='margin-top:24px;font-size:12px;color:#64748b;'>Submitted from " . esc_html( home_url() ) . " &middot; " . esc_html( current_time( 'mysql' ) ) . "</p>";
	$body .= "</body></html>";

	$headers = [
		'Content-Type: text/html; charset=UTF-8',
		'From: ' . $site_name . ' <' . $noreply . '>',
		'Reply-To: ' . $first_name . ' ' . $last_name . ' <' . $email . '>',
		'Message-ID: <' . time() . '-empower-request@' . $site_domain . '>',
		'X-Mailer: WordPress/' . get_bloginfo( 'version' ),
	];

	$sent = wp_mail( $to, $subject, $body, $headers );

	// ── 8b. Branded confirmation to the submitter ────────────────────────────
	$doc_name  = $doc_title ?: 'the requested document';
	$c_heading = 'Your document request — received';
	$c_body    = '<p style="margin:0 0 16px;">Hi ' . esc_html( $first_name ) . ',</p>'
		. '<p style="margin:0 0 16px;">Thank you for your request. We\'ve received your request to access <strong>'
		. esc_html( $doc_name ) . '</strong> and our team will review it and get back to you shortly.</p>'
		. empower_email_detail_rows( [
			'Document'     => $doc_title,
			'Your request' => $request_info,
		] );
	empower_send_html( $email, 'Your document request — received', empower_email_shell( $c_heading, $c_body ), [ 'id_tag' => 'docrequest' ] );

	// Persist the lead regardless of mail outcome.
	empower_record_lead( [
		'type'      => 'Document Access Request',
		'name'      => trim( "$first_name $last_name" ),
		'email'     => $email,
		'message'   => $request_info,
		'delivered' => $sent,
		'fields'    => $_POST,
	] );

	if ( $sent ) {
		wp_send_json_success( [
			'message' => 'Your request has been submitted. We will review it and get back to you shortly.',
		] );
	} else {
		wp_send_json_error( [
			'message' => 'Your request could not be sent due to a mail server issue. Please try contacting us directly.',
		], 500 );
	}
}


/**
 * Helper: render a two-column table row for the email body.
 */
function empower_email_row( string $label, string $value, bool $tall = false ): string {
	$valign = $tall ? 'top' : 'middle';
	return "<tr>
		<td style='padding:10px 16px 10px 0;font-weight:600;white-space:nowrap;vertical-align:$valign;border-bottom:1px solid #e2e8f0;'>" . esc_html( $label ) . "</td>
		<td style='padding:10px 0;vertical-align:$valign;border-bottom:1px solid #e2e8f0;'>$value</td>
	</tr>";
}


// ── Post Grid: load more ──────────────────────────────────────────────────────


add_action( 'wp_ajax_empower_post_grid_load_more',        'empower_post_grid_load_more_handler' );
add_action( 'wp_ajax_nopriv_empower_post_grid_load_more', 'empower_post_grid_load_more_handler' );

function empower_post_grid_load_more_handler(): void {
	check_ajax_referer( 'empower_post_grid', 'nonce' );

	$allowed_types = [ 'post', 'programs', 'events' ];
	$post_type     = sanitize_key( $_POST['post_type']     ?? 'post' );
	$paged         = absint( $_POST['paged']               ?? 2 );
	$per_page      = absint( $_POST['per_page']            ?? 0 )
		?: (int) get_option( 'posts_per_page', 10 );
	$button_label  = sanitize_text_field( $_POST['button_label'] ?? 'Read More' );
	$search        = sanitize_text_field( $_POST['search']       ?? '' );

	if ( ! in_array( $post_type, $allowed_types, true ) ) {
		wp_send_json_error( [ 'message' => 'Invalid post type.' ], 400 );
	}

	$args = [
		'post_type'      => $post_type,
		'post_status'    => 'publish',
		'posts_per_page' => $per_page,
		'paged'          => $paged,
		'orderby'        => 'date',
		'order'          => 'DESC',
	];

	// When a search term is active, limit to title-matching IDs so that
	// found_posts / max_num_pages are always accurate.
	if ( '' !== $search ) {
		$args['post__in'] = empower_get_title_match_ids( $post_type, $search );
		$args['orderby']  = 'post__in';
	}

	$taxonomy = sanitize_key( $_POST['taxonomy'] ?? '' );
	$term_id  = absint( $_POST['term_id'] ?? 0 );

	if ( $taxonomy && $term_id ) {
		$args['tax_query'] = [
			[
				'taxonomy' => $taxonomy,
				'field'    => 'term_id',
				'terms'    => $term_id,
			],
		];
	}

	$query = new WP_Query( $args );

	if ( ! $query->have_posts() ) {
		wp_send_json_success( [ 'html' => '', 'has_more' => false, 'paged' => $paged ] );
	}

	ob_start();
	while ( $query->have_posts() ) {
		$query->the_post();
		empower_render_post_card( get_post(), $post_type, $button_label );
	}
	wp_reset_postdata();
	$html = ob_get_clean();

	wp_send_json_success( [
		'html'     => $html,
		'has_more' => $paged < $query->max_num_pages,
		'paged'    => $paged + 1,
	] );
}


// ── Post Grid: search by title ────────────────────────────────────────────────

add_action( 'wp_ajax_empower_post_grid_search',        'empower_post_grid_search_handler' );
add_action( 'wp_ajax_nopriv_empower_post_grid_search', 'empower_post_grid_search_handler' );

function empower_post_grid_search_handler(): void {
	check_ajax_referer( 'empower_post_grid', 'nonce' );

	$allowed_types = [ 'post', 'programs', 'events' ];
	$post_type     = sanitize_key( $_POST['post_type']     ?? 'post' );
	$search        = sanitize_text_field( $_POST['search'] ?? '' );
	$per_page      = absint( $_POST['per_page']            ?? 0 )
		?: (int) get_option( 'posts_per_page', 10 );
	$button_label  = sanitize_text_field( $_POST['button_label'] ?? 'Read More' );

	if ( ! in_array( $post_type, $allowed_types, true ) ) {
		wp_send_json_error( [ 'message' => 'Invalid post type.' ], 400 );
	}

	// Resolve matching IDs via direct SQL so WP_Query's found_posts and
	// max_num_pages are always exact — no posts_where filter side-effects.
	$match_ids = empower_get_title_match_ids( $post_type, $search );

	$query = new WP_Query( [
		'post_type'      => $post_type,
		'post_status'    => 'publish',
		'posts_per_page' => $per_page,
		'paged'          => 1,
		'post__in'       => $match_ids,
		'orderby'        => 'post__in',
	] );

	ob_start();
	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			empower_render_post_card( get_post(), $post_type, $button_label );
		}
		wp_reset_postdata();
	}
	$html = ob_get_clean();

	wp_send_json_success( [
		'html'     => $html,
		'has_more' => 1 < $query->max_num_pages,
		'paged'    => 2,
		'count'    => $query->found_posts,
	] );
}

/**
 * Return IDs of published posts whose title OR content contains $search (case-insensitive).
 * Returns [0] when nothing matches so post__in produces an empty result set.
 *
 * @param string $post_type Registered post type slug.
 * @param string $search    Raw search string (will be escaped).
 * @return int[]
 */
function empower_get_title_match_ids( string $post_type, string $search ): array {
	global $wpdb;
	$like = '%' . $wpdb->esc_like( $search ) . '%';

	$ids = $wpdb->get_col( $wpdb->prepare(
		"SELECT ID FROM {$wpdb->posts}
		 WHERE post_type = %s AND post_status = 'publish'
		   AND ( post_title LIKE %s OR post_content LIKE %s )
		 ORDER BY post_title ASC",
		$post_type,
		$like,
		$like
	) );

	return array_map( 'absint', $ids ) ?: [ 0 ];
}


/**
 * Render a single post card.
 *
 * Echoes HTML — wrap in ob_start() / ob_get_clean() when collecting.
 *
 * @param WP_Post $post
 * @param string  $post_type    'post' | 'programs' | 'events'
 * @param string  $button_label CTA text.
 */
function empower_render_post_card( WP_Post $post, string $post_type, string $button_label ): void {
	$post_id   = $post->ID;
	$permalink = get_permalink( $post_id );
	$title     = get_the_title( $post_id );

	// ── Programs Post Type: Custom Layout ────────────────────────────────────
	if ( 'programs' === $post_type ) {
		$program_content = get_field( 'program_content', $post_id );
		$program_image   = get_field( 'program_image', $post_id );
		?>
		<article class="post-card post-card--program">
			<div class="post-card-media" aria-hidden="true">
				<?php if ( $program_image ) : ?>
					<?php
					if ( is_array( $program_image ) ) {
						echo '<img src="' . esc_url( $program_image['url'] ) . '" alt="' . esc_attr( $program_image['alt'] ?: $title ) . '" class="post-card-img" loading="lazy">';
					} else {
						echo wp_get_attachment_image( $program_image, 'medium_large', false, [ 'class' => 'post-card-img' ] );
					}
					?>
				<?php else : ?>
					<div class="post-card-logo-wrap post-card-logo-wrap--empty"></div>
				<?php endif; ?>
			</div>

			<div class="post-card-body">
				<h3 class="post-card-title"><?php echo esc_html( $title ); ?></h3>
				<?php 
				$display_content = $program_content ?: $post->post_content;
				if ( $display_content ) : ?>
					<div class="post-card-excerpt">
						<?php echo wp_kses_post( wpautop( $display_content ) ); ?>
					</div>
				<?php endif; ?>
			</div>
		</article>
		<?php
		return;
	}

	// ── Events Post Type: Custom Layout ──────────────────────────────────────
	if ( 'events' === $post_type ) {
		$event_date = get_field( 'event_date', $post_id );
		$current_date = date('Y-m-d');
		$is_past = $event_date < $current_date;
		$badge_date = $event_date ? ' • ' . esc_html( date('M j', strtotime($event_date)) ) : '';
		$badge_html = $is_past ? '<span class="post-card-badge post-card-badge--past">Past' . $badge_date . '</span>' : '<span class="post-card-badge post-card-badge--upcoming">Upcoming' . $badge_date . '</span>';
		
		$categories = get_the_terms( $post_id, 'event_category' );
		$cat_name = ! empty( $categories ) ? $categories[0]->name : 'Event';
		?>
		<article class="post-card post-card--event">
			<a href="<?php echo esc_url( $permalink ); ?>" class="post-card-media" tabindex="-1" aria-hidden="true" style="position: relative; display: block;">
				<?php if ( has_post_thumbnail( $post_id ) ) : ?>
					<?php echo get_the_post_thumbnail( $post_id, 'medium_large', [ 'class' => 'post-card-img', 'loading' => 'lazy' ] ); ?>
				<?php else : ?>
					<div class="post-card-logo-wrap" style="background: #f3f4f6; display: flex; align-items: center; justify-content: center; height: 100%; min-height: 200px;">
                        <?php 
                        $logo_id  = get_theme_mod( 'custom_logo' );
                        if ( $logo_id ) : ?>
                            <img src="<?php echo esc_url( wp_get_attachment_image_url( $logo_id, 'medium' ) ); ?>" alt="" style="max-width: 50%; opacity: 0.3;">
                        <?php else : ?>
                            <span style="font-weight: 900; color: #9ca3af;">EMPOWER</span>
                        <?php endif; ?>
                    </div>
				<?php endif; ?>
				<div class="post-card-badge-container" style="position: absolute; top: 1rem; left: 1rem;">
					<?php echo $badge_html; ?>
				</div>
			</a>

			<div class="post-card-body" style="display: flex; flex-direction: column; flex-grow: 1;">
				<div class="post-card-meta" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
					<span class="org-event-cat" style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: #5c54f2; background: #efeeff; padding: 0.25rem 0.5rem; border-radius: 4px;"><?php echo esc_html( $cat_name ); ?></span>
					<?php if ( $event_date ) : ?>
						<span class="post-card-date" style="font-size: 0.85rem; color: rgba(0,0,0,0.6); font-weight: 600;"><?php echo esc_html( date('M j, Y', strtotime($event_date)) ); ?></span>
					<?php endif; ?>
				</div>
				<h3 class="post-card-title" style="margin-bottom: 0.5rem; font-size: 1.25rem;">
					<a href="<?php echo esc_url( $permalink ); ?>" style="color: var(--org-dark); text-decoration: none; font-weight: 700;"><?php echo esc_html( $title ); ?></a>
				</h3>
				<p class="post-card-excerpt" style="font-size: 0.9rem; color: rgba(0,0,0,0.6); margin-bottom: 1.5rem; flex-grow: 1;">
					<?php echo wp_trim_words( $post->post_content, 15, '…' ); ?>
				</p>
				<div class="post-card-footer" style="border-top: none; padding-top: 0; margin-top: auto;">
					<a href="<?php echo esc_url( $permalink ); ?>" class="org-btn org-btn-outline" style="padding: 0.5rem 1rem; font-size: 0.85rem; width: auto; display: inline-flex; justify-content: center;">
						<?php echo esc_html( $button_label ); ?>
					</a>
				</div>
			</div>
		</article>
		<?php
		return;
	}

	// ── Standard Layout: Posts and Projects ──────────────────────────────────
	// Excerpt: use manual excerpt first, fall back to trimmed content.
	$raw_excerpt = $post->post_excerpt
		?: wp_strip_all_tags( apply_filters( 'the_content', $post->post_content ) );
	$excerpt = wp_trim_words( $raw_excerpt, 22, '…' );

	// Logo fallback for cards without a featured image.
	$logo_id  = get_theme_mod( 'custom_logo' );
	$logo_url = $logo_id ? wp_get_attachment_image_url( $logo_id, 'medium' ) : '';

	// ── Type-specific meta ────────────────────────────────────────────────────
	$badge_html = '';
	$date_html  = '';

	if ( 'post' === $post_type ) {
		$date_html = '<span class="post-card-date">'
			. esc_html( get_the_date( '', $post_id ) ) . '</span>';
	}
	?>
	<article class="post-card">

		<a href="<?php echo esc_url( $permalink ); ?>" class="post-card-media" tabindex="-1" aria-hidden="true">
			<?php if ( has_post_thumbnail( $post_id ) ) : ?>
				<?php echo get_the_post_thumbnail( $post_id, 'medium_large', [ 'class' => 'post-card-img', 'loading' => 'lazy' ] ); ?>
			<?php elseif ( $logo_url ) : ?>
				<div class="post-card-logo-wrap">
					<img src="<?php echo esc_url( $logo_url ); ?>" alt="" class="post-card-logo" loading="lazy">
				</div>
			<?php else : ?>
				<div class="post-card-logo-wrap post-card-logo-wrap--empty"></div>
			<?php endif; ?>
		</a>

		<div class="post-card-body">

			<?php if ( $badge_html || $date_html ) : ?>
				<div class="post-card-meta">
					<?php echo $badge_html; ?>
					<?php echo $date_html; ?>
				</div>
			<?php endif; ?>

			<h3 class="post-card-title">
				<a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $title ); ?></a>
			</h3>

			<?php if ( $excerpt ) : ?>
				<p class="post-card-excerpt"><?php echo esc_html( $excerpt ); ?></p>
			<?php endif; ?>

			<div class="post-card-footer">
				<a href="<?php echo esc_url( $permalink ); ?>" class="post-card-btn btn btn-outline">
					<?php echo esc_html( $button_label ); ?>
					<i data-lucide="arrow-right" class="w-4 h-4" aria-hidden="true"></i>
				</a>
			</div>

		</div>
	</article>
	<?php
}
