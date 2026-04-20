<?php defined('_JEXEC') or die; ?>

<main class="inner__main scrollify contact-page" role="main">
  <section class="scrollify__section contact-section">
    <div class="row px-5 pt-5 pb-0">
      <div class="col-12 col-md-5 col-lg-6 col-xl-6 d-flex flex-column justify-content-between">
        <h1 class="web-app__title contact-title p-0 m-0">tell us what you have in mind</h1>

        <div class="contact-img text-center">
          <img
            src="<?php echo JURI::base(); ?>templates/r9/images/contact.png"
            alt="Contact Road9 Media"
          />
        </div>
      </div>

      <div class="col-12 col-md-7 col-lg-6 col-xl-6 pb-5">
        <div
          class="brochure brochure__bg--orange shadow__md--left-bottom"
          data-paroller-factor="0.1"
          data-paroller-factor-md="0.05"
          data-paroller-factor-sm="0.000003"
          data-paroller-type="foreground"
          data-paroller-transition="all 0.3s ease-out"
        >
          <div class="brochure__content">
            <div id="crmWebToEntityForm" class="zcwf_lblLeft crmWebToEntityForm">
              <meta name="viewport" content="width=device-width, initial-scale=1.0">
              <meta http-equiv="content-type" content="text/html;charset=UTF-8">

              <!-- reCAPTCHA -->
              <script src="https://www.google.com/recaptcha/api.js" async defer></script>

              <form
                id="webform7005739000000690772"
                action="https://crm.zoho.com/crm/WebToLeadForm"
                name="WebToLeads7005739000000690772"
                method="POST"
                accept-charset="UTF-8"
                onsubmit="javascript:document.charset='UTF-8'; return checkMandatory7005739000000690772()"
              >
                <input type="text" style="display:none;" name="xnQsjsdp" value="907c75ededcdc4e6fe56dcd6a5ac00c447680e6c0f6ed47e020eebb9ae8a5cc5">
                <input type="hidden" name="zc_gad" id="zc_gad" value="">
                <input type="text" style="display:none;" name="xmIwtLD" value="137b413f05527aa7d136e8ea4020b55fc6863537a236a59979ef6fc61c9665c9f363ff2cc45a59b0f27f68bcf3f340c4">
                <input type="text" style="display:none;" name="actionType" value="TGVhZHM=">
                <input type="text" style="display:none;" name="returnURL" value="https&#x3a;&#x2f;&#x2f;road9media.com&#x2f;thank-you-request-submitted">

                <!-- Do not remove: Zoho tracking -->
                <input type="text" style="display:none;" id="ldeskuid" name="ldeskuid">
                <input type="text" style="display:none;" id="LDTuvid" name="LDTuvid">
                <!-- /Zoho tracking -->

                <div class="zcwf_col_fld control-group">
                  <input
                    type="text"
                    id="Last_Name"
                    name="Last Name"
                    maxlength="80"
                    aria-required="true"
                    aria-label="Full Name"
                    placeholder="Full Name"
                  >
                </div>

                <div class="zcwf_col_fld control-group">
                  <input
                    type="text"
                    id="Company"
                    name="Company"
                    maxlength="200"
                    aria-required="false"
                    aria-label="Company"
                    placeholder="Company"
                  >
                </div>

                <div class="zcwf_col_fld control-group">
                  <input
                    type="text"
                    id="Phone"
                    name="Phone"
                    maxlength="30"
                    aria-required="true"
                    aria-label="Phone"
                    placeholder="Phone"
                  >
                </div>

                <div class="zcwf_col_fld control-group">
                  <input
                    type="text"
                    id="Email"
                    name="Email"
                    maxlength="100"
                    aria-required="true"
                    aria-label="Email"
                    placeholder="Email"
                    ftype="email"
                    autocomplete="email"
                  >
                </div>

                <div class="zcwf_col_fld control-group">
                  <textarea
                    id="LEADCF4"
                    name="LEADCF4"
                    aria-multiline="true"
                    aria-required="false"
                    aria-label="Full inquiry"
                    placeholder="Full inquiry"
                  ></textarea>
                </div>

                <div class="zcwf_col_fld">
                  <div
                    class="g-recaptcha"
                    id="recap7005739000000690772"
                    data-sitekey="6LcNmjQsAAAAAAKmYYUhXUaX5rcvmvBnMnSjwppn"
                    data-theme="dark"
                    data-callback="rccallback7005739000000690772"
                    captcha-verified="false"
                  ></div>

                  <div
                    id="recapErr7005739000000690772"
                    style="font-size:12px;color:red;visibility:hidden;"
                  >
                    Captcha validation failed. If you are not a robot then please try again.
                  </div>
                </div>

                <!-- Honeypot -->
                <input type="hidden" style="display:none;" name="aG9uZXlwb3Q" value="">

                <div class="zcwf_col_fld">
                  <button
                    type="submit"
                    id="formsubmit"
                    class="formsubmit zcwf_button contact_btn px-3 mt-2 mb-3"
                    aria-label="Submit"
                    title="Submit"
                  >
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 211.471 60.314">
                      <g transform="translate(0.5 0.5)">
                        <text class="contact-link-1" transform="translate(102.963 34)">
                          <tspan style="font-size:.9rem;">SEND</tspan>
                        </text>
                        <path
                          class="contact-link-2"
                          d="M-135.5,8.339V51.976c4.758,0,8.615,3.51,8.615,7.839h193.1c0-4.329,3.857-7.839,8.615-7.839.049,0,.1.006.145.007V8.333c-.049,0-.1.007-.145.007-4.758,0-8.615-3.51-8.615-7.839h-193.1C-126.885,4.829-130.742,8.339-135.5,8.339Z"
                          transform="translate(135.5 -0.501)"
                        ></path>
                        <path
                          class="contact-link-3"
                          d="M-139.5,9.644V45.409c4.336,0,7.851,3.2,7.851,7.144H52.315c0-3.945,3.515-5.144,7.851-5.144.045,0,.087.005.132.006V9.638c-.045,0-.087.006-.132.006-4.336,0-7.851-3.2-7.851-7.144H-131.649C-131.649,6.445-135.164,9.644-139.5,9.644Z"
                          transform="translate(144.837 2.13)"
                        ></path>
                      </g>
                    </svg>
                  </button>
                </div>

                <script>
                  function rccallback7005739000000690772() {
                    const recap = document.getElementById('recap7005739000000690772');
                    if (recap) recap.setAttribute('captcha-verified', 'true');

                    const err = document.getElementById('recapErr7005739000000690772');
                    if (err && err.style.visibility === 'visible') err.style.visibility = 'hidden';
                  }

                  function reCaptchaAlert7005739000000690772() {
                    const recap = document.getElementById('recap7005739000000690772');
                    if (recap && recap.getAttribute('captcha-verified') === 'false') {
                      document.getElementById('recapErr7005739000000690772').style.visibility = 'visible';
                      return false;
                    }
                    return true;
                  }

                  function validateEmail7005739000000690772() {
                    const form = document.forms['WebToLeads7005739000000690772'];
                    const emailFld = form.querySelectorAll('[ftype=email]');

                    for (let i = 0; i < emailFld.length; i++) {
                      const emailVal = emailFld[i].value.trim();
                      if (emailVal.length) {
                        const atpos = emailVal.indexOf('@');
                        const dotpos = emailVal.lastIndexOf('.');
                        if (atpos < 1 || dotpos < atpos + 2 || dotpos + 2 >= emailVal.length) {
                          alert('Please enter a valid email address.');
                          emailFld[i].focus();
                          return false;
                        }
                      }
                    }
                    return true;
                  }

                  function checkMandatory7005739000000690772() {
                    const mndFileds = ['Last Name', 'Email', 'Phone'];
                    const fldLangVal = ['Full Name', 'Email', 'Phone'];

                    for (let i = 0; i < mndFileds.length; i++) {
                      const fieldObj = document.forms['WebToLeads7005739000000690772'][mndFileds[i]];
                      if (!fieldObj) continue;

                      if (fieldObj.value.trim().length === 0) {
                        alert(fldLangVal[i] + ' cannot be empty.');
                        fieldObj.focus();
                        return false;
                      }

                      if (fieldObj.nodeName === 'SELECT' && fieldObj.value === '-None-') {
                        alert(fldLangVal[i] + ' cannot be none.');
                        fieldObj.focus();
                        return false;
                      }

                      if (fieldObj.type === 'checkbox' && fieldObj.checked === false) {
                        alert('Please accept ' + fldLangVal[i]);
                        fieldObj.focus();
                        return false;
                      }
                    }

                    if (typeof trackVisitor7005739000000690772 === 'function') {
                      trackVisitor7005739000000690772();
                    }

                    if (!validateEmail7005739000000690772()) return false;
                    if (!reCaptchaAlert7005739000000690772()) return false;

                    const urlparams = new URLSearchParams(window.location.search);
                    if (urlparams.get('service') === 'smarturl') {
                      const webform = document.getElementById('webform7005739000000690772');
                      const smarturlfield = document.createElement('input');
                      smarturlfield.type = 'hidden';
                      smarturlfield.name = 'service';
                      smarturlfield.value = 'smarturl';
                      webform.appendChild(smarturlfield);
                    }

                    const submitBtn = document.querySelector('.crmWebToEntityForm .formsubmit');
                    if (submitBtn) submitBtn.setAttribute('disabled', 'true');

                    return true;
                  }

                  function tooltipShow7005739000000690772(el) {
                    const tooltip = el.nextElementSibling;
                    if (!tooltip) return;

                    if (tooltip.style.display === 'none') {
                      const allTooltip = document.getElementsByClassName('zcwf_tooltip_over');
                      for (let i = 0; i < allTooltip.length; i++) allTooltip[i].style.display = 'none';
                      tooltip.style.display = 'block';
                    } else {
                      tooltip.style.display = 'none';
                    }
                  }
                </script>

                <script type="text/javascript" id="VisitorTracking">
                  // (left as-is in your version)
                </script>

                <!-- Zoho analytics: do not remove -->
                <script
                  id="wf_anal"
                  src="https://crm.zohopublic.com/crm/WebFormAnalyticsServeServlet?rid=46a2a1ebde93a8cb9fb272f4908cba53979f67e0d04c811c8b52a54bde7043ef0643ebb624e9086da7db7c28b5624915gid364521eec068058bb82f1f641d89d0a6d6025d1b0aefca27c56dbbbb2d8231b1gid6f209f8fc76f76177b2eee4dd39ef275ed2dc764ae94f78ca69df00f894525e8gid926521a83ca15f15586c19f3d443a5bec741a888aa21279acdcecf523a28f56e&tw=e66400d3d7cafbd8c591386ecaade2aa317379a5912bc89dcd52d4762d772e41"
                ></script>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="contact_location">
    <div
      class="contact_location__contacts shadow__md--left-bottom"
      data-paroller-factor="0.1"
      data-paroller-type="foreground"
      data-paroller-transition="all 0.3s ease-out"
    >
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

    <iframe
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6913.695408759163!2d31.257745767050142!3d29.955058948296646!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x145847f685147fb3%3A0xcb1aee419792f630!2sRoad9%20Media!5e0!3m2!1sen!2seg!4v1695051100079!5m2!1sen!2seg"
      width="100%"
      height="100%"
      style="border:none;"
      allowfullscreen
      loading="lazy"
      referrerpolicy="no-referrer-when-downgrade"
    ></iframe>
  </section>
</main>
