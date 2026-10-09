(function() {
	tinymce.PluginManager.add('empower_shortcodes', function(editor, url) {
		editor.addButton('empower_shortcodes', {
			title: 'Shortcodes',
			icon: 'code',
			type: 'menubutton',
			menu: [
				{
					text: 'Icon',
					onclick: function() {
						editor.windowManager.open({
							title: 'Insert Icon Shortcode',
							body: [
								{ type: 'textbox', name: 'name', label: 'Icon Name (e.g. star, mail)', value: 'star' },
								{ type: 'listbox', name: 'size', label: 'Size', values: [
									{ text: 'Small', value: 'small' },
									{ text: 'Medium', value: 'medium' },
									{ text: 'Large', value: 'large' }
								], value: 'medium' },
								{ type: 'listbox', name: 'shape', label: 'Shape', values: [
									{ text: 'Circle', value: 'circle' },
									{ text: 'Rounded', value: 'rounded' },
									{ text: 'Square', value: 'square' }
								], value: 'circle' },
								{ type: 'listbox', name: 'color', label: 'Color', values: [
									{ text: 'Primary', value: 'primary' },
									{ text: 'Accent', value: 'accent' },
									{ text: 'Success', value: 'success' },
									{ text: 'Info', value: 'info' },
									{ text: 'Warning', value: 'warning' },
									{ text: 'Danger', value: 'danger' },
									{ text: 'Dark', value: 'dark' },
									{ text: 'Muted', value: 'muted' },
									{ text: 'Light', value: 'light' }
								], value: 'primary' },
								{ type: 'listbox', name: 'align', label: 'Alignment', values: [
									{ text: 'Left', value: 'left' },
									{ text: 'Center', value: 'center' },
									{ text: 'Right', value: 'right' }
								], value: 'left' }
							],
							onsubmit: function(e) {
								editor.insertContent('[empower_icon name="' + e.data.name + '" size="' + e.data.size + '" shape="' + e.data.shape + '" color="' + e.data.color + '" align="' + e.data.align + '"]');
							}
						});
					}
				},
				{
					text: 'Divider',
					onclick: function() {
						editor.windowManager.open({
							title: 'Insert Divider Shortcode',
							body: [
								{ type: 'listbox', name: 'thickness', label: 'Thickness', values: [
									{ text: 'Thin', value: 'thin' },
									{ text: 'Medium', value: 'medium' },
									{ text: 'Thick', value: 'thick' }
								], value: 'thin' },
								{ type: 'listbox', name: 'length', label: 'Length', values: [
									{ text: 'Full Width', value: 'full' },
									{ text: 'Large (75%)', value: 'lg' },
									{ text: 'Medium (50%)', value: 'md' },
									{ text: 'Small (33%)', value: 'sm' },
									{ text: 'Extra Small (20%)', value: 'xs' },
									{ text: 'Custom Pixels', value: 'custom' }
								], value: 'full' },
								{ type: 'textbox', name: 'width', label: 'Custom Width (px) - only if length="custom"', value: '' },
								{ type: 'listbox', name: 'color', label: 'Color', values: [
									{ text: 'Muted', value: 'muted' },
									{ text: 'Primary', value: 'primary' },
									{ text: 'Accent', value: 'accent' },
									{ text: 'Light', value: 'light' }
								], value: 'muted' }
							],
							onsubmit: function(e) {
								var widthAttr = e.data.length === 'custom' ? ' width="' + e.data.width + '"' : '';
								editor.insertContent('[empower_divider thickness="' + e.data.thickness + '" length="' + e.data.length + '"' + widthAttr + ' color="' + e.data.color + '"]');
							}
						});
					}
				},
				{
					text: 'Badge',
					onclick: function() {
						editor.windowManager.open({
							title: 'Insert Badge Shortcode',
							body: [
								{ type: 'textbox', name: 'text', label: 'Badge Text', value: 'Featured' },
								{ type: 'textbox', name: 'icon', label: 'Icon Name (optional)', value: '' },
								{ type: 'listbox', name: 'icon_pos', label: 'Icon Position', values: [
									{ text: 'Left', value: 'left' },
									{ text: 'Right', value: 'right' }
								], value: 'left' },
								{ type: 'listbox', name: 'shape', label: 'Shape', values: [
									{ text: 'Pill', value: 'pill' },
									{ text: 'Rounded', value: 'rounded' },
									{ text: 'Square', value: 'square' }
								], value: 'pill' },
								{ type: 'listbox', name: 'color', label: 'Color', values: [
									{ text: 'Primary', value: 'primary' },
									{ text: 'Accent', value: 'accent' },
									{ text: 'Success', value: 'success' },
									{ text: 'Info', value: 'info' },
									{ text: 'Warning', value: 'warning' },
									{ text: 'Dark', value: 'dark' }
								], value: 'primary' }
							],
							onsubmit: function(e) {
								var iconAttr = e.data.icon ? ' icon="' + e.data.icon + '" icon_pos="' + e.data.icon_pos + '"' : '';
								editor.insertContent('[empower_badge text="' + e.data.text + '"' + iconAttr + ' shape="' + e.data.shape + '" color="' + e.data.color + '"]');
							}
						});
					}
				}
			]
		});
	});
})();
