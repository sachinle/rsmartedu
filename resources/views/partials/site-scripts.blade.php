{{-- Scripts shared by every page, in the original load order. --}}
<script>
				const lazyloadRunObserver = () => {
					const lazyloadBackgrounds = document.querySelectorAll( `.e-con.e-parent:not(.e-lazyloaded)` );
					const lazyloadBackgroundObserver = new IntersectionObserver( ( entries ) => {
						entries.forEach( ( entry ) => {
							if ( entry.isIntersecting ) {
								let lazyloadBackground = entry.target;
								if( lazyloadBackground ) {
									lazyloadBackground.classList.add( 'e-lazyloaded' );
								}
								lazyloadBackgroundObserver.unobserve( entry.target );
							}
						});
					}, { rootMargin: '200px 0px 200px 0px' } );
					lazyloadBackgrounds.forEach( ( lazyloadBackground ) => {
						lazyloadBackgroundObserver.observe( lazyloadBackground );
					} );
				};
				const events = [
					'DOMContentLoaded',
					'elementor/lazyload/observe',
				];
				events.forEach( ( event ) => {
					document.addEventListener( event, lazyloadRunObserver );
				} );
			</script>
<script>
			/(trident|msie)/i.test(navigator.userAgent)&&document.getElementById&&window.addEventListener&&window.addEventListener("hashchange",function(){var t,e=location.hash.substring(1);/^[A-z0-9_-]+$/.test(e)&&(t=document.getElementById(e))&&(/^(?:a|select|input|button|textarea)$/i.test(t.tagName)||(t.tabIndex=-1),t.focus())},!1);
			</script>
<script id="astra-theme-js-js-extra">
var astra = {"break_point":"921","isRtl":"","is_scroll_to_id":"1","is_scroll_to_top":"1","is_header_footer_builder_active":"1","responsive_cart_click":"flyout","palette_key":""};
//# sourceURL=astra-theme-js-js-extra
</script>
<script src="{{ asset('vendor/astra/assets/js/minified/frontend.min.js') }}" id="astra-theme-js-js"></script>
<script src="{{ asset('vendor/elementskit-lite/libs/framework/assets/js/frontend-script.js') }}" id="elementskit-framework-js-frontend-js"></script>
<script id="elementskit-framework-js-frontend-js-after">
		var elementskit = {
			resturl: '{{ url('api/elementskit/v1') }}/',
		}

		
//# sourceURL=elementskit-framework-js-frontend-js-after
</script>
<script src="{{ asset('vendor/elementskit-lite/widgets/init/assets/js/widget-scripts.js') }}" id="ekit-widget-scripts-js"></script>
<script id="eael-general-js-extra">
var localize = {"ajaxurl":"{{ url('ajax') }}","nonce":"7d51e90341","i18n":{"added":"Added ","compare":"Compare","loading":"Loading..."},"eael_translate_text":{"required_text":"is a required field","invalid_text":"Invalid","billing_text":"Billing","shipping_text":"Shipping","fg_mfp_counter_text":"of"},"page_permalink":"{{ route('home') }}","cart_redirectition":"","cart_page_url":"","el_breakpoints":{"mobile":{"label":"Mobile Portrait","value":767,"default_value":767,"direction":"max","is_enabled":true},"mobile_extra":{"label":"Mobile Landscape","value":880,"default_value":880,"direction":"max","is_enabled":false},"tablet":{"label":"Tablet Portrait","value":1024,"default_value":1024,"direction":"max","is_enabled":true},"tablet_extra":{"label":"Tablet Landscape","value":1200,"default_value":1200,"direction":"max","is_enabled":false},"laptop":{"label":"Laptop","value":1366,"default_value":1366,"direction":"max","is_enabled":false},"widescreen":{"label":"Widescreen","value":2400,"default_value":2400,"direction":"min","is_enabled":false}}};
//# sourceURL=eael-general-js-extra
</script>
<script src="{{ asset('vendor/essential-addons/assets/front-end/js/view/general.min.js') }}" id="eael-general-js"></script>
<script src="{{ asset('vendor/unlimited-elements/assets_libraries/owl-carousel-new/owl.carousel.min.js') }}" id="owl-carousel-js"></script>
<script src="{{ asset('vendor/unlimited-elements/ac_assets/carousel_flip_box/ue-flip-box-item.js') }}" id="uc_ac_assets_file_ue_flip_box_item_js_3131-js"></script>
<script src="{{ asset('vendor/unlimited-elements/ac_assets/uc_content_accordion/content_accordion.js') }}" id="uc_ac_assets_file_content_accordion_js_8295-js"></script>
<script src="{{ asset('vendor/unlimited-elements/ac_assets/logo_marquee/logo-marquee.js') }}" id="uc_ac_assets_file_logo_marquee_js_4605-js"></script>
<script src="{{ asset('vendor/elementor/assets/js/webpack.runtime.min.js') }}" id="elementor-webpack-runtime-js"></script>
<script src="{{ asset('vendor/elementor/assets/js/frontend-modules.min.js') }}" id="elementor-frontend-modules-js"></script>
<script src="{{ asset('vendor/jquery/ui/core.min.js') }}" id="jquery-ui-core-js"></script>
<script id="elementor-frontend-js-before">
var elementorFrontendConfig = {"environmentMode":{"edit":false,"wpPreview":false,"isScriptDebug":false},"i18n":{"shareOnFacebook":"Share on Facebook","shareOnTwitter":"Share on Twitter","pinIt":"Pin it","download":"Download","downloadImage":"Download image","fullscreen":"Fullscreen","zoom":"Zoom","share":"Share","playVideo":"Play Video","previous":"Previous","next":"Next","close":"Close","a11yCarouselPrevSlideMessage":"Previous slide","a11yCarouselNextSlideMessage":"Next slide","a11yCarouselFirstSlideMessage":"This is the first slide","a11yCarouselLastSlideMessage":"This is the last slide","a11yCarouselPaginationBulletMessage":"Go to slide"},"is_rtl":false,"breakpoints":{"xs":0,"sm":480,"md":768,"lg":1025,"xl":1440,"xxl":1600},"responsive":{"breakpoints":{"mobile":{"label":"Mobile Portrait","value":767,"default_value":767,"direction":"max","is_enabled":true},"mobile_extra":{"label":"Mobile Landscape","value":880,"default_value":880,"direction":"max","is_enabled":false},"tablet":{"label":"Tablet Portrait","value":1024,"default_value":1024,"direction":"max","is_enabled":true},"tablet_extra":{"label":"Tablet Landscape","value":1200,"default_value":1200,"direction":"max","is_enabled":false},"laptop":{"label":"Laptop","value":1366,"default_value":1366,"direction":"max","is_enabled":false},"widescreen":{"label":"Widescreen","value":2400,"default_value":2400,"direction":"min","is_enabled":false}},"hasCustomBreakpoints":false},"version":"3.28.3","is_static":false,"experimentalFeatures":{"additional_custom_breakpoints":true,"e_local_google_fonts":true,"editor_v2":true,"home_screen":true},"urls":{"assets":"{{ asset('vendor/elementor/assets') }}/","ajaxurl":"{{ url('ajax') }}","uploadUrl":"{{ storage_asset('assets/images') }}"},"nonces":{"floatingButtonsClickTracking":"aece7cde8e"},"swiperClass":"swiper","settings":{"page":[],"editorPreferences":[]},"kit":{"active_breakpoints":["viewport_mobile","viewport_tablet"],"global_image_lightbox":"yes","lightbox_enable_counter":"yes","lightbox_enable_fullscreen":"yes","lightbox_enable_zoom":"yes","lightbox_enable_share":"yes","lightbox_title_src":"title","lightbox_description_src":"description"},"post":{"id":816,"title":"RAISE%20SMART","excerpt":"","featuredImage":false}};
//# sourceURL=elementor-frontend-js-before
</script>
<script src="{{ asset('vendor/elementor/assets/js/frontend.min.js') }}" id="elementor-frontend-js"></script>
<script src="{{ asset('vendor/elementskit-lite/widgets/init/assets/js/animate-circle.min.js') }}" id="animate-circle-js"></script>
<script id="elementskit-elementor-js-extra">
var ekit_config = {"ajaxurl":"{{ url('ajax') }}","nonce":"abd08ad8bc"};
//# sourceURL=elementskit-elementor-js-extra
</script>
<script src="{{ asset('vendor/elementskit-lite/widgets/init/assets/js/elementor.js') }}" id="elementskit-elementor-js"></script>
