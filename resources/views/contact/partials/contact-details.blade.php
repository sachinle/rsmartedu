<section class="elementor-section elementor-top-section elementor-element elementor-element-98dcd6a elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="98dcd6a" data-element_type="section">
						<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-d41de7b" data-id="d41de7b" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-c94ea6e elementor-widget elementor-widget-spacer" data-id="c94ea6e" data-element_type="widget" data-widget_type="spacer.default">
				<div class="elementor-widget-container">
							<div class="elementor-spacer">
			<div class="elementor-spacer-inner"></div>
		</div>
						</div>
				</div>
				<div class="elementor-element elementor-element-7814aff elementor-widget elementor-widget-ucaddon_gradient_text_effect" data-id="7814aff" data-element_type="widget" data-widget_type="ucaddon_gradient_text_effect.default">
				<div class="elementor-widget-container">
					
<!-- start Gradient Text Effect -->
<style>/* widget: Gradient Text Effect */

#uc_gradient_text_effect_elementor_7814aff .ue_gradient_text{
  color: #F76E1B;
}

@supports ((background-clip: text) or (-webkit-background-clip: text)) and ((text-fill-color: transparent) or (-webkit-text-fill-color: transparent)) {
  #uc_gradient_text_effect_elementor_7814aff .ue_gradient_text{
    background-image: linear-gradient(
      90deg,
      #F76E1B 0%,
      #AE00FF 100%
    );
    background-size: cover;
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    text-fill-color: transparent;
    display:inline-block;
    
  }
  #uc_gradient_text_effect_elementor_7814aff .ue_gradient_text::selection {
    -webkit-text-fill-color: #474747;
  }
}

</style>

<div id="uc_gradient_text_effect_elementor_7814aff" class="ue-text">
  <span class="ue_beginning_text"> </span> 
  <span class="ue_gradient_text"> Contact Us </span>
  <span class="ue_ending_text">  </span>
</div>
<!-- end Gradient Text Effect -->				</div>
				</div>
				<div class="elementor-element elementor-element-cc244a9 elementor-widget elementor-widget-text-editor" data-id="cc244a9" data-element_type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									We’re here to help! If you have any questions, suggestions, or need assistance, feel free to reach out to us.								</div>
				</div>
				<div class="elementor-element elementor-element-aa14227 elementor-position-left elementor-view-default elementor-mobile-position-top elementor-vertical-align-top elementor-widget elementor-widget-icon-box" data-id="aa14227" data-element_type="widget" data-widget_type="icon-box.default">
				<div class="elementor-widget-container">
							<div class="elementor-icon-box-wrapper">

						<div class="elementor-icon-box-icon">
				<span  class="elementor-icon">
				<i aria-hidden="true" class="icon icon-email1"></i>				</span>
			</div>
			
						<div class="elementor-icon-box-content">

									<h3 class="elementor-icon-box-title">
						<span  >
							Mail Id						</span>
					</h3>
				
									<p class="elementor-icon-box-description">
						admissions@rsmartedu.in					</p>
				
			</div>
			
		</div>
						</div>
				</div>
				<div class="elementor-element elementor-element-2eef2d0 elementor-position-left elementor-view-default elementor-mobile-position-top elementor-vertical-align-top elementor-widget elementor-widget-icon-box" data-id="2eef2d0" data-element_type="widget" data-widget_type="icon-box.default">
				<div class="elementor-widget-container">
							<div class="elementor-icon-box-wrapper">

						<div class="elementor-icon-box-icon">
				<span  class="elementor-icon">
				<i aria-hidden="true" class="icon icon-phone-call1"></i>				</span>
			</div>
			
						<div class="elementor-icon-box-content">

									<h3 class="elementor-icon-box-title">
						<span  >
							Phone No						</span>
					</h3>
				
									<p class="elementor-icon-box-description">
						+91 766 910 9660					</p>
				
			</div>
			
		</div>
						</div>
				</div>
				<div class="elementor-element elementor-element-2e097c4 elementor-position-left elementor-view-default elementor-mobile-position-top elementor-vertical-align-top elementor-widget elementor-widget-icon-box" data-id="2e097c4" data-element_type="widget" data-widget_type="icon-box.default">
				<div class="elementor-widget-container">
							<div class="elementor-icon-box-wrapper">

						<div class="elementor-icon-box-icon">
				<span  class="elementor-icon">
				<i aria-hidden="true" class="icon icon-map-marker1"></i>				</span>
			</div>
			
						<div class="elementor-icon-box-content">

									<h3 class="elementor-icon-box-title">
						<span  >
							Address						</span>
					</h3>
				
									<p class="elementor-icon-box-description">
						Rathinam IT & Technology Park,<br/>
Eachanari, Coimbatore - 021					</p>
				
			</div>
			
		</div>
						</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-f462d56" data-id="f462d56" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-a61b7b9 elementor-widget elementor-widget-shortcode" data-id="a61b7b9" data-element_type="widget" data-widget_type="shortcode.default">
				<div class="elementor-widget-container">
							<div class="elementor-shortcode"><div class="wpforms-container wpforms-container-full wpforms-render-modern" id="wpforms-4178"><form id="wpforms-form-4178" class="wpforms-validate wpforms-form" data-formid="4178" method="post" enctype="multipart/form-data" action="{{ route('contact.store') }}">
@csrf
@if (session('contact.status'))
<div class="rs-form-status" role="status">{{ session('contact.status') }}</div>
@endif
@if ($errors->any())
<div class="rs-form-status rs-form-status--error" role="alert">@foreach ($errors->all() as $error){{ $error }}<br>@endforeach</div>
@endif
<noscript class="wpforms-error-noscript">Please enable JavaScript in your browser to complete this form.</noscript><div class="wpforms-hidden" id="wpforms-error-noscript">Please enable JavaScript in your browser to complete this form.</div><div class="wpforms-field-container">		<div id="wpforms-4178-field_4-container"
			class="wpforms-field wpforms-field-text"
			data-field-type="text"
			data-field-id="4"
			>
			<label class="wpforms-field-label" for="wpforms-4178-field_4" >No Email Mobile</label>
			<input type="text" id="wpforms-4178-field_4" class="wpforms-field-medium" name="wpforms[fields][4]" >
		</div>
		<div id="wpforms-4178-field_1-container" class="wpforms-field wpforms-field-name" data-field-id="1"><fieldset><legend class="wpforms-field-label">Name <span class="wpforms-required-label" aria-hidden="true">*</span></legend><div class="wpforms-field-row wpforms-field-large"><div class="wpforms-field-row-block wpforms-first wpforms-one-half"><input type="text" id="wpforms-4178-field_1" class="wpforms-field-name-first wpforms-field-required" name="wpforms[fields][1][first]" value="{{ old('wpforms.fields.1.first') }}" aria-errormessage="wpforms-4178-field_1-error" required><label for="wpforms-4178-field_1" class="wpforms-field-sublabel after">First</label></div><div class="wpforms-field-row-block wpforms-one-half"><input type="text" id="wpforms-4178-field_1-last" class="wpforms-field-name-last wpforms-field-required" name="wpforms[fields][1][last]" value="{{ old('wpforms.fields.1.last') }}" aria-errormessage="wpforms-4178-field_1-last-error" required><label for="wpforms-4178-field_1-last" class="wpforms-field-sublabel after">Last</label></div></div></fieldset></div><div id="wpforms-4178-field_5-container" class="wpforms-field wpforms-field-number" data-field-id="5"><label class="wpforms-field-label" for="wpforms-4178-field_5">Mobile No <span class="wpforms-required-label" aria-hidden="true">*</span></label><input type="number" id="wpforms-4178-field_5" class="wpforms-field-large wpforms-field-required" name="wpforms[fields][5]" value="{{ old('wpforms.fields.5') }}" step="any" aria-errormessage="wpforms-4178-field_5-error" required></div><div id="wpforms-4178-field_2-container" class="wpforms-field wpforms-field-email" data-field-id="2"><label class="wpforms-field-label" for="wpforms-4178-field_2">Email <span class="wpforms-required-label" aria-hidden="true">*</span></label><input type="email" id="wpforms-4178-field_2" class="wpforms-field-large wpforms-field-required" name="wpforms[fields][2]" value="{{ old('wpforms.fields.2') }}" spellcheck="false" aria-errormessage="wpforms-4178-field_2-error" required></div><div id="wpforms-4178-field_3-container" class="wpforms-field wpforms-field-textarea" data-field-id="3"><label class="wpforms-field-label" for="wpforms-4178-field_3">Message</label><textarea id="wpforms-4178-field_3" class="wpforms-field-medium" name="wpforms[fields][3]" aria-errormessage="wpforms-4178-field_3-error" >{{ old('wpforms.fields.3') }}</textarea></div><script>
				( function() {
					const style = document.createElement( 'style' );
					style.appendChild( document.createTextNode( '#wpforms-4178-field_4-container { position: absolute !important; overflow: hidden !important; display: inline !important; height: 1px !important; width: 1px !important; z-index: -1000 !important; padding: 0 !important; } #wpforms-4178-field_4-container input { visibility: hidden; } #wpforms-conversational-form-page #wpforms-4178-field_4-container label { counter-increment: none; }' ) );
					document.head.appendChild( style );
					document.currentScript?.remove();
				} )();
			</script></div><!-- .wpforms-field-container --><div class="wpforms-submit-container" ><input type="hidden" name="wpforms[id]" value="4178"><input type="hidden" name="page_title" value="Contact Us"><input type="hidden" name="page_url" value="{{ route('contact') }}"><input type="hidden" name="url_referer" value=""><input type="hidden" name="page_id" value="4165"><input type="hidden" name="wpforms[post_id]" value="4165"><button type="submit" name="wpforms[submit]" id="wpforms-submit-4178" class="wpforms-submit" data-alt-text="Sending..." data-submit-text="Submit" aria-live="assertive" value="wpforms-submit">Submit</button><img decoding="async" src="{{ asset('vendor/wpforms/assets/images/submit-spin.svg') }}" class="wpforms-submit-spinner" style="display: none;" width="26" height="26" alt="Loading"></div></form></div>  <!-- .wpforms-container --></div>
						</div>
				</div>
					</div>
		</div>
					</div>
		</section>
