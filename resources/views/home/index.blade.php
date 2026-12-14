@extends('layouts.app')

@section('title', 'RAISE SMART')
@section('body-class', 'home wp-singular page-template-default page page-id-816 wp-theme-astra ast-desktop ast-page-builder-template ast-no-sidebar astra-4.9.0 ast-single-post ast-inherit-site-logo-transparent ast-theme-transparent-header ast-hfb-header elementor-default elementor-kit-7 elementor-page elementor-page-816')
@section('post-id', '816')

@push('styles')
    <link rel='stylesheet' id='eael-816-css' href='{{ asset('css/essential-addons/eael-816.css') }}' media='all' />
    <link rel='stylesheet' id='elementor-post-816-css' href='{{ asset('css/elementor/post-816.css') }}' media='all' />
@endpush

@section('content')
<div data-elementor-type="wp-page" data-elementor-id="816" class="elementor elementor-816">
    @include('home.partials.hero')
    @include('home.partials.highlights')
    @include('home.partials.programmes')
    @include('home.partials.placement-stats')
    @include('home.partials.experiential-learning')
    @include('home.partials.why-rsmart')
    @include('home.partials.testimonials')
    @include('home.partials.faq')
    @include('home.partials.recruiters')
    @include('home.partials.placement-posters')
    @include('home.partials.bottom-spacer')
</div>
@endsection

@push('scripts')
    <script type='text/javascript' id='unlimited-elements-scripts'>

    /* Flip Box Carousel scripts: */ 

    jQuery(document).ready(function(){
    function uc_carousel_flip_box_elementor_ab6fa60_start(){
			
		
      var objWidget = jQuery('#uc_carousel_flip_box_elementor_ab6fa60');
 
      /**
      * init flipbox
      */
      function initFlipbox(){        
        var objFlips = objWidget.find(".ue-flip-box"); 
    
        jQuery.each(objFlips,function(index, flip){      	
          	var objFlip = jQuery(flip);
      
            new UEFlipboxItem(objFlip);           
        });    
      }
  
      //carousel type owl
  	
        /**
        * init owl
        */
        function initCarousel(){      
              objWidget.owlCarousel({
                  loop: true,
                  rtl: false,
                  setActiveClassOnMobile:true,
                  changeItemOnClick:false,
                  center:true,                              
                  margin:20,                          
                  autoplay:true,
                  autoplayHoverPause:true,
                  paddingType: "none",                     
                  slideTransition: 'ease',
                  autoplayTimeout:5000,
                  smartSpeed: 1000,
                                dots: false,
              	                            
              	
                                             
                      nav: false,
              	
              	
                  responsiveClass: true,
                  mouseDrag:true,
                  touchDrag:true,
                  responsive: {
                          0 : {
                              items:1,

                          	        
                          },
                          768 : {
                              items:2,

                          	         
                          },
                          980 : {
                              items:3,

                                   
                          } 
                  }
                });

          			
    			objWidget.trigger("uc-object-ready");
    			jQuery(document).trigger("uc-remote-parent-init", [objWidget]);
			  
        }

        //init carousel
        initCarousel();

        //init events
        objWidget.on("uc_ajax_refreshed",function(){      
              objWidget.trigger('destroy.owl.carousel');      
              initCarousel();  
        });
   
        //end carousel type owl 
  
      //carousel type marquee
        //end carousel type marquee
  
      setTimeout(initFlipbox,500);
    	
    }if(jQuery("#uc_carousel_flip_box_elementor_ab6fa60").length) uc_carousel_flip_box_elementor_ab6fa60_start();
    	jQuery( document ).on( 'elementor/popup/show', (event, id, objPopup) => {
    	if(objPopup.$element.has(jQuery("#uc_carousel_flip_box_elementor_ab6fa60")).length) uc_carousel_flip_box_elementor_ab6fa60_start();});
    });

			

    /* Content Accordion scripts: */ 



    jQuery(document).ready(function(){
      function uc_content_accordion_elementor_2858fbe_start(){


        var objAccordion = jQuery("#uc_content_accordion_elementor_2858fbe");
        UCContentAccordion(objAccordion);

        var objRemoteOptions = {
          class_items:"uc_ac_box",
          class_active:"uc-item-active",
          selector_item_trigger:".uc_trigger"
        };

        						objAccordion.data("uc-remote-options", objRemoteOptions);
			
    			objAccordion.trigger("uc-object-ready");
    			jQuery(document).trigger("uc-remote-parent-init", [objAccordion]);
			  

      }setTimeout(function(){if(jQuery("#uc_content_accordion_elementor_2858fbe").length) uc_content_accordion_elementor_2858fbe_start(); else
          jQuery( document ).on( 'elementor/popup/show', () => { if(jQuery("#uc_content_accordion_elementor_2858fbe").length) uc_content_accordion_elementor_2858fbe_start();});},100); 
    });

    /* Logo Marquee scripts: */ 

    jQuery(document).ready(function() {
  
      var objWrapper = jQuery('#uc_logo_marquee_elementor_9e17757');
      var objMarquee = objWrapper.find('.uc_marquee');
  
      UCMarquee(objMarquee);
  
      objWrapper.on("uc_ajax_refreshed",function(){
         	UCMarquee(objMarquee);     
       });

    });

    /* Logo Marquee scripts: */ 

    jQuery(document).ready(function() {
  
      var objWrapper = jQuery('#uc_logo_marquee_elementor_b110131');
      var objMarquee = objWrapper.find('.uc_marquee');
  
      UCMarquee(objMarquee);
  
      objWrapper.on("uc_ajax_refreshed",function(){
         	UCMarquee(objMarquee);     
       });

    });

    /* Logo Marquee scripts: */ 

    jQuery(document).ready(function() {
  
      var objWrapper = jQuery('#uc_logo_marquee_elementor_c76e19e');
      var objMarquee = objWrapper.find('.uc_marquee');
  
      UCMarquee(objMarquee);
  
      objWrapper.on("uc_ajax_refreshed",function(){
         	UCMarquee(objMarquee);     
       });

    });

    /* Logo Marquee scripts: */ 

    jQuery(document).ready(function() {
  
      var objWrapper = jQuery('#uc_logo_marquee_elementor_62e2382');
      var objMarquee = objWrapper.find('.uc_marquee');
  
      UCMarquee(objMarquee);
  
      objWrapper.on("uc_ajax_refreshed",function(){
         	UCMarquee(objMarquee);     
       });

    });

    /* Card Carousel scripts: */ 

    jQuery(document).ready(function(){	
      function uc_card_carousel_elementor_1402641_start(){
      
        var objCarousel = jQuery('#uc_card_carousel_elementor_1402641');
        
        function initCarousel(){
      
          
          objCarousel.owlCarousel({
                    loop: true,
                    rtl:false,
                    autoplay:true,
                    paddingType: "none",    
                    autoplayHoverPause:true,
                    navText : ["<i class='fas fa-chevron-left'></i>","<i class='fas fa-chevron-right'></i>"],
                    nav: false,
                    rewindNav : false,
                    center:false,
                    mouseDrag:false,
                    touchDrag:false,                    
                    setActiveClassOnMobile:true,
                    changeItemOnClick:false,
                    autoplayTimeout:3000,
                    smartSpeed: 1000,  
                    dots:true,
                    shuffle:false,
                    scrollToHead:false,
                    scrollToHeadOffset: 0,
                    autoWidth: false,
                    mousewheelControl: false,
                
                  
                  
                	
  
                  
                   
  
                  
                  
                	  
  
                	               
                              
                    responsive: {
  
                           0 : {
                                items:1,
                                slideBy: 1,
                                scrollToHeadForceOnMobile: false,        
                                margin:20,
                                                                dotsEach: 1,
                            	
  
                            	        
                            },
                            768 : {
                                items:2,
                                slideBy: 1,
                                margin:20,
                                                                dotsEach: 1,
                            	
  
                            	        
                            },
                            980 : {
                                items:3,
                                slideBy: 1,
                                margin:30,
                             
                                    dotsEach: 1,
                            	
  
                            	        
                            }  
                    }
          });
    
        }
    
        initCarousel();
    
        objCarousel.on("uc_ajax_refreshed",function(){      
             objCarousel.trigger('destroy.owl.carousel');      
              initCarousel();      
        });  
    
    			
    			objCarousel.trigger("uc-object-ready");
    			jQuery(document).trigger("uc-remote-parent-init", [objCarousel]);
			  
    
    }if(jQuery("#uc_card_carousel_elementor_1402641").length) uc_card_carousel_elementor_1402641_start();
      jQuery( document ).on( 'elementor/popup/show', (event, id, objPopup) => { 
      if(objPopup.$element.has(jQuery("#uc_card_carousel_elementor_1402641")).length) uc_card_carousel_elementor_1402641_start();});	
    });
    </script>
    <script src="{{ asset('js/essential-addons/eael-816.js') }}" id="eael-816-js"></script>
@endpush
