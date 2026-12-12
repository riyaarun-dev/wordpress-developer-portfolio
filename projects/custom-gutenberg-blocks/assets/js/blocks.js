( function ( wp ) {
	'use strict';

	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var registerBlockType = wp.blocks.registerBlockType;
	var RichText = wp.blockEditor.RichText;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var PanelBody = wp.components.PanelBody;
	var TextControl = wp.components.TextControl;
	var SelectControl = wp.components.SelectControl;
	var ToggleControl = wp.components.ToggleControl;
	var RangeControl = wp.components.RangeControl;
	var __ = wp.i18n.__;

	registerBlockType( 'portfolio/hero', {
		title: __( 'Portfolio Hero', 'custom-gutenberg-blocks' ),
		description: __( 'A configurable hero section with a call-to-action.', 'custom-gutenberg-blocks' ),
		icon: 'cover-image',
		category: 'design',
		attributes: {
			heading: { type: 'string', default: 'Build something remarkable.' },
			description: { type: 'string', default: 'Introduce your service, product, or important page.' },
			buttonText: { type: 'string', default: 'Get started' },
			buttonUrl: { type: 'string', default: '#contact' },
			alignment: { type: 'string', default: 'center' },
			backgroundColor: { type: 'string', default: '#172554' },
			textColor: { type: 'string', default: '#ffffff' }
		},
		supports: { align: [ 'wide', 'full' ], html: false },
		edit: function ( props ) {
			var a = props.attributes;
			var set = props.setAttributes;
			var blockProps = useBlockProps( {
				className: 'portfolio-hero',
				style: { backgroundColor: a.backgroundColor, color: a.textColor, textAlign: a.alignment }
			} );

			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Hero settings', 'custom-gutenberg-blocks' ), initialOpen: true },
						el( TextControl, {
							label: __( 'Button text', 'custom-gutenberg-blocks' ),
							value: a.buttonText,
							onChange: function ( value ) { set( { buttonText: value } ); }
						} ),
						el( TextControl, {
							label: __( 'Button URL', 'custom-gutenberg-blocks' ),
							value: a.buttonUrl,
							onChange: function ( value ) { set( { buttonUrl: value } ); }
						} ),
						el( SelectControl, {
							label: __( 'Text alignment', 'custom-gutenberg-blocks' ),
							value: a.alignment,
							options: [
								{ label: 'Left', value: 'left' },
								{ label: 'Center', value: 'center' },
								{ label: 'Right', value: 'right' }
							],
							onChange: function ( value ) { set( { alignment: value } ); }
						} ),
						el( TextControl, {
							label: __( 'Background color (hex)', 'custom-gutenberg-blocks' ),
							value: a.backgroundColor,
							onChange: function ( value ) { set( { backgroundColor: value } ); }
						} ),
						el( TextControl, {
							label: __( 'Text color (hex)', 'custom-gutenberg-blocks' ),
							value: a.textColor,
							onChange: function ( value ) { set( { textColor: value } ); }
						} )
					)
				),
				el(
					'section',
					blockProps,
					el( RichText, {
						tagName: 'h2',
						className: 'portfolio-hero__heading',
						value: a.heading,
						allowedFormats: [],
						placeholder: __( 'Write a heading…', 'custom-gutenberg-blocks' ),
						onChange: function ( value ) { set( { heading: value } ); }
					} ),
					el( RichText, {
						tagName: 'p',
						className: 'portfolio-hero__description',
						value: a.description,
						placeholder: __( 'Write a supporting description…', 'custom-gutenberg-blocks' ),
						onChange: function ( value ) { set( { description: value } ); }
					} ),
					a.buttonText ? el( 'span', { className: 'portfolio-button portfolio-button--preview' }, a.buttonText ) : null
				)
			);
		},
		save: function ( props ) {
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
	} );

	registerBlockType( 'portfolio/testimonial', {
		title: __( 'Portfolio Testimonial', 'custom-gutenberg-blocks' ),
		description: __( 'A testimonial card with an editable quote and author details.', 'custom-gutenberg-blocks' ),
		icon: 'format-quote',
		category: 'widgets',
		attributes: {
			quote: { type: 'string', default: 'The team made a real difference to our project.' },
			author: { type: 'string', default: 'Alex Morgan' },
			role: { type: 'string', default: 'Customer' },
			rating: { type: 'number', default: 5 }
		},
		supports: { align: [ 'wide' ], html: false },
		edit: function ( props ) {
			var a = props.attributes;
			var set = props.setAttributes;
			var blockProps = useBlockProps( { className: 'portfolio-testimonial' } );

			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Testimonial settings', 'custom-gutenberg-blocks' ), initialOpen: true },
						el( TextControl, {
							label: __( 'Author name', 'custom-gutenberg-blocks' ),
							value: a.author,
							onChange: function ( value ) { set( { author: value } ); }
						} ),
						el( TextControl, {
							label: __( 'Role or company', 'custom-gutenberg-blocks' ),
							value: a.role,
							onChange: function ( value ) { set( { role: value } ); }
						} ),
						el( RangeControl, {
							label: __( 'Rating', 'custom-gutenberg-blocks' ),
							value: a.rating,
							min: 1,
							max: 5,
							onChange: function ( value ) { set( { rating: value } ); }
						} )
					)
				),
				el(
					'figure',
					blockProps,
					el( 'div', { className: 'portfolio-testimonial__stars', 'aria-label': a.rating + ' out of 5 stars' }, '★'.repeat( a.rating ) ),
					el( RichText, {
						tagName: 'blockquote',
						className: 'portfolio-testimonial__quote',
						value: a.quote,
						placeholder: __( 'Write the testimonial…', 'custom-gutenberg-blocks' ),
						onChange: function ( value ) { set( { quote: value } ); }
					} ),
					el( 'figcaption', { className: 'portfolio-testimonial__caption' },
						el( 'strong', null, a.author ),
						a.role ? el( 'span', null, a.role ) : null
					)
				)
			);
		},
		save: function ( props ) {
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
	} );

	registerBlockType( 'portfolio/faq', {
		title: __( 'Portfolio FAQ', 'custom-gutenberg-blocks' ),
		description: __( 'An FAQ item using native details and summary elements.', 'custom-gutenberg-blocks' ),
		icon: 'editor-help',
		category: 'widgets',
		attributes: {
			question: { type: 'string', default: 'How does this work?' },
			answer: { type: 'string', default: 'Add a clear answer to this frequently asked question.' },
			openByDefault: { type: 'boolean', default: false }
		},
		supports: { align: [ 'wide' ], html: false },
		edit: function ( props ) {
			var a = props.attributes;
			var set = props.setAttributes;
			var blockProps = useBlockProps( { className: 'portfolio-faq-editor' } );

			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'FAQ settings', 'custom-gutenberg-blocks' ), initialOpen: true },
						el( ToggleControl, {
							label: __( 'Open by default', 'custom-gutenberg-blocks' ),
							checked: a.openByDefault,
							onChange: function ( value ) { set( { openByDefault: value } ); }
						} )
					)
				),
				el(
					'div',
					blockProps,
					el( RichText, {
						tagName: 'h3',
						className: 'portfolio-faq__question',
						value: a.question,
						allowedFormats: [],
						placeholder: __( 'Write the question…', 'custom-gutenberg-blocks' ),
						onChange: function ( value ) { set( { question: value } ); }
					} ),
					el( RichText, {
						tagName: 'p',
						className: 'portfolio-faq__answer',
						value: a.answer,
						placeholder: __( 'Write the answer…', 'custom-gutenberg-blocks' ),
						onChange: function ( value ) { set( { answer: value } ); }
					} )
				)
			);
		},
		save: function ( props ) {
			var a = props.attributes;
			var blockProps = useBlockProps.save( {
				className: 'portfolio-faq',
				open: a.openByDefault ? true : undefined
			} );
			return el(
				'details',
				blockProps,
				el( 'summary', { className: 'portfolio-faq__summary' }, a.question ),
				el( RichText.Content, { tagName: 'div', className: 'portfolio-faq__answer', value: a.answer } )
			);
		}
	} );
} )( window.wp );
