/* global wp */
const $ = window.jQuery;

$( function () {
	const $list    = $( '#mobile-gallery-list' );
	const $input   = $( '#mobile_gallery_ids' );
	const $btnClear = $( '.mobile-gallery-clear' );

	function getIds() {
		return $input.val().split( ',' ).filter( Boolean );
	}

	function setIds( ids ) {
		$input.val( ids.join( ',' ) );
		$btnClear.toggle( ids.length > 0 );
	}

	function addItem( id, thumbUrl ) {
		$list.append(
			`<li data-id="${ id }">
				<img src="${ thumbUrl }" alt="" />
				<button type="button" class="mobile-gallery-remove" title="Remover">
					<span class="dashicons dashicons-no-alt"></span>
				</button>
			</li>`
		);
	}

	// Open media library
	$( document ).on( 'click', '.mobile-gallery-add', function () {
		const frame = wp.media( {
			title    : 'Selecionar imagens para Galeria Mobile',
			button   : { text: 'Adicionar à galeria mobile' },
			multiple : true,
			library  : { type: 'image' },
		} );

		frame.on( 'select', function () {
			const ids        = getIds();
			const selection  = frame.state().get( 'selection' );

			selection.each( function ( attachment ) {
				const id = String( attachment.get( 'id' ) );

				if ( ids.includes( id ) ) {
					return;
				}

				ids.push( id );

				const sizes = attachment.get( 'sizes' );
				const thumb = sizes && sizes.thumbnail
					? sizes.thumbnail.url
					: attachment.get( 'url' );

				addItem( id, thumb );
			} );

			setIds( ids );
		} );

		frame.open();
	} );

	// Remove single image
	$( document ).on( 'click', '.mobile-gallery-remove', function () {
		const $li      = $( this ).closest( 'li' );
		const removedId = String( $li.data( 'id' ) );
		const ids       = getIds().filter( ( id ) => id !== removedId );

		setIds( ids );
		$li.remove();
	} );

	// Clear all
	$( document ).on( 'click', '.mobile-gallery-clear', function () {
		$list.empty();
		setIds( [] );
	} );
} );
