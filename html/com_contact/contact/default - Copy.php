<?php defined('_JEXEC') or die; ?>

<main class="inner__main scrollify contact-page" id="" role="main">
  <section class="scrollify__section contact-section">
  	<div class="row px-5 pt-5 pb-0">
  		<div class="col-12 col-md-5 col-lg-6 col-xl-6 d-flex flex-column justify-content-between">
  			<h1 class="web-app__title contact-title p-0 m-0">tell us what you have in mind</h1>
  			<div class="contact-img text-center" >
  				<img src="<?php echo JURI::base(); ?>templates/r9/images/contact.png" alt="Contact Road9 Media" />
  			</div>
  		</div>
  		<div class="col-12 col-md-7 col-lg-6 col-xl-6 pb-5">
			<div class="brochure brochure__bg--orange shadow__md--left-bottom" data-paroller-factor="0.1" data-paroller-factor-md="0.05" data-paroller-factor-sm="0.000003" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
				<div class="brochure__content">
				  	
					<div id='crmWebToEntityForm' class='zcwf_lblLeft crmWebToEntityForm'>
	<meta name='viewport' content='width=device-width, initial-scale=1.0'>
	<META HTTP-EQUIV='content-type' CONTENT='text/html;charset=UTF-8'>

	<form id='webform7005739000000690772' action='https://crm.zoho.com/crm/WebToLeadForm' name=WebToLeads7005739000000690772 method='POST' onSubmit='javascript:document.charset="UTF-8"; return checkMandatory7005739000000690772()' accept-charset='UTF-8'>

		<input type='text' style='display:none;' name='xnQsjsdp' value='e6919ea6fb32e2b5cc960451eead631904bf428bbc1ef94bb64aa855f5e50433'></input>
		<input type='hidden' name='zc_gad' id='zc_gad' value=''></input>
		<input type='text' style='display:none;' name='xmIwtLD' value='3357548aadc4185b10637aec813dd9249976e3a6bb0623ec2e723b495252f7955ec6219e3d9744b4a811a1bf6e3a42ea'></input>
		<input type='text' style='display:none;' name='actionType' value='TGVhZHM='></input>
		<input type='text' style='display:none;' name='returnURL' value='https&#x3a;&#x2f;&#x2f;road9media.com&#x2f;thank-you-request-submitted'></input>

		<!-- Do not remove this code. -->
		<input type='text' style='display:none;' id='ldeskuid' name='ldeskuid'></input>
		<input type='text' style='display:none;' id='LDTuvid' name='LDTuvid'></input>
		<!-- Do not remove this code. -->

		<div class='zcwf_col_fld control-group'>
			<input type='text' id='Last_Name' aria-required='true' aria-label='Last Name' name='Last Name' aria-valuemax='80' maxlength='80' placeholder='Full Name'></input>
		</div>

		<div class='zcwf_col_fld control-group'>
			<input type='text' id='Company' aria-required='false' aria-label='Company' name='Company' aria-valuemax='200' maxlength='200' placeholder='Company'></input>
		</div>

		<div class='zcwf_col_fld control-group'>
			<input type='text' id='Phone' aria-required='true' aria-label='Phone' name='Phone' aria-valuemax='30' maxlength='30' placeholder='Phone'></input>
		</div>

		<div class='zcwf_col_fld control-group'>
			<input type='text' ftype='email' autocomplete='false' id='Email' aria-required='true' aria-label='Email' name='Email' aria-valuemax='100' crmlabel='' maxlength='100' placeholder='Email'></input>
		</div>

		<div class='zcwf_col_fld control-group jform_contact_message form-group'>
			<textarea aria-multiline='true' id='LEADCF4' aria-required='false' aria-label='LEADCF4' name='LEADCF4' placeholder='inquiry' rows="7"></textarea>
		</div>

		<input type='text' type='hidden' style='display: none;' name='aG9uZXlwb3Q' value='' />

		<div class='zcwf_col_fld'>
			<button type='submit' id='formsubmit' role='button' class='formsubmit zcwf_button contact_btn px-3 mt-2 mb-3' value='Submit' aria-label='Submit' title='Submit'>
				<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 211.471 60.314">
				    <g transform="translate(0.5 0.5)">
				        <text class="contact-link-1" transform="translate(102.963 34)">
				            <tspan style="font-size: .9rem;">SEND</tspan>
				        </text>
				        <path class="contact-link-2" d="M-135.5,8.339V51.976c4.758,0,8.615,3.51,8.615,7.839h193.1c0-4.329,3.857-7.839,8.615-7.839.049,0,.1.006.145.007V8.333c-.049,0-.1.007-.145.007-4.758,0-8.615-3.51-8.615-7.839h-193.1C-126.885,4.829-130.742,8.339-135.5,8.339Z" transform="translate(135.5 -0.501)"></path>
				        <path class="contact-link-3" d="M-139.5,9.644V45.409c4.336,0,7.851,3.2,7.851,7.144H52.315c0-3.945,3.515-5.144,7.851-5.144.045,0,.087.005.132.006V9.638c-.045,0-.087.006-.132.006-4.336,0-7.851-3.2-7.851-7.144H-131.649C-131.649,6.445-135.164,9.644-139.5,9.644Z" transform="translate(144.837 2.13)"></path>
				    </g>
				</svg>
			</button>
		</div>

		<script>
			function validateEmail7005739000000690772(){
				var form = document.forms[ 'WebToLeads7005739000000690772' ];
				var emailFld = form.querySelectorAll('[ftype=email]');
				var i;
				for( i = 0; i < emailFld.length; i++ ){
					var emailVal = emailFld[ i ].value;
					if((emailVal.replace( /^\s+|\s+$/g,'' )).length != 0 ){
						var atpos = emailVal.indexOf('@');
						var dotpos = emailVal.lastIndexOf('.');
						if( atpos < 1 || dotpos < atpos + 2 || dotpos + 2 >= emailVal.length ){
							alert('Please enter a valid email address. ');
							emailFld[ i ].focus();
							return false;
						}
					}
				}
				return true;
			}
			function checkMandatory7005739000000690772(){
				var mndFileds = new Array('Last Name', 'Email', 'Phone');
				var fldLangVal = new Array('Full\x20Name', 'Email', 'Phone');
				for( i = 0; i < mndFileds.length; i++ ){
					var fieldObj = document.forms[ 'WebToLeads7005739000000690772' ][ mndFileds[ i ]];
					if( fieldObj ){
						if(((fieldObj.value ).replace( /^\s+|\s+$/g,'' )).length == 0 ){
							if( fieldObj.type == 'file' ){
								alert('Please select a file to upload.');
								fieldObj.focus();
								return false;
							}
							alert(fldLangVal[ i ] + ' cannot be empty.');
							fieldObj.focus();
							return false;
						}
						else if( fieldObj.nodeName == 'SELECT' ){
							if( fieldObj.options[fieldObj.selectedIndex].value == '-None-' ){
								alert(fldLangVal[ i ] + ' cannot be none.');
								fieldObj.focus();
								return false;
							}
						}
						else if( fieldObj.type == 'checkbox' ){
							if( fieldObj.checked == false ){
								alert('Please accept  ' + fldLangVal[ i ]);
								fieldObj.focus();
								return false;
							}
						}
						try{
							if( fieldObj.name == 'Last Name' ){
								name = fieldObj.value;
							}
						}
						catch(e){}
					}
				}
				trackVisitor7005739000000690772();
				if( !validateEmail7005739000000690772()){
					return false;
				}
				var urlparams = new URLSearchParams(window.location.search);
				if( urlparams.has( 'service' ) && ( urlparams.get( 'service' ) === 'smarturl' )){
					var webform = document.getElementById('webform7005739000000690772');
					var service = urlparams.get('service');
					var smarturlfield = document.createElement('input');
					smarturlfield.setAttribute('type', 'hidden');
					smarturlfield.setAttribute('value', service);
					smarturlfield.setAttribute('name', 'service');
					webform.appendChild(smarturlfield);
				}
				document.querySelector('.crmWebToEntityForm .formsubmit').setAttribute('disabled', true);
			}
			function tooltipShow7005739000000690772(el){
				var tooltip = el.nextElementSibling;
				var tooltipDisplay = tooltip.style.display;
				if( tooltipDisplay == 'none' ){
					var allTooltip = document.getElementsByClassName('zcwf_tooltip_over');
					for( i = 0; i < allTooltip.length; i++ ){
						allTooltip[ i ].style.display = 'none';
					}
					tooltip.style.display = 'block';
				}
				else{
					tooltip.style.display = 'none';
				}
			}
		</script>

		<script type='text/javascript' id='VisitorTracking'>
			var $zoho = $zoho || {};
			$zoho.salesiq = $zoho.salesiq || {
				widgetcode:'siqe8cdc79fa8d80e2e8436a9d1c2ce97a99bca7ee64b00794fc52e6ff6c0f4b924',
				 values: {},
				ready: function(){}
			};
			var d = document;
			s = d.createElement('script');
			s.type = 'text/javascript';
			s.id = 'zsiqscript';
			s.defer = true;
			s.src = 'https://salesiq.zoho.com/widget';
			t = d.getElementsByTagName('script')[0];
			t.parentNode.insertBefore(s, t);
			function trackVisitor7005739000000690772(){
				try{
					if( $zoho ){
						var LDTuvidObj = document.forms[ 'WebToLeads7005739000000690772' ][ 'LDTuvid' ];
						if( LDTuvidObj ){
							LDTuvidObj.value = $zoho.salesiq.visitor.uniqueid();
						}
						var firstnameObj = document.forms[ 'WebToLeads7005739000000690772' ][ 'First Name' ];
						if( firstnameObj ){
							name = firstnameObj.value + ' ' + name;
						}
						$zoho.salesiq.visitor.name(name);
						var emailObj = document.forms[ 'WebToLeads7005739000000690772' ][ 'Email' ];
						if( emailObj ){
							email = emailObj.value;
							$zoho.salesiq.visitor.email(email);
						}
					}
				}
				catch(e){}
			}
		</script>

		<!-- Do not remove this --- Analytics Tracking code starts -->
		<script id='wf_anal' src='https://crm.zohopublic.com/crm/WebFormAnalyticsServeServlet?rid=24a4a649698a28ccf233729205a18695889bc1f786695856cf4081f14370a8512cc0612cbe35f2b3ad55bb3245a245f0gidd20a9fe34a4823e9db5c6a00686bed6c92ef4590e58206ec5c3fca314a38856egid94ec23d0d6c64f846cb2b3552055e603678a1813f0a361c10d1c811e5be3d448gid1247fcb00da1d30141dca6c8a381a1f6d4f8c975c9593a37a7df806942b74a73&tw=e4d566f8dc43041453847bfe2dc893b6826c2c1c2c71636919ccbcf1a4caf841'></script>
		<!-- Do not remove this --- Analytics Tracking code ends. -->

	</form>
</div>

				</div>

			</div>

  		</div>
</div>


				</div>
			</div>
  		</div>
  	</div>
  </section>
    <section class="contact_location">
        <div class="contact_location__contacts shadow__md--left-bottom" data-paroller-factor="0.1" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <div class="cont">
                <h2 class="contact_location__contacts-heading">CONTACTS</h2>
                <ul class="contact_location__contacts-list">
                    <li>
                        <h6>ADDRESS</h6>
                        <p>90 road 9, Maadi, Cairo, 2nd floor, Apt. 3</p>
                    </li>
                    <li>
                        <h6>Phone</h6>
                        <p>+2 012 777 31 729</p>
                    </li>
                    <li>
                        <h6>WORKING HOURS</h6>
                        <p>9:30am to 5:00pm GMT+2</p>
                    </li>
                </ul>
            </div>          
        </div>

        <!-- <iframe src="https://snazzymaps.com/embed/181374" width="100%" height="100%" style="border:none;"></iframe> -->
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6913.695408759163!2d31.257745767050142!3d29.955058948296646!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x145847f685147fb3%3A0xcb1aee419792f630!2sRoad9%20Media!5e0!3m2!1sen!2seg!4v1695051100079!5m2!1sen!2seg" width="100%" height="100%" style="border:none;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" ></iframe>
    </section>  	
  </section>
</main>