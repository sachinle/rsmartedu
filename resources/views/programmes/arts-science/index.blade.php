@extends('layouts.app')

@section('title', 'RSmart Intellect Arts & Science – RAISE SMART')
@section('body-class', 'wp-singular page-template-default page page-id-1217 wp-theme-astra ast-desktop ast-page-builder-template ast-no-sidebar astra-4.9.0 ast-single-post ast-inherit-site-logo-transparent ast-theme-transparent-header ast-hfb-header elementor-default elementor-kit-7 elementor-page elementor-page-1217')
@section('post-id', '1217')

@push('styles')
    <link rel='stylesheet' id='rs-programme-css' href='{{ versioned_asset('css/programmes/programme.css') }}' media='all' />
    <link rel='stylesheet' id='eael-1217-css' href='{{ asset('css/essential-addons/eael-1217.css') }}' media='all' />
    <link rel='stylesheet' id='widget-video-css' href='{{ asset('vendor/elementor/assets/css/widget-video.min.css') }}' media='all' />
@endpush

@section('content')
<div data-elementor-type="wp-page" data-elementor-id="1217" class="elementor elementor-1217">
    @include('programmes.arts-science.partials.hero')
    @include('programmes.arts-science.partials.gallery')
    @include('programmes.arts-science.partials.programme-overview')
    @include('programmes.arts-science.partials.programme-journey')
    @include('programmes.arts-science.partials.learning-beyond-classroom')
    @include('programmes.arts-science.partials.specializations')
    @include('programmes.arts-science.partials.instagram-feed')
</div>
@endsection

@push('scripts')
    <script type='text/javascript' id='unlimited-elements-scripts'>

    /* Justified Image Carousel scripts: */ 

    jQuery(document).ready(function(){	

      function uc_justified_image_carousel_elementor_a74f552_start(){

        var objCarousel = jQuery('#uc_justified_image_carousel_elementor_a74f552');
        var objClonedItems;
        var g_useFancybox = objCarousel.data("lightbox");
    
        function getUnits(string){
          var units;
      
          if(string.indexOf("px") != -1)
            units = "px";
            
          if(string.indexOf("vh") != -1)
            units = "vh";
      
          if(string.indexOf("rem") != -1)
            units = "rem";
    
          return(units);
        }

        function setImageSize(objImgHeight, sizeRatio, objImg, objItem){

          //check if constant width on mobile is on
          var	dataConstantWidth = objCarousel.data('constant-width');

          if(dataConstantWidth == true && window.matchMedia("(max-width: 767px)").matches == true)
          return(false);
      
          var units = getUnits('300px');

          if(window.matchMedia("(max-width: 1024px)").matches == true){
          	objImgHeight = parseInt('');
            units = getUnits('');
          }      

          if(window.matchMedia("(max-width: 767px)").matches == true){
          	objImgHeight = parseInt(''); 
            units = getUnits('');
          }

          var objImgWidth = (sizeRatio * objImgHeight).toFixed(2);

          objImg.attr('data-width', objImgWidth);

          objImg.css({'width': '100%', 'height': 'auto'});

          objItem.css({'width': objImgWidth + units});

        }

        function initCarousel(){

          //cloned items fancybox fix
          var objItems = objCarousel.find('.ue-item');      
          var itemsNum = objItems.length;

          //set data index for each origin item
          for(let i=0; i<itemsNum; i++){

            var objItem = objItems.eq(i);
        
                
            objItem.attr('data-fancy-index', i);        
          }

          var imgItem = objCarousel.find('img');

          imgItem.each(function(){

            var objImg = jQuery(this);
            var objItem = objImg.parents('.item');

            var objImgDefaultWidth = parseInt(objImg.attr('width'));
            var objImgDefaultHeight = parseInt(objImg.attr('height'));

            if(!objImgDefaultWidth){
                objImg.css({'width': 'auto'});
                return(true);
            }

            var sizeRatio = objImgDefaultWidth / objImgDefaultHeight;

            var objImgHeight = parseInt('300px');

            //set image size
            jQuery(window).on('resize', function(){          
               setImageSize(objImgHeight, sizeRatio, objImg, objItem)        
            });

            setImageSize(objImgHeight, sizeRatio, objImg, objItem)

          });


          objCarousel.owlCarousel({
              margin:10,
              loop:true,
              navText: ["<i class='icon icon-left-arrows'></i>","<i class='icon icon-right-arrow1'></i>"],
              nav: true,
              rtl: false,
              navigation:true,
              autoWidth:true,
              center:false,
              autoplay:true,
              autoplayTimeout:3000,
    		  autoplayHoverPause:false,
              smartSpeed: 1000,     
              slideTransition: "ease",                    
              responsive: {
                0 : {
                                               
                },
                767 : {
                    items:4       
                }
              }     
          });

          //wait while carousel init
          setTimeout(function(){

            var g_useFancybox = objCarousel.data("lightbox");

            if(g_useFancybox == false)
            return(false);

            //init fancybox only on non cloned items
            var fancyLink = objCarousel.find(".owl-item:not(.cloned) .ue-link");

            fancyLink.attr("data-fancybox", "gallery")

            fancyLink.fancybox({
                loop: true,
                arrows : true,
                backfocus: false,
                btnTpl: {
                  arrowLeft: `<button data-fancybox-prev class="fancybox-button fancybox-button--arrow_left" title="prev">` +
                  `<div><i class='fas fa-arrow-left'></i></div>` +
                  `</button>`,
                  arrowRight: `<button data-fancybox-next class="fancybox-button fancybox-button--arrow_right" title="next">` +
                  `<div><i class='fas fa-arrow-right'></i></div>` +
                  `</button>`,
                },
                        });
        
            //for cloned items find origin items and trigger it
            objClonedItems = objCarousel.find(".owl-item.cloned");

            objClonedItems.on('click', function() {

              var objClonedItem = jQuery(this);
              var objClonedItemChild = objClonedItem.find('.ue-item');
              var clickedDataFancyIndex = objClonedItemChild.data('fancy-index');
              var objOriginItem = objCarousel.find('.owl-item:not(.cloned) [data-fancy-index='+clickedDataFancyIndex+'] .ue-link');
              var objOriginOwlItem = objOriginItem.parent('.owl-item');

              objOriginItem.trigger('click');

              //do nothing with clicked cloned item https://obu.edu/_resources/ldp/galleries/fancybox/
              return(false);

            });

          },400);

          /*
          * use only elementors lightbox
          */
          function openElementorLightboxOnly() {

              var dataUseElementorLightbox = objCarousel.data("use-elementor-lightbox");

              if (dataUseElementorLightbox == false)
              return(true);

              if(g_useFancybox == false)
              return(true);

              setTimeout(function () {

                  var objElementorLightBox = jQuery(".elementor-lightbox");

                  if (!objElementorLightBox.length)
                  return(true);

                  var objFancybox = jQuery(".fancybox-container");

                  if (!objFancybox.length)
                  return(true);

                  objFancybox.remove();

                  //remove fancy classes from body
                  jQuery("body").removeClass("fancybox-active compensate-for-scrollbar");

              }, 10);
          }

          var objLightbox = objCarousel.find(".ue-link");

          objLightbox.on("click", openElementorLightboxOnly);


        }  

        initCarousel();

    			
    			objCarousel.trigger("uc-object-ready");
    			jQuery(document).trigger("uc-remote-parent-init", [objCarousel]);
			  

        objCarousel.on("uc_ajax_refreshed",function(){      
              objCarousel.trigger('destroy.owl.carousel');      
              initCarousel();      
        });


      }if(jQuery("#uc_justified_image_carousel_elementor_a74f552").length) uc_justified_image_carousel_elementor_a74f552_start(); else
          jQuery( document ).on( 'elementor/popup/show', () => { if(jQuery("#uc_justified_image_carousel_elementor_a74f552").length) uc_justified_image_carousel_elementor_a74f552_start();});
                                                                                    
    });

    /* Step Process scripts: */ 

    jQuery(document).ready(function () {
  
        var objBullets = jQuery('#uc_step_process_elementor_960b7e7');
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

    /* Instagram Metro Grid scripts: */ 

    jQuery(document).ready(function(){
    function uc_blox_instagram_widget_elementor_10cf897_start(){
					
      	
      var objWidget = jQuery('#uc_blox_instagram_widget_elementor_10cf897');    
  
      /**
      * set fancy box
      */
      function setFancybox(){
        var linkType = 'regular';
    
        if(linkType == "regular")
          return(false);
    
      	var objFancyLinks = objWidget.find(".ue-grid-item-link");
    
        if(!objFancyLinks || objFancyLinks.length == 0)
          return(false);
    
        objFancyLinks.each(function(){
          var objLink = jQuery(this);
      
          objLink.attr("data-fancybox", "unlimited");      
        });  
    
        objFancyLinks.fancybox({
            loop: true,
            arrows : true,
        });
      } 

      //init lightbox
      setFancybox();
    	
    }if(jQuery("#uc_blox_instagram_widget_elementor_10cf897").length) uc_blox_instagram_widget_elementor_10cf897_start();
    	jQuery( document ).on( 'elementor/popup/show', (event, id, objPopup) => {
    	if(objPopup.$element.has(jQuery("#uc_blox_instagram_widget_elementor_10cf897")).length) uc_blox_instagram_widget_elementor_10cf897_start();});
    });

			
    </script>
    <script src="{{ asset('js/essential-addons/eael-1217.js') }}" id="eael-1217-js"></script>
    <script src="{{ asset('vendor/unlimited-elements/assets_libraries/fancybox3/jquery.fancybox.min.js') }}" id="fancybox-js"></script>
    <style>
      #dropdownLinks {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
        background: #f9f9f9; /* Added for visibility */
      }

      #dropdownLinks.show {
        max-height: 500px; /* Increased to fit content */
        overflow-y: auto;
      }

      button.transparent-btn {
        background: transparent;
        border: 1px solid #ccc; /* Border helps user see the button */
        cursor: pointer;
        font-size: 16px;
        padding: 5px 10px;
      }
    </style>
    <script>
      function toggleDropdown() {
        const dropdown = document.getElementById('dropdownLinks');
        if (dropdown.classList.contains('show')) {
          dropdown.classList.remove('show');
        } else {
          dropdown.classList.add('show');
        }
      }
    </script>
@endpush
