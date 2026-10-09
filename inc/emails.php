<?php
/**
 * Branded HTML email templates + sender
 *
 * One reusable, minimal, inline-styled email shell shared by every front-end
 * form handler for the confirmation ("reply-back") message sent to the person
 * who submitted a form. The admin-notification emails in inc/ajax.php and
 * inc/program-registration.php are unchanged — this module only adds the
 * submitter-facing confirmations.
 *
 * Emails cannot use CSS variables, so brand colors are hardcoded here:
 *   primary  #0A7C71   dark #07334A   accent #F39B2E   muted #6B7280
 *
 * Public API:
 *   • empower_email_shell( $heading, $body_html )   — full HTML document
 *   • empower_email_detail_rows( $rows )            — label→value summary table
 *   • empower_send_html( $to, $subject, $html, $opts ) — wp_mail wrapper
 *
 * @package empower
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Site logo URL for emails, or '' when none is set.
 *
 * @return string
 */
function empower_email_logo_url(): string {
	$logo_id = (int) get_theme_mod( 'custom_logo' );
	if ( ! $logo_id ) {
		return '';
	}
	$url = wp_get_attachment_image_url( $logo_id, 'medium' );
	return $url ?: '';
}

/**
 * Build a clean, minimal, responsive inline-styled HTML email document.
 *
 * Centered ~600px card on a #f6f7f8 background, a dark header band with the
 * site logo (or site name), an <h1> heading, the caller's body HTML, and a
 * small muted footer (site name + contact email + automated-message note).
 *
 * @param string $heading   Plain-text heading shown as the card's <h1>.
 * @param string $body_html Trusted HTML for the card body (already escaped by caller).
 * @return string Complete HTML document.
 */
function empower_email_shell( string $heading, string $body_html ): string {
	$site_name = get_bloginfo( 'name' );
	$logo_url  = empower_email_logo_url();
	$contact   = get_field( 'contact_email', 'option' ) ?: get_option( 'admin_email' );
	$year      = date( 'Y' );

	// Header band content: logo image if available, else the site name as text.
	if ( $logo_url ) {
		$header_inner = '<img src="' . esc_url( $logo_url ) . '" alt="' . esc_attr( $site_name )
			. '" width="140" style="display:inline-block;max-width:140px;height:auto;border:0;line-height:100%;outline:none;text-decoration:none;">';
	} else {
		$header_inner = '<span style="display:inline-block;font-size:22px;font-weight:700;color:#ffffff;letter-spacing:0.5px;">'
			. esc_html( $site_name ) . '</span>';
	}

	$footer_contact = $contact
		? '<a href="mailto:' . esc_attr( $contact ) . '" style="color:#0A7C71;text-decoration:none;">' . esc_html( $contact ) . '</a>'
		: '';

	$font_stack = "-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif";

	$html  = '<!DOCTYPE html>';
	$html .= '<html lang="en"><head><meta charset="utf-8">';
	$html .= '<meta name="viewport" content="width=device-width,initial-scale=1">';
	$html .= '<meta http-equiv="X-UA-Compatible" content="IE=edge">';
	$html .= '<title>' . esc_html( $heading ) . '</title>';
	$html .= '</head>';
	$html .= '<body style="margin:0;padding:0;background:#f6f7f8;font-family:' . $font_stack . ';color:#07334A;-webkit-text-size-adjust:100%;">';

	// Outer wrapper table — full-width background.
	$html .= '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#f6f7f8;">';
	$html .= '<tr><td align="center" style="padding:24px 16px;">';

	// Card.
	$html .= '<table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:100%;max-width:600px;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #eceef0;">';

	// Header band.
	$html .= '<tr><td align="center" style="background:#07334A;padding:28px 32px;">' . $header_inner . '</td></tr>';

	// Body.
	$html .= '<tr><td style="padding:36px 32px 32px;">';
	$html .= '<h1 style="margin:0 0 20px;font-size:22px;line-height:1.3;font-weight:700;color:#07334A;">' . esc_html( $heading ) . '</h1>';
	$html .= '<div style="font-size:15px;line-height:1.65;color:#374151;">' . $body_html . '</div>';
	$html .= '</td></tr>';

	// Footer.
	$html .= '<tr><td style="padding:24px 32px 28px;border-top:1px solid #eceef0;">';
	$html .= '<p style="margin:0 0 4px;font-size:12px;line-height:1.6;color:#6B7280;">' . esc_html( $site_name );
	if ( $footer_contact ) {
		$html .= ' &middot; ' . $footer_contact;
	}
	$html .= '</p>';
	$html .= '<p style="margin:0;font-size:12px;line-height:1.6;color:#6B7280;">This is an automated message &mdash; please keep it for your records. &copy; ' . esc_html( $year ) . '</p>';
	$html .= '</td></tr>';

	$html .= '</table>';
	$html .= '</td></tr></table>';
	$html .= '</body></html>';

	return $html;
}

/**
 * Render a striped, borderless label→value summary table.
 *
 * Values are escaped here, so pass plain text. Empty values are skipped.
 *
 * @param array<string,string> $rows Label => value pairs.
 * @return string HTML (''—when no rows).
 */
function empower_email_detail_rows( array $rows ): string {
	$rows = array_filter( $rows, static function ( $v ) {
		return '' !== trim( (string) $v );
	} );
	if ( empty( $rows ) ) {
		return '';
	}

	$html = '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%;border-collapse:collapse;margin:8px 0 4px;font-size:14px;">';
	$i = 0;
	foreach ( $rows as $label => $value ) {
		$bg = ( 0 === $i % 2 ) ? '#f6f7f8' : '#ffffff';
		$html .= '<tr>';
		$html .= '<td style="padding:10px 14px;background:' . $bg . ';color:#6B7280;font-weight:600;white-space:nowrap;vertical-align:top;">' . esc_html( $label ) . '</td>';
		$html .= '<td style="padding:10px 14px;background:' . $bg . ';color:#07334A;vertical-align:top;">' . esc_html( $value ) . '</td>';
		$html .= '</tr>';
		$i++;
	}
	$html .= '</table>';

	return $html;
}

/**
 * Send an HTML email through wp_mail with branded, deliverability-friendly headers.
 *
 * From "<site name> <noreply@domain>", Reply-To the org contact address (so any
 * reply reaches the organization), plus Message-ID and X-Mailer. Skips sending
 * when the recipient is missing or not a valid email.
 *
 * @param string $to      Recipient email.
 * @param string $subject Subject line.
 * @param string $html    Full HTML document (e.g. from empower_email_shell()).
 * @param array  $opts    Optional: 'reply_to', 'from_name', 'id_tag'.
 * @return bool wp_mail() result, or false when skipped.
 */
function empower_send_html( string $to, string $subject, string $html, array $opts = [] ): bool {
	$to = sanitize_email( $to );
	if ( '' === $to || ! is_email( $to ) ) {
		return false;
	}

	$site_name   = $opts['from_name'] ?? get_bloginfo( 'name' );
	$site_domain = wp_parse_url( home_url(), PHP_URL_HOST ) ?: 'localhost';
	$noreply     = 'noreply@' . $site_domain;
	$reply_to    = $opts['reply_to'] ?? ( get_field( 'contact_email', 'option' ) ?: get_option( 'admin_email' ) );
	$id_tag      = preg_replace( '/[^a-z0-9]+/i', '', (string) ( $opts['id_tag'] ?? 'confirm' ) ) ?: 'confirm';

	$headers = [
		'Content-Type: text/html; charset=UTF-8',
		'From: ' . $site_name . ' <' . $noreply . '>',
	];
	if ( $reply_to && is_email( $reply_to ) ) {
		$headers[] = 'Reply-To: ' . $reply_to;
	}
	$headers[] = 'Message-ID: <' . time() . '-' . $id_tag . '-' . wp_generate_password( 6, false, false ) . '@' . $site_domain . '>';
	$headers[] = 'X-Mailer: WordPress/' . get_bloginfo( 'version' );

	return (bool) wp_mail( $to, $subject, $html, $headers );
}
