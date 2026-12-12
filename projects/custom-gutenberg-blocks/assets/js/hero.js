( function ( wp ) {
	'use strict';

	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var registerBlockType = wp.blocks.registerBlockType;
	var RichText = wp.blockEditor.RichText;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var MediaUpload = wp.blockEditor.MediaUpload;
	var MediaUploadCheck = wp.blockEditor.MediaUploadCheck;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var PanelBody = wp.components.PanelBody;
	var TextControl = wp.components.TextControl;
	var SelectControl = wp.components.SelectControl;
	var RangeControl = wp.components.RangeControl;
	var ColorPalette = wp.components.ColorPalette;
	var Button = wp.components.Button;
	var __ = wp.i18n.__;

	var palette = [
		{ name: 'Midnight', color: '#172554' },
		{ name: 'Ink', color: '#172033' },
		{ name: 'Blue', color: '#2457c5' },
		{ name: 'Cloud', color: '#f4f7fb' },
		{ name: 'White', color: '#ffffff' },
		{ name: 'Slate', color: '#64748b' },
		{ name: 'Amber', color: '#f6c453' }
	];

	function safeUrl( value ) {
		var url = ( value || '' ).trim();
		return /^(https?:|mailto:|tel:|#|\/|\?)/i.test( url ) ? url : ( url ? '#' : '' );
	}

	function colorField( label, value, onChange ) {
		return el( 'div', { className: 'pgb-color-field' },
			el( 'p', { className: 'pgb-control-label' }, label ),
			el( ColorPalette, { colors: palette, value: value, clearable: false, onChange: onChange } )
		);
	}

	function imageField( a, set ) {
		return el(
			'div',
			{ className: 'pgb-image-field' },
			el( 'p', { className: 'pgb-control-label' }, __( 'Hero image', 'custom-gutenberg-blocks' ) ),
			a.imageUrl ? el( 'img', { src: a.imageUrl, alt: '', className: 'pgb-image-field__preview' } ) : null,
			el(
				MediaUploadCheck,
				null,
				el( MediaUpload, {
					allowedTypes: [ 'image' ],
					value: a.imageId,
					onSelect: function ( media ) {
						set( { imageId: media.id, imageUrl: media.url, imageAlt: media.alt || '' } );
					},
					render: function ( media ) {
						return el( Button, { variant: 'secondary', onClick: media.open },
							a.imageUrl ? __( 'Replace image', 'custom-gutenberg-blocks' ) : __( 'Choose image', 'custom-gutenberg-blocks' )
						);
					}
				} )
			),
			a.imageUrl ? el( Button, {
				variant: 'tertiary',
				isDestructive: true,
				onClick: function () { set( { imageId: undefined, imageUrl: '', imageAlt: '' } ); }
			}, __( 'Remove image', 'custom-gutenberg-blocks' ) ) : null,
			a.imageUrl ? el( TextControl, {
				label: __( 'Image alternative text', 'custom-gutenberg-blocks' ),
				value: a.imageAlt,
				onChange: function ( value ) { set( { imageAlt: value } ); }
			} ) : null
		);
	}

	function getStyle( a ) {
		return {
			'--pgb-hero-bg': a.backgroundColor,
			'--pgb-hero-text': a.textColor,
			'--pgb-hero-accent': a.accentColor,
			'--pgb-hero-heading-size': a.headingSize + 'px',
			'--pgb-hero-padding': a.verticalPadding + 'px',
			'--pgb-hero-radius': a.borderRadius + 'px',
			'--pgb-hero-width': a.contentWidth + 'px',
			textAlign: a.alignment
		};
	}

	function getImage( a ) {
		return a.imageUrl ? el(
			'div',
			{ className: 'portfolio-hero__media' },
			el( 'img', { src: a.imageUrl, alt: a.imageAlt || '', className: 'portfolio-hero__image', loading: 'lazy' } )
		) : null;
	}

	function getButtons( a, preview ) {
		var items = [];
		if ( a.buttonText ) {
			items.push( el( preview ? 'span' : 'a', preview ? { className: 'portfolio-button portfolio-button--primary' } : {
				className: 'portfolio-button portfolio-button--primary',
				href: safeUrl( a.buttonUrl )
			}, a.buttonText ) );
		}
		if ( a.secondaryButtonText ) {
			items.push( el( preview ? 'span' : 'a', preview ? { className: 'portfolio-button portfolio-button--secondary' } : {
				className: 'portfolio-button portfolio-button--secondary',
				href: safeUrl( a.secondaryButtonUrl )
			}, a.secondaryButtonText ) );
		}
		return items.length ? el( 'div', { className: 'portfolio-hero__actions' }, items ) : null;
	}

	function HeroEdit( props ) {
		var a = props.attributes;
		var set = props.setAttributes;
		var blockProps = useBlockProps( {
			className: 'portfolio-hero portfolio-hero--' + a.layout + ( a.imageUrl ? ' portfolio-hero--has-image' : ' portfolio-hero--no-image' ),
			style: getStyle( a )
		} );

		return el(
			Fragment,
			null,
			el(
				InspectorControls,
				null,
				el(
					PanelBody,
					{ title: __( 'Content and media', 'custom-gutenberg-blocks' ), initialOpen: true },
					el( TextControl, {
						label: __( 'Eyebrow text', 'custom-gutenberg-blocks' ),
						value: a.eyebrow,
						onChange: function ( value ) { set( { eyebrow: value } ); }
					} ),
					el( TextControl, {
						label: __( 'Primary button label', 'custom-gutenberg-blocks' ),
						value: a.buttonText,
						onChange: function ( value ) { set( { buttonText: value } ); }
					} ),
					el( TextControl, {
						label: __( 'Primary button URL', 'custom-gutenberg-blocks' ),
						value: a.buttonUrl,
						help: __( 'Supports web URLs, relative paths, mailto:, tel:, and #anchors.', 'custom-gutenberg-blocks' ),
						onChange: function ( value ) { set( { buttonUrl: value } ); }
					} ),
					el( TextControl, {
						label: __( 'Secondary button label', 'custom-gutenberg-blocks' ),
						value: a.secondaryButtonText,
						onChange: function ( value ) { set( { secondaryButtonText: value } ); }
					} ),
					el( TextControl, {
						label: __( 'Secondary button URL', 'custom-gutenberg-blocks' ),
						value: a.secondaryButtonUrl,
						onChange: function ( value ) { set( { secondaryButtonUrl: value } ); }
					} ),
					imageField( a, set )
				),
				el(
					PanelBody,
					{ title: __( 'Layout', 'custom-gutenberg-blocks' ), initialOpen: false },
					el( SelectControl, {
						label: __( 'Hero layout', 'custom-gutenberg-blocks' ),
						value: a.layout,
						options: [
							{ label: __( 'Centered', 'custom-gutenberg-blocks' ), value: 'centered' },
							{ label: __( 'Split content and image', 'custom-gutenberg-blocks' ), value: 'split' },
							{ label: __( 'Full-width feature', 'custom-gutenberg-blocks' ), value: 'full' }
						],
						onChange: function ( value ) { set( { layout: value } ); }
					} ),
					el( SelectControl, {
						label: __( 'Text alignment', 'custom-gutenberg-blocks' ),
						value: a.alignment,
						options: [
							{ label: __( 'Left', 'custom-gutenberg-blocks' ), value: 'left' },
							{ label: __( 'Center', 'custom-gutenberg-blocks' ), value: 'center' },
							{ label: __( 'Right', 'custom-gutenberg-blocks' ), value: 'right' }
						],
						onChange: function ( value ) { set( { alignment: value } ); }
					} )
				),
				el(
					PanelBody,
					{ title: __( 'Colors', 'custom-gutenberg-blocks' ), initialOpen: false },
					colorField( __( 'Background', 'custom-gutenberg-blocks' ), a.backgroundColor, function ( value ) { set( { backgroundColor: value } ); } ),
					colorField( __( 'Text', 'custom-gutenberg-blocks' ), a.textColor, function ( value ) { set( { textColor: value } ); } ),
					colorField( __( 'Accent', 'custom-gutenberg-blocks' ), a.accentColor, function ( value ) { set( { accentColor: value } ); } )
				),
				el(
					PanelBody,
					{ title: __( 'Spacing and typography', 'custom-gutenberg-blocks' ), initialOpen: false },
					el( RangeControl, { label: __( 'Heading size', 'custom-gutenberg-blocks' ), value: a.headingSize, min: 32, max: 88, step: 2, onChange: function ( value ) { set( { headingSize: value } ); } } ),
					el( RangeControl, { label: __( 'Vertical padding', 'custom-gutenberg-blocks' ), value: a.verticalPadding, min: 32, max: 128, step: 4, onChange: function ( value ) { set( { verticalPadding: value } ); } } ),
					el( RangeControl, { label: __( 'Border radius', 'custom-gutenberg-blocks' ), value: a.borderRadius, min: 0, max: 40, onChange: function ( value ) { set( { borderRadius: value } ); } } ),
					el( RangeControl, { label: __( 'Content width', 'custom-gutenberg-blocks' ), value: a.contentWidth, min: 420, max: 900, step: 20, onChange: function ( value ) { set( { contentWidth: value } ); } } )
				)
			),
			el(
				'section',
				blockProps,
				el(
					'div',
					{ className: 'portfolio-hero__inner' },
					el(
						'div',
						{ className: 'portfolio-hero__content' },
						a.eyebrow ? el( 'p', { className: 'portfolio-hero__eyebrow' }, a.eyebrow ) : null,
						el( RichText, { tagName: 'h2', className: 'portfolio-hero__heading', value: a.heading, allowedFormats: [ 'core/bold', 'core/italic' ], placeholder: __( 'Write a compelling headline…', 'custom-gutenberg-blocks' ), onChange: function ( value ) { set( { heading: value } ); } } ),
						el( RichText, { tagName: 'p', className: 'portfolio-hero__description', value: a.description, allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ], placeholder: __( 'Explain the value you provide…', 'custom-gutenberg-blocks' ), onChange: function ( value ) { set( { description: value } ); } } ),
						getButtons( a, true )
					),
					getImage( a )
				)
			)
		);
	}

	function HeroSave( props ) {
		var a = props.attributes;
		var blockProps = useBlockProps.save( {
			className: 'portfolio-hero portfolio-hero--' + a.layout + ( a.imageUrl ? ' portfolio-hero--has-image' : ' portfolio-hero--no-image' ),
			style: getStyle( a )
		} );

		return el(
			'section',
			blockProps,
			el(
				'div',
				{ className: 'portfolio-hero__inner' },
				el(
					'div',
					{ className: 'portfolio-hero__content' },
					a.eyebrow ? el( 'p', { className: 'portfolio-hero__eyebrow' }, a.eyebrow ) : null,
					el( RichText.Content, { tagName: 'h2', className: 'portfolio-hero__heading', value: a.heading } ),
					el( RichText.Content, { tagName: 'p', className: 'portfolio-hero__description', value: a.description } ),
					getButtons( a, false )
				),
				getImage( a )
			)
		);
	}

	function HeroLegacySave( props ) {
		var a = props.attributes;
		var blockProps = useBlockProps.save( {
			className: 'portfolio-hero',
			style: { backgroundColor: a.backgroundColor, color: a.textColor, textAlign: a.alignment }
		} );
		return el(
			'section',
			blockProps,
			el( RichText.Content, { tagName: 'h2', className: 'portfolio-hero__heading', value: a.heading } ),
			el( RichText.Content, { tagName: 'p', className: 'portfolio-hero__description', value: a.description } ),
			a.buttonText ? el( 'a', { className: 'portfolio-button', href: a.buttonUrl || '#' }, a.buttonText ) : null
		);
	}

	registerBlockType( 'riyaarun/hero', {
		edit: HeroEdit,
		save: HeroSave,
		deprecated: [ {
			attributes: {
				heading: { type: 'string', default: 'Build something remarkable.' },
				description: { type: 'string', default: 'Introduce your service, product, or important page.' },
				buttonText: { type: 'string', default: 'Get started' },
				buttonUrl: { type: 'string', default: '#contact' },
				alignment: { type: 'string', default: 'center' },
				backgroundColor: { type: 'string', default: '#172554' },
				textColor: { type: 'string', default: '#ffffff' }
			},
			save: HeroLegacySave
		} ]
	} );
} )( window.wp );
