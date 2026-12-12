( function ( wp ) {
	'use strict';

	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var useEffect = wp.element.useEffect;
	var registerBlockType = wp.blocks.registerBlockType;
	var RichText = wp.blockEditor.RichText;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var PanelBody = wp.components.PanelBody;
	var PanelRow = wp.components.PanelRow;
	var TextControl = wp.components.TextControl;
	var TextareaControl = wp.components.TextareaControl;
	var SelectControl = wp.components.SelectControl;
	var ToggleControl = wp.components.ToggleControl;
	var RangeControl = wp.components.RangeControl;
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
		{ name: 'Amber', color: '#f6c453' }
	];

	function colorField( label, value, onChange ) {
		return el( 'div', { className: 'pgb-color-field' },
			el( 'p', { className: 'pgb-control-label' }, label ),
			el( ColorPalette, { colors: palette, value: value, clearable: false, onChange: onChange } )
		);
	}

	function faqStyle( a ) {
		return {
			'--pgb-faq-bg': a.backgroundColor,
			'--pgb-faq-question': a.questionColor,
			'--pgb-faq-answer': a.answerColor,
			'--pgb-faq-accent': a.accentColor,
			'--pgb-faq-border': a.borderColor,
			'--pgb-faq-radius': a.borderRadius + 'px',
			'--pgb-faq-spacing': a.itemSpacing + 'px'
		};
	}

	function changeItem( items, index, key, value ) {
		var next = items.slice();
		var updated = Object.assign( {}, next[ index ] );
		updated[ key ] = value;
		next[ index ] = updated;
		return next;
	}

	function FAQEdit( props ) {
		var a = props.attributes;
		var set = props.setAttributes;
		var items = Array.isArray( a.items ) ? a.items : [];
		var blockProps = useBlockProps( {
			className: 'portfolio-faq-list portfolio-faq-list--' + a.iconStyle,
			style: faqStyle( a )
		} );

		useEffect( function () {
			if ( ! a.groupId && props.clientId ) {
				set( { groupId: 'pgb-faq-' + props.clientId.replace( /[^a-zA-Z0-9_-]/g, '' ) } );
			}
		}, [ a.groupId, props.clientId ] );

		var itemControls = items.map( function ( item, index ) {
			return el(
				PanelBody,
				{ title: __( 'Question', 'custom-gutenberg-blocks' ) + ' ' + ( index + 1 ), initialOpen: index === 0, key: 'faq-control-' + index },
				el( TextControl, {
					label: __( 'Question', 'custom-gutenberg-blocks' ),
					value: item.question || '',
					onChange: function ( value ) { set( { items: changeItem( items, index, 'question', value ) } ); }
				} ),
				el( TextareaControl, {
					label: __( 'Answer', 'custom-gutenberg-blocks' ),
					value: item.answer || '',
					rows: 4,
					onChange: function ( value ) { set( { items: changeItem( items, index, 'answer', value ) } ); }
				} ),
				el(
					PanelRow,
					null,
					el( Button, {
						variant: 'tertiary',
						icon: 'arrow-up',
						label: __( 'Move question up', 'custom-gutenberg-blocks' ),
						disabled: index === 0,
						onClick: function () {
							var next = items.slice();
							var previous = next[ index - 1 ];
							next[ index - 1 ] = next[ index ];
							next[ index ] = previous;
							set( { items: next } );
						}
					} ),
					el( Button, {
						variant: 'tertiary',
						icon: 'arrow-down',
						label: __( 'Move question down', 'custom-gutenberg-blocks' ),
						disabled: index === items.length - 1,
						onClick: function () {
							var next = items.slice();
							var following = next[ index + 1 ];
							next[ index + 1 ] = next[ index ];
							next[ index ] = following;
							set( { items: next } );
						}
					} ),
					el( Button, {
						variant: 'tertiary',
						isDestructive: true,
						icon: 'trash',
						label: __( 'Remove question', 'custom-gutenberg-blocks' ),
						onClick: function () {
							set( { items: items.filter( function ( unused, itemIndex ) { return itemIndex !== index; } ) } );
						}
					} )
				)
			);
		} );

		var previewItems = items.map( function ( item, index ) {
			return el(
				'div',
				{ className: 'portfolio-faq-list__item', key: 'faq-preview-' + index },
				el(
					'div',
					{ className: 'portfolio-faq-list__question' },
					el( 'span', null, item.question || __( 'Add a question in block settings', 'custom-gutenberg-blocks' ) ),
					el( 'span', { className: 'portfolio-faq-list__icon', 'aria-hidden': 'true' }, a.iconStyle === 'chevron' ? '⌄' : '＋' )
				),
				el( 'p', { className: 'portfolio-faq-list__answer' }, item.answer || __( 'Add an answer in block settings.', 'custom-gutenberg-blocks' ) )
			);
		} );

		return el(
			Fragment,
			null,
			el(
				InspectorControls,
				null,
				el(
					PanelBody,
					{ title: __( 'FAQ items', 'custom-gutenberg-blocks' ), initialOpen: true },
					itemControls,
					el( Button, {
						variant: 'primary',
						onClick: function () {
							set( { items: items.concat( [ { question: '', answer: '' } ] ) } );
						}
					}, __( 'Add question', 'custom-gutenberg-blocks' ) )
				),
				el(
					PanelBody,
					{ title: __( 'Accordion behavior', 'custom-gutenberg-blocks' ), initialOpen: false },
					el( ToggleControl, {
						label: __( 'Open first question by default', 'custom-gutenberg-blocks' ),
						checked: a.openFirstByDefault,
						onChange: function ( value ) { set( { openFirstByDefault: value } ); }
					} ),
					el( ToggleControl, {
						label: __( 'Allow multiple answers open', 'custom-gutenberg-blocks' ),
						checked: a.allowMultipleOpen,
						onChange: function ( value ) { set( { allowMultipleOpen: value } ); }
					} ),
					el( SelectControl, {
						label: __( 'Accordion icon', 'custom-gutenberg-blocks' ),
						value: a.iconStyle,
						options: [
							{ label: __( 'Plus / minus', 'custom-gutenberg-blocks' ), value: 'plus' },
							{ label: __( 'Chevron', 'custom-gutenberg-blocks' ), value: 'chevron' }
						],
						onChange: function ( value ) { set( { iconStyle: value } ); }
					} )
				),
				el(
					PanelBody,
					{ title: __( 'Colors and spacing', 'custom-gutenberg-blocks' ), initialOpen: false },
					colorField( __( 'Background', 'custom-gutenberg-blocks' ), a.backgroundColor, function ( value ) { set( { backgroundColor: value } ); } ),
					colorField( __( 'Question text', 'custom-gutenberg-blocks' ), a.questionColor, function ( value ) { set( { questionColor: value } ); } ),
					colorField( __( 'Answer text', 'custom-gutenberg-blocks' ), a.answerColor, function ( value ) { set( { answerColor: value } ); } ),
					colorField( __( 'Accent', 'custom-gutenberg-blocks' ), a.accentColor, function ( value ) { set( { accentColor: value } ); } ),
					colorField( __( 'Border', 'custom-gutenberg-blocks' ), a.borderColor, function ( value ) { set( { borderColor: value } ); } ),
					el( RangeControl, { label: __( 'Corner radius', 'custom-gutenberg-blocks' ), value: a.borderRadius, min: 0, max: 32, onChange: function ( value ) { set( { borderRadius: value } ); } } ),
					el( RangeControl, { label: __( 'Space between questions', 'custom-gutenberg-blocks' ), value: a.itemSpacing, min: 0, max: 32, onChange: function ( value ) { set( { itemSpacing: value } ); } } )
				)
			),
			el(
				'div',
				blockProps,
				items.length ? previewItems : el( 'p', { className: 'portfolio-faq-list__empty' }, __( 'No questions yet. Use “Add question” in the block settings.', 'custom-gutenberg-blocks' ) )
			)
		);
	}

	function FAQSave( props ) {
		var a = props.attributes;
		var items = Array.isArray( a.items ) ? a.items : [];
		var blockProps = useBlockProps.save( {
			className: 'portfolio-faq-list portfolio-faq-list--' + a.iconStyle,
			style: faqStyle( a ),
			'data-allow-multiple': a.allowMultipleOpen ? 'true' : 'false'
		} );

		return el(
			'div',
			blockProps,
			items.map( function ( item, index ) {
				var detailsProps = {};
				if ( a.openFirstByDefault && index === 0 ) {
					detailsProps.open = true;
				}
				if ( ! a.allowMultipleOpen && a.groupId ) {
					detailsProps.name = a.groupId;
				}
				return el(
					'details',
					Object.assign( { className: 'portfolio-faq-list__item', key: 'faq-item-' + index }, detailsProps ),
					el(
						'summary',
						{ className: 'portfolio-faq-list__question' },
						el( 'span', null, item.question || '' ),
						el( 'span', { className: 'portfolio-faq-list__icon', 'aria-hidden': 'true' }, a.iconStyle === 'chevron' ? '⌄' : '＋' )
					),
					el( 'div', { className: 'portfolio-faq-list__answer' }, item.answer || '' )
				);
			} )
		);
	}

	function FAQLegacySave( props ) {
		var a = props.attributes;
		var detailsProps = a.openByDefault ? { open: true } : {};
		var blockProps = useBlockProps.save( Object.assign( { className: 'portfolio-faq' }, detailsProps ) );
		return el(
			'details',
			blockProps,
			el( 'summary', { className: 'portfolio-faq__summary' }, a.question ),
			el( RichText.Content, { tagName: 'div', className: 'portfolio-faq__answer', value: a.answer } )
		);
	}

	registerBlockType( 'riyaarun/faq', {
		edit: FAQEdit,
		save: FAQSave,
		deprecated: [ {
			attributes: {
				question: { type: 'string', default: 'How does this work?' },
				answer: { type: 'string', default: 'Add a clear answer to this frequently asked question.' },
				openByDefault: { type: 'boolean', default: false }
			},
			save: FAQLegacySave,
			migrate: function ( a ) {
				return {
					items: [ { question: a.question || '', answer: a.answer || '' } ],
					openFirstByDefault: !! a.openByDefault,
					allowMultipleOpen: true,
					iconStyle: 'plus',
					backgroundColor: '#ffffff',
					questionColor: '#172033',
					answerColor: '#64748b',
					accentColor: '#2457c5',
					borderColor: '#e2e8f0',
					borderRadius: 14,
					itemSpacing: 12,
					groupId: ''
				};
			}
		} ]
	} );
} )( window.wp );
