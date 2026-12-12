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
	var ToggleControl = wp.components.ToggleControl;
	var ColorPalette = wp.components.ColorPalette;
	var Button = wp.components.Button;
	var __ = wp.i18n.__;

	var palette = [
		{ name: 'Ink', color: '#172033' },
		{ name: 'Midnight', color: '#172554' },
		{ name: 'Blue', color: '#2457c5' },
		{ name: 'White', color: '#ffffff' },
		{ name: 'Cloud', color: '#f4f7fb' },
		{ name: 'Slate', color: '#64748b' },
		{ name: 'Amber', color: '#d97706' }
	];

	function colorField( label, value, onChange ) {
		return el( 'div', { className: 'pgb-color-field' },
			el( 'p', { className: 'pgb-control-label' }, label ),
			el( ColorPalette, { colors: palette, value: value, clearable: false, onChange: onChange } )
		);
	}

	function avatarField( a, set ) {
		return el(
			'div',
			{ className: 'pgb-image-field' },
			el( 'p', { className: 'pgb-control-label' }, __( 'Author photo', 'custom-gutenberg-blocks' ) ),
			a.avatarUrl ? el( 'img', { src: a.avatarUrl, alt: '', className: 'pgb-image-field__avatar-preview' } ) : null,
			el(
				MediaUploadCheck,
				null,
				el( MediaUpload, {
					allowedTypes: [ 'image' ],
					value: a.avatarId,
					onSelect: function ( media ) {
						set( { avatarId: media.id, avatarUrl: media.url, avatarAlt: media.alt || '' } );
					},
					render: function ( media ) {
						return el( Button, { variant: 'secondary', onClick: media.open },
							a.avatarUrl ? __( 'Replace photo', 'custom-gutenberg-blocks' ) : __( 'Choose photo', 'custom-gutenberg-blocks' )
						);
					}
				} )
			),
			a.avatarUrl ? el( Button, {
				variant: 'tertiary',
				isDestructive: true,
				onClick: function () { set( { avatarId: undefined, avatarUrl: '', avatarAlt: '' } ); }
			}, __( 'Remove photo', 'custom-gutenberg-blocks' ) ) : null,
			a.avatarUrl ? el( TextControl, {
				label: __( 'Photo alternative text', 'custom-gutenberg-blocks' ),
				value: a.avatarAlt,
				onChange: function ( value ) { set( { avatarAlt: value } ); }
			} ) : null
		);
	}

	function testimonialStyle( a ) {
		return {
			'--pgb-testimonial-bg': a.backgroundColor,
			'--pgb-testimonial-text': a.textColor,
			'--pgb-testimonial-accent': a.accentColor,
			'--pgb-testimonial-radius': a.borderRadius + 'px',
			'--pgb-testimonial-quote-size': a.quoteSize + 'px'
		};
	}

	function TestimonialAvatar( a ) {
		return a.avatarUrl ? el( 'img', {
			className: 'portfolio-testimonial__avatar',
			src: a.avatarUrl,
			alt: a.avatarAlt || '',
			loading: 'lazy'
		} ) : el( 'span', { className: 'portfolio-testimonial__avatar portfolio-testimonial__avatar--placeholder', 'aria-hidden': 'true' },
			( a.author || 'A' ).charAt( 0 ).toUpperCase()
		);
	}

	function TestimonialEdit( props ) {
		var a = props.attributes;
		var set = props.setAttributes;
		var blockProps = useBlockProps( {
			className: 'portfolio-testimonial portfolio-testimonial--' + a.layout,
			style: testimonialStyle( a )
		} );

		return el(
			Fragment,
			null,
			el(
				InspectorControls,
				null,
				el(
					PanelBody,
					{ title: __( 'Author and review', 'custom-gutenberg-blocks' ), initialOpen: true },
					el( TextControl, { label: __( 'Author name', 'custom-gutenberg-blocks' ), value: a.author, onChange: function ( value ) { set( { author: value } ); } } ),
					el( TextControl, { label: __( 'Role or job title', 'custom-gutenberg-blocks' ), value: a.role, onChange: function ( value ) { set( { role: value } ); } } ),
					el( TextControl, { label: __( 'Company', 'custom-gutenberg-blocks' ), value: a.company, onChange: function ( value ) { set( { company: value } ); } } ),
					el( RangeControl, { label: __( 'Rating', 'custom-gutenberg-blocks' ), value: a.rating, min: 1, max: 5, onChange: function ( value ) { set( { rating: value } ); } } ),
					el( ToggleControl, { label: __( 'Show rating', 'custom-gutenberg-blocks' ), checked: a.showRating, onChange: function ( value ) { set( { showRating: value } ); } } ),
					avatarField( a, set )
				),
				el(
					PanelBody,
					{ title: __( 'Card design', 'custom-gutenberg-blocks' ), initialOpen: false },
					el( SelectControl, {
						label: __( 'Layout', 'custom-gutenberg-blocks' ),
						value: a.layout,
						options: [
							{ label: __( 'Elevated card', 'custom-gutenberg-blocks' ), value: 'card' },
							{ label: __( 'Minimal quote', 'custom-gutenberg-blocks' ), value: 'minimal' },
							{ label: __( 'Featured panel', 'custom-gutenberg-blocks' ), value: 'featured' }
						],
						onChange: function ( value ) { set( { layout: value } ); }
					} ),
					colorField( __( 'Background', 'custom-gutenberg-blocks' ), a.backgroundColor, function ( value ) { set( { backgroundColor: value } ); } ),
					colorField( __( 'Text', 'custom-gutenberg-blocks' ), a.textColor, function ( value ) { set( { textColor: value } ); } ),
					colorField( __( 'Accent', 'custom-gutenberg-blocks' ), a.accentColor, function ( value ) { set( { accentColor: value } ); } ),
					el( RangeControl, { label: __( 'Corner radius', 'custom-gutenberg-blocks' ), value: a.borderRadius, min: 0, max: 36, onChange: function ( value ) { set( { borderRadius: value } ); } } ),
					el( RangeControl, { label: __( 'Quote font size', 'custom-gutenberg-blocks' ), value: a.quoteSize, min: 16, max: 30, onChange: function ( value ) { set( { quoteSize: value } ); } } )
				)
			),
			el(
				'figure',
				blockProps,
				el(
					'div',
					{ className: 'portfolio-testimonial__top' },
					TestimonialAvatar( a ),
					el( 'div', { className: 'portfolio-testimonial__identity' },
						el( 'strong', null, a.author || __( 'Author name', 'custom-gutenberg-blocks' ) ),
						a.role ? el( 'span', null, a.role ) : null,
						a.company ? el( 'span', { className: 'portfolio-testimonial__company' }, a.company ) : null
					)
				),
				a.showRating ? el( 'div', { className: 'portfolio-testimonial__stars', 'aria-label': a.rating + ' out of 5 stars' }, '★'.repeat( Math.max( 0, Math.min( 5, a.rating ) ) ) ) : null,
				el( RichText, {
					tagName: 'blockquote',
					className: 'portfolio-testimonial__quote',
					value: a.quote,
					placeholder: __( 'Write a genuine customer testimonial…', 'custom-gutenberg-blocks' ),
					onChange: function ( value ) { set( { quote: value } ); }
				} )
			)
		);
	}

	function TestimonialSave( props ) {
		var a = props.attributes;
		var blockProps = useBlockProps.save( {
			className: 'portfolio-testimonial portfolio-testimonial--' + a.layout,
			style: testimonialStyle( a )
		} );

		return el(
			'figure',
			blockProps,
			el(
				'div',
				{ className: 'portfolio-testimonial__top' },
				TestimonialAvatar( a ),
				el( 'div', { className: 'portfolio-testimonial__identity' },
					el( 'strong', null, a.author ),
					a.role ? el( 'span', null, a.role ) : null,
					a.company ? el( 'span', { className: 'portfolio-testimonial__company' }, a.company ) : null
				)
			),
			a.showRating ? el( 'div', { className: 'portfolio-testimonial__stars', 'aria-label': a.rating + ' out of 5 stars' }, '★'.repeat( Math.max( 0, Math.min( 5, a.rating ) ) ) ) : null,
			el( RichText.Content, { tagName: 'blockquote', className: 'portfolio-testimonial__quote', value: a.quote } )
		);
	}

	function TestimonialLegacySave( props ) {
		var a = props.attributes;
		var blockProps = useBlockProps.save( { className: 'portfolio-testimonial' } );
		return el(
			'figure',
			blockProps,
			el( 'div', { className: 'portfolio-testimonial__stars', 'aria-label': a.rating + ' out of 5 stars' }, '★'.repeat( a.rating ) ),
			el( RichText.Content, { tagName: 'blockquote', className: 'portfolio-testimonial__quote', value: a.quote } ),
			el( 'figcaption', { className: 'portfolio-testimonial__caption' },
				el( 'strong', null, a.author ),
				a.role ? el( 'span', null, a.role ) : null
			)
		);
	}

	registerBlockType( 'riyaarun/testimonial', {
		edit: TestimonialEdit,
		save: TestimonialSave,
		deprecated: [ {
			attributes: {
				quote: { type: 'string', default: 'The team made a real difference to our project.' },
				author: { type: 'string', default: 'Alex Morgan' },
				role: { type: 'string', default: 'Customer' },
				rating: { type: 'number', default: 5 }
			},
			save: TestimonialLegacySave
		} ]
	} );
} )( window.wp );
