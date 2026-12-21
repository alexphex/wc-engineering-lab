( () => {
	const form = document.querySelector( 'form.woocommerce-cart-form' );
	if ( ! form || ! window.wcelCart ) {
		return;
	}

	const { ajaxUrl, nonce } = window.wcelCart;
	const timers = new Map();
	const controllers = new Map();

	// Add the - and + buttons around each quantity input.
	form.querySelectorAll( '.quantity' ).forEach( ( wrap ) => {
		const make = ( dir, label ) => {
			const btn = document.createElement( 'button' );
			btn.type = 'button';
			btn.className = 'wcel-qty-btn';
			btn.dataset.dir = dir;
			btn.textContent = label;
			return btn;
		};
		wrap.prepend( make( 'down', '−' ) );
		wrap.append( make( 'up', '+' ) );
	} );

	async function sendQuantity( input, qty ) {
		const key = input.name.match( /cart\[([^\]]+)\]/ )[ 1 ];
		const row = input.closest( 'tr' );

		controllers.get( key )?.abort();
		const controller = new AbortController();
		controllers.set( key, controller );
		row.classList.add( 'is-loading' );

		const body = new URLSearchParams( { action: 'wcel_update_qty', nonce, key, qty } );

		try {
			const res = await fetch( ajaxUrl, {
				method: 'POST',
				body,
				signal: controller.signal,
				credentials: 'same-origin',
			} );
			const json = await res.json();

			if ( ! json.success ) {
				throw new Error( json.data?.message || 'Update failed' );
			}

			const data = json.data;
			if ( data.empty || data.removed ) {
				window.location.reload();
				return;
			}

			row.querySelector( '.product-subtotal' ).innerHTML = data.lineSubtotal;
			document.querySelector( '.cart_totals' ).outerHTML = data.totalsHtml;
			document.querySelectorAll( '.wcel-cart-count' ).forEach( ( el ) => {
				el.textContent = data.count;
			} );
		} catch ( err ) {
			if ( err.name === 'AbortError' ) {
				return; // A newer request replaced this one.
			}
			console.error( err );
			window.location.reload(); // Resync with the server.
		} finally {
			if ( controllers.get( key ) === controller ) {
				controllers.delete( key );
				row.classList.remove( 'is-loading' );
			}
		}
	}

	form.addEventListener( 'click', ( e ) => {
		const btn = e.target.closest( '.wcel-qty-btn' );
		if ( ! btn ) {
			return;
		}

		const input = btn.closest( '.quantity' ).querySelector( 'input.qty' );
		const step = parseFloat( input.step ) || 1;
		const max = parseFloat( input.max ) || Infinity;
		const current = parseFloat( input.value ) || 0;
		const next = Math.min( max, Math.max( 0, current + ( btn.dataset.dir === 'up' ? step : -step ) ) );

		input.value = next;

		// Debounce: send only after the last click.
		clearTimeout( timers.get( input.name ) );
		timers.set( input.name, setTimeout( () => sendQuantity( input, next ), 300 ) );
	} );
} )();