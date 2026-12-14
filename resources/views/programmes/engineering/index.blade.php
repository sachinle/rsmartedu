@extends('layouts.app')

@section('title', 'RSmart Intellect Engineering – RAISE SMART')
@section('body-class', 'wp-singular page-template-default page page-id-1652 wp-theme-astra ast-desktop ast-page-builder-template ast-no-sidebar astra-4.9.0 ast-single-post ast-inherit-site-logo-transparent ast-theme-transparent-header ast-hfb-header elementor-default elementor-kit-7 elementor-page elementor-page-1652')
@section('post-id', '1652')

@push('styles')
    <link rel='stylesheet' id='rs-programme-css' href='{{ versioned_asset('css/programmes/programme.css') }}' media='all' />
    <link rel='stylesheet' id='eael-1652-css' href='{{ asset('css/essential-addons/eael-1652.css') }}' media='all' />
    <link rel='stylesheet' id='widget-video-css' href='{{ asset('vendor/elementor/assets/css/widget-video.min.css') }}' media='all' />
    <link rel='stylesheet' id='mediaelement-css' href='{{ asset('vendor/mediaelement/mediaelementplayer-legacy.min.css') }}' media='all' />
    <link rel='stylesheet' id='wp-mediaelement-css' href='{{ asset('vendor/mediaelement/wp-mediaelement.min.css') }}' media='all' />
@endpush

@section('content')
<div data-elementor-type="wp-page" data-elementor-id="1652" class="elementor elementor-1652">
    @include('programmes.engineering.partials.hero')
    @include('programmes.engineering.partials.specializations')
    @include('programmes.engineering.partials.programme-overview')
    @include('programmes.engineering.partials.learning-beyond-classroom')
    @include('programmes.engineering.partials.instagram-feed')
    @include('programmes.engineering.partials.admissions-open')
    @include('programmes.engineering.partials.faq')
    @include('programmes.engineering.partials.skills')
</div>
@endsection

@push('scripts')
    <script type='text/javascript' id='unlimited-elements-scripts'>

    /* Step Process scripts: */ 

    jQuery(document).ready(function () {
  
        var objBullets = jQuery('#uc_step_process_elementor_7f209f4');
    	if(objBullets.hasClass("uc-remote-parent") == false)
          	return(false);
    
    	var objRemoteOptions = {
        	class_items:"ue-step-item",
        	class_active:"uc-item-active",
        	selector_item_trigger:null,
          	add_set_active_code:true
        };
    
      							objBullets.data("uc-remote-options", objRemoteOptions);
			
    			objBullets.trigger("uc-object-ready");
    			jQuery(document).trigger("uc-remote-parent-init", [objBullets]);
			
  
    });

    /* Unlimited Timeline scripts: */ 



    jQuery(document).ready(function(){
    function uc_unlimited_timeline_elementor_25187c9_start(){
			
    
      	var objWraper = jQuery('#uc_unlimited_timeline_elementor_25187c9');
      	var objItems = objWraper.find(".ue_timeline_item");
      	var itemActiveClass = "ue-active-item";
      	var confirmedActiveItemsNum = 0;
    	var activeClass = "uc-active";
  
        function animateLine(items){

          const halfHeight = window.innerHeight / 2;

          items.forEach( (item, index) => {
        
            const iconBCR = item.querySelector('.ue_timeline_item_icon_holder').getBoundingClientRect();
            const line = item.querySelector('.ue_timeline_item_icon_line_mask');
            const lineHeight = line.parentElement.clientHeight;
            const lineTop = line.getBoundingClientRect().top;
            const lineBottom = line.getBoundingClientRect().bottom;
            const lineOffset = item.querySelector('.ue_timeline_item_icon_line_offset_mask')
            const lineOffsetTop = lineOffset.getBoundingClientRect().top;
            const lineOffsetBottom = lineOffset.getBoundingClientRect().bottom;
            const lineOffsetHeight = lineOffset.parentElement.clientHeight;
            const floatingIcon = item.querySelector('.ue_timeline_item_line_floating_icon');
            const floatingIconOffset = item.querySelector('.ue_timeline_item_line_floating_icon-offset');
        

            var activeItems;
            var activeItemsNum;
        
            if (iconBCR.top <= halfHeight) { 
              item.classList.add('uc-active'); 
              activeItems = document.querySelectorAll('#uc_unlimited_timeline_elementor_25187c9 .uc-active');
              activeItemsNum = activeItems.length;
            }

            if ( lineOffsetTop >= halfHeight) {
              lineOffset.style.height = '0%';
               floatingIcon.style.opacity = ""
               floatingIconOffset.style.opacity = ""   
               floatingIcon.style.display = "none"
              floatingIconOffset.style.display = "none"
           
            } else if ( lineOffsetBottom <= halfHeight ) {
              lineOffset.style.height = '100%';
              floatingIcon.style.display = "none"
              floatingIconOffset.style.display = "none"
            }

            if ( iconBCR.top >= halfHeight ) { 
              item.classList.remove('uc-active');
              activeItems = document.querySelectorAll('#uc_unlimited_timeline_elementor_25187c9 .uc-active');
              activeItemsNum = activeItems.length;
            }

            if ( lineTop >= halfHeight) {
              line.style.height = '0%';
               floatingIcon.style.opacity = 0
               floatingIconOffset.style.opacity = 0  
               floatingIcon.style.display = "none"
              floatingIconOffset.style.display = "none"
            } else if ( lineBottom <= halfHeight ) {
              line.style.height = '100%';
              floatingIcon.style.opacity = 0
              floatingIconOffset.style.opacity = 0
              floatingIcon.style.display = "none"
              floatingIconOffset.style.display = "none"
            }

            if ( ( lineOffsetTop  <= halfHeight) && ( lineOffsetTop + lineHeight >= halfHeight ) ) {
              const scrolledAmount = halfHeight - lineOffsetTop;
              const normalizedScrolledAmount = ( scrolledAmount / lineOffsetHeight ) * 100;
              lineOffset.style.height = `${normalizedScrolledAmount}%`;
              //floatingIcon.style.opacity = 0
              floatingIconOffset.style.opacity = ""
              floatingIcon.style.display = ""
              floatingIconOffset.style.display = ""
            }

            if ( ( lineTop  <= halfHeight) && ( lineTop + lineHeight >= halfHeight ) ) {
              const scrolledAmount = halfHeight - lineTop;
              const normalizedScrolledAmount = ( scrolledAmount / lineHeight ) * 100;
              line.style.height = `${normalizedScrolledAmount}%`;
              floatingIcon.style.opacity = ""
              floatingIconOffset.style.opacity = ""
              floatingIcon.style.display = "none"
              floatingIconOffset.style.display = "none"
            }
         
            var activeItems = document.querySelectorAll('#uc_unlimited_timeline_elementor_25187c9 .uc-active');
            var activeItemsNum = activeItems.length;
        
            if(activeItemsNum > confirmedActiveItemsNum){        	
              confirmedActiveItemsNum++;  
          
              objItems.removeClass(itemActiveClass);
              objItems.eq(confirmedActiveItemsNum - 1).addClass(itemActiveClass);
              floatingIconOffset.style.opacity = 0
           	  floatingIcon.style.display = ""
              floatingIconOffset.style.display = ""
          
              //if(index < objItems.length-2)
              floatingIcon.style.transition = "none"
              floatingIconOffset.style.transition = "none"
            }
        
            if(activeItemsNum < confirmedActiveItemsNum){       
          
              activeItems = document.querySelectorAll('#uc_unlimited_timeline_elementor_25187c9 .uc-active');
              activeItemsNum = activeItems.length;
          
              confirmedActiveItemsNum--;
          
              objItems.removeClass(itemActiveClass);
              objItems.eq(confirmedActiveItemsNum - 1).addClass(itemActiveClass);
        
            }
        
          });
      
        }
  
      	function initTimeline(){
      
          objItems = objWraper.find(".ue_timeline_item");
          confirmedActiveItemsNum = 0;
          var items = document.querySelectorAll('.ue_timeline_item_icon');
      
          animateLine(items);
      
        }

        initTimeline();

        document.addEventListener('scroll', initTimeline);
        window.addEventListener('resize', initTimeline); 
      	objWraper.on('uc_ajax_refreshed', initTimeline);
  
        var objRemoteOptions = {
          class_items:"ue_timeline_item",
          class_active:"ue-active-item",
          selector_item_trigger:null,
    	  add_set_active_code:false,
        }; 	

        						objWraper.data("uc-remote-options", objRemoteOptions);
			
    			objWraper.trigger("uc-object-ready");
    			jQuery(document).trigger("uc-remote-parent-init", [objWraper]);
			    
    	
    }if(jQuery("#uc_unlimited_timeline_elementor_25187c9").length) uc_unlimited_timeline_elementor_25187c9_start();
    	jQuery( document ).on( 'elementor/popup/show', (event, id, objPopup) => {
    	if(objPopup.$element.has(jQuery("#uc_unlimited_timeline_elementor_25187c9")).length) uc_unlimited_timeline_elementor_25187c9_start();});
    });

			
    </script>
    <script id="eael-1652-js" src="{{ asset('js/essential-addons/eael-1652.js') }}"></script>
    <script id="mediaelement-core-js-before">
    var mejsL10n = {"language":"en","strings":{"mejs.download-file":"Download File","mejs.install-flash":"You are using a browser that does not have Flash player enabled or installed. Please turn on your Flash player plugin or download the latest version from https://get.adobe.com/flashplayer/","mejs.fullscreen":"Fullscreen","mejs.play":"Play","mejs.pause":"Pause","mejs.time-slider":"Time Slider","mejs.time-help-text":"Use Left/Right Arrow keys to advance one second, Up/Down arrows to advance ten seconds.","mejs.live-broadcast":"Live Broadcast","mejs.volume-help-text":"Use Up/Down Arrow keys to increase or decrease volume.","mejs.unmute":"Unmute","mejs.mute":"Mute","mejs.volume-slider":"Volume Slider","mejs.video-player":"Video Player","mejs.audio-player":"Audio Player","mejs.captions-subtitles":"Captions/Subtitles","mejs.captions-chapters":"Chapters","mejs.none":"None","mejs.afrikaans":"Afrikaans","mejs.albanian":"Albanian","mejs.arabic":"Arabic","mejs.belarusian":"Belarusian","mejs.bulgarian":"Bulgarian","mejs.catalan":"Catalan","mejs.chinese":"Chinese","mejs.chinese-simplified":"Chinese (Simplified)","mejs.chinese-traditional":"Chinese (Traditional)","mejs.croatian":"Croatian","mejs.czech":"Czech","mejs.danish":"Danish","mejs.dutch":"Dutch","mejs.english":"English","mejs.estonian":"Estonian","mejs.filipino":"Filipino","mejs.finnish":"Finnish","mejs.french":"French","mejs.galician":"Galician","mejs.german":"German","mejs.greek":"Greek","mejs.haitian-creole":"Haitian Creole","mejs.hebrew":"Hebrew","mejs.hindi":"Hindi","mejs.hungarian":"Hungarian","mejs.icelandic":"Icelandic","mejs.indonesian":"Indonesian","mejs.irish":"Irish","mejs.italian":"Italian","mejs.japanese":"Japanese","mejs.korean":"Korean","mejs.latvian":"Latvian","mejs.lithuanian":"Lithuanian","mejs.macedonian":"Macedonian","mejs.malay":"Malay","mejs.maltese":"Maltese","mejs.norwegian":"Norwegian","mejs.persian":"Persian","mejs.polish":"Polish","mejs.portuguese":"Portuguese","mejs.romanian":"Romanian","mejs.russian":"Russian","mejs.serbian":"Serbian","mejs.slovak":"Slovak","mejs.slovenian":"Slovenian","mejs.spanish":"Spanish","mejs.swahili":"Swahili","mejs.swedish":"Swedish","mejs.tagalog":"Tagalog","mejs.thai":"Thai","mejs.turkish":"Turkish","mejs.ukrainian":"Ukrainian","mejs.vietnamese":"Vietnamese","mejs.welsh":"Welsh","mejs.yiddish":"Yiddish"}};
    //# sourceURL=mediaelement-core-js-before
    </script>
    <script id="mediaelement-core-js" src="{{ asset('vendor/mediaelement/mediaelement-and-player.min.js') }}"></script>
    <script id="mediaelement-migrate-js" src="{{ asset('vendor/mediaelement/mediaelement-migrate.min.js') }}"></script>
    <script id="mediaelement-js-extra">
    var _wpmejsSettings = {"pluginPath":"{{ asset('vendor/mediaelement') }}/","classPrefix":"mejs-","stretching":"responsive","audioShortcodeLibrary":"mediaelement","videoShortcodeLibrary":"mediaelement"};
    //# sourceURL=mediaelement-js-extra
    </script>
    <script id="wp-mediaelement-js" src="{{ asset('vendor/mediaelement/wp-mediaelement.min.js') }}"></script>
@endpush
