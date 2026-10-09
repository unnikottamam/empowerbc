<?php
/**
 * Image Optimization — Resize and crop to 1600x800 (2:1 ratio) on upload.
 *
 * This utility intercepts all image uploads that exceed 1600px width or 800px height,
 * center-crops them to a 2:1 aspect ratio, and scales them down to 1600x800.
 *
 * It also applies a visual quality reduction (82%) to save server space and bandwidth.
 * Applies to all users and all common image types.
 *
 * @package empower
 */

/**
 * Perform server-side image optimization on upload.
 *
 * @param array $file  The uploaded file data from wp_handle_upload.
 * @return array       The modified file data.
 */
function empower_optimize_uploaded_image(array $file): array
{
	// Only target images.
	if (strpos($file['type'], 'image/') !== 0) {
		return $file;
	}

	// Load the image editor for the uploaded file.
	$editor = wp_get_image_editor($file['file']);

	if (is_wp_error($editor)) {
		return $file;
	}

	$size = $editor->get_size();
	$width  = $size['width'];
	$height = $size['height'];

	// Thresholds.
	$max_width  = 1600;
	$max_height = 800;
	$quality    = 82; // Set quality to 82% as requested.

	// Always set quality for all images if it's an editor-supported file.
	$editor->set_quality($quality);

	// Only resize/crop if the image exceeds the maximum dimensions.
	if ($width > $max_width || $height > $max_height) {
		/**
		 * WP_Image_Editor::resize($width, $height, $crop)
		 * When $crop is true, it center-crops to the specified aspect ratio and scales down.
		 */
		$editor->resize($max_width, $max_height, true);
		$editor->save($file['file']);
	} else {
		/**
		 * Even if we don't resize, we still save it to apply the quality reduction.
		 * This satisfies the "reduce quality a little bit" requirement for all uploads.
		 */
		$editor->save($file['file']);
	}

	return $file;
}
add_filter('wp_handle_upload', 'empower_optimize_uploaded_image');
