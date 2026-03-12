( function ( $ ) {
	$( document ).ready( function () {
		const overlay = $( '.bbpc-search-overlay' );

		/**
		 * Highlight matching keyword text in search results.
		 *
		 * @param {string} keyword - The search keyword to highlight.
		 */
		const highlightKeyword = function ( keyword ) {
			const isHighlight = $( '#searchInput' ).data( 'highlight' );
			if ( ! isHighlight || ! keyword ) {
				return;
			}

			// Escape special regex characters.
			const escaped = keyword.replace( /[.*+?^${}()|[\]\\]/g, '\\$&' );
			const regex = new RegExp( '(' + escaped + ')', 'gi' );

			$( '#bbpc-search-result .search-result-item a' ).each( function () {
				const text = $( this ).text();
				const highlighted = text.replace( regex, '<mark class="frmx-search-highlight">$1</mark>' );
				$( this ).html( highlighted );
			} );
		};

		// Show overlay on input or result click
		$(
			'#searchInput, #bbpc-search-result, .bbpc-search-keyword ul li a'
		).on( 'click', function () {
			overlay.css( 'display', 'block' ).addClass( 'active' );
		} );

		// Hide overlay
		overlay.on( 'click', function () {
			overlay.css( 'display', 'none' ).removeClass( 'active' );
		} );

		// Focus in search input
		$( '.bbpc_search_form_wrapper' ).on( 'focusin', function () {
			$( '.body_dark #searchInput' ).addClass( 'input_focused' );
			if ( $( '#bbpc-search-result.ajax-search' ).length > 0 ) {
				$( '.body_dark #searchInput' ).addClass( 'input_focused' );
			}
		} );

		// Focus out search input
		$( '.bbpc_search_form_wrapper' ).on( 'focusout', function () {
			if ( $( '#bbpc-search-result.ajax-search' ).length > 0 ) {
				$( '.body_dark #searchInput' ).addClass( 'input_focused' );
			} else {
				$( '.body_dark #searchInput' ).removeClass( 'input_focused' );
			}
		} );

		$( '#searchInput' ).on( 'keyup', function () {
			$( '.click_capture' ).css( { opacity: '0', visibility: 'hidden' } );
		} );

        // Debounced AJAX search — only when AJAX search is enabled.
        const isAjaxSearch = $( '#searchInput' ).data( 'ajax-search' );
        if ( isAjaxSearch ) {
            let debounceTimer;
            $('#searchInput').on('keyup', function () {
                $('.not-found-text').hide();
                clearTimeout(debounceTimer);
                const searchInput = $(this).val();
                const postType = $(this).data('post-type') || '';
                const ajax_url = forumax_localize_script.ajaxurl;
                const nonce = forumax_localize_script.nonce;

                debounceTimer = setTimeout(function () {
                    if (searchInput !== '') {
                        $.ajax({
                            url: ajax_url,
                            method: 'POST',
                            data: {
                                action: 'forumax_search_data_fetch',
                                keyword: searchInput,
                                post_type: postType,
                                nonce: nonce
                            },
                            beforeSend: function () {
                                $('.spinner').css('display', 'flex');
                            },
                            success: function (data) {
                                $('#bbpc-search-result').html(data).addClass('ajax-search');
                                $('.spinner').hide();

								const no_result = $(
									'.tab-item.active.all-active'
								).attr( 'data-noresult' );
								if ( no_result ) {
									const msg = no_result.replace( /-/g, ' ' );
									$( '#bbpc-search-result' ).html(
										'<h5 class="bbpc-not-found-text">' +
											msg +
											'</h5>'
									);
									$( '.bbpc-not-found-text' ).show();
								} else {
									highlightKeyword( searchInput );
								}
							},
						} );
						/* eslint-enable camelCase */
					}
				}, 1000 );
			} );
        }

        // Keyword click handler — AJAX only when enabled.
        $('.bbpc-search-keyword ul li a').on('click', function (e) {
            e.preventDefault();
            const content = $(this).text().trim();
            const postType = $('#searchInput').data('post-type') || '';
            const ajax_url = forumax_localize_script.ajaxurl;
            const nonce = forumax_localize_script.nonce;
            $('#searchInput').val(content).focus();

            if ( ! isAjaxSearch ) {
                // Submit the form normally when AJAX search is disabled.
                $( '#searchInput' ).closest( 'form' ).submit();
                return;
            }

            if (content !== '') {
                $.ajax({
                    url: ajax_url,
                    method: 'POST',
                    data: {
                        action: 'forumax_search_data_fetch',
                        keyword: content,
                        post_type: postType,
                        nonce: nonce
                    },
                    beforeSend: function () {
                        $('.spinner').css('display', 'flex');
                    },
                    success: function (data) {
                        $('#bbpc-search-result').html(data).addClass('ajax-search');
                        $('.spinner').hide();

						const no_result = $(
							'.tab-item.active.all-active'
						).attr( 'data-noresult' );
						if ( no_result ) {
							const msg = no_result.replace( /-/g, ' ' );
							$( '#bbpc-search-result' ).html(
								'<h5 class="bbpc-not-found-text">' +
									msg +
									'</h5>'
							);
							$( '.bbpc-not-found-text' ).show();
						} else {
							highlightKeyword( content );
						}
					},
				} );
				/* eslint-enable camelcase */
			}
		} );

		// Clear search input
		$( '#searchInput' ).on( 'input', function () {
			if ( this.value === '' ) {
				$( '#bbpc-search-result' ).removeClass( 'ajax-search' );
			}
		} );

		// Overlay behavior
		$( '#searchInput' ).on( 'focus', function () {
			$( 'body' ).addClass( 'bbpc-search-overlay' );
			// Ensure the form is positioned so z-index takes effect
			$( 'form.bbpc_search_form_wrapper' ).css( {
				position: 'relative',
				'z-index': '999',
			} );
		} );

		$( '.bbpc-search-overlay' ).on( 'click', function () {
			$( 'body' ).removeClass( 'bbpc-search-overlay' );
			// Revert the temporary positioning and z-index
			$( 'form.bbpc_search_form_wrapper' ).css( {
				'z-index': '',
				position: '',
			} );
		} );
	} );
} )( jQuery ); /* eslint-disable-line no-undef */
