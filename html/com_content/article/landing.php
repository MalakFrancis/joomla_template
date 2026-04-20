<?php defined('_JEXEC') or die;
  $item = $this->item;
  $atts = json_decode($item->attribs);
  $badge = $atts->landing_title_badge;
  $subtitle = $atts->landing_subtitle;
  $language = $atts->landing_language;

  // Language helpers (landing_language returns: "english" | "arabic")
  $isArabic = (isset($language) && strtolower(trim($language)) === 'arabic');
  $langCode = $isArabic ? 'ar' : 'en';
  $dirAttr  = $isArabic ? 'rtl' : 'ltr';

  // Static UI translations (most content is dynamic and already localized in backend)
  $ui = [
    'faqs_title' => $isArabic ? 'الأسئلة الشائعة' : 'FAQs',
    'cta_top'    => $isArabic ? 'أرسل استفسارك' : 'Send us your inquiry',
    'cta_bottom' => $isArabic ? 'لنناقش التفاصيل' : "Let's discuss further",
    'submit'     => $isArabic ? 'إرسال' : 'Send',

    // Form placeholders / labels
    'ph_name'    => $isArabic ? 'الاسم الكامل' : 'Full Name',
    'ph_company' => $isArabic ? 'اسم الشركة' : 'Company',
    'ph_phone'   => $isArabic ? 'رقم الهاتف' : 'Phone',
    'ph_email'   => $isArabic ? 'البريد الإلكتروني' : 'Email',
    'ph_inquiry' => $isArabic ? 'تفاصيل الاستفسار' : 'Full inquiry',
];
?>

<?php if ($isArabic): ?>
<!-- Alexandria (Arabic-friendly) -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@100..900&display=swap" rel="stylesheet">
<?php endif; ?>

<style type="text/css">
 .burger-menu, .scrollify__buttons{
  display: none !important;
 }
 .menu-row{
  justify-content: space-between !important;
 }
</style>





<div class="landing-page-2026 <?php echo $isArabic ? 'lang-ar' : 'lang-en'; ?>" lang="<?php echo $langCode; ?>" dir="<?php echo $dirAttr; ?>">


<header class="inner__header landing__header pb-5 scrollify__section" id="web-listing-header">
  <div class="inner__item" data-paroller-direction="vertical" data-paroller-factor="-0.1" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out" style="transform: translate(0px, -12px); transition: 0.3s ease-out; will-change: transform;">
      <img alt="Web Design Service in Egypt, Portfolio" src="<?php echo JUri::root(); ?>templates/r9/images/furnitures/lamp.png" style="transform: translateY(0px); opacity: 1; filter: blur(0px);">
  </div>
    <div class="inner__header--container">
    <div class="inner__logo">
      <?php echo $badge ?>
    </div>
    <div class="inner__info">
      <h1 class="inner__title" style="opacity: 1;"><?php echo $atts->landing_subtitle ?></h1>
      <div class="inner__frame">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 145.064 31.002">
          <g transform="translate(145.064 31.002) rotate(180)">
            <path class="frame-down-1" d="M206.648,18.673l5.782-6.08L206.648.5h-.132L200.7,12.593l5.815,6.08Z" transform="translate(-134.05)" stroke-dasharray="43.891536712646484" style="stroke-dashoffset: 0px;"></path>
            <path class="frame-down-2" d="M13.849,11.806C12.23,8.634,7.8,8.7,7.8,8.7a7.286,7.286,0,1,0,.066,14.572H58.192a16.577,16.577,0,0,1,7.633,1.85A11.688,11.688,0,0,1,72.5,35.993h.066A11.6,11.6,0,0,1,79.24,25.122a16.478,16.478,0,0,1,7.633-1.85H137.2A7.286,7.286,0,1,0,137.262,8.7s-4.461-.066-6.047,3.139" transform="translate(0 -5.49)" stroke-dasharray="203.66554260253906" style="stroke-dashoffset: 0px;"></path>
          </g>
        </svg>
      </div>
    </div>
    <?php if (!empty($atts->landing_facts)) : ?>
    <div class="col-12 mt-2 mt-5">
        <div class="d-flex justify-content-center flex-wrap gap-3" style="z-index: 1; position: relative;">
          <?php foreach ($atts->landing_facts as $key => $fact): ?>
            <div class="item flex-fill" style="max-width:300px;">
              <div class="brochure__title">
                <span class="counter" style="font-size: 4rem; color: #d17e33; font-weight: 100" data-target="<?php echo $fact->number ?>"><?php echo $fact->number ?></span>
                <span style="font-size: 4rem; color: #d17e33; font-weight: 100"><?php echo $fact->mark ?></span>
              </div>
              <div class="brochure__content m-0">
                <p style="text-transform: uppercase;"><?php echo $fact->metric ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
    </div>
    <?php endif;?>
  </div>  
</header>
<section class="clients-landing scrollify__section" data-scrollify-bg-type="color" data-scrollify-bg="">
    <div class="clients__content">
          <?php
          //$folder_name = "web";
          $folder_name = $atts->landing_clients_folder;
          $logos_path = JPATH_BASE."/images/clients/".$folder_name;
          $logos = JFolder::files($logos_path, $filter = '.', false, false);
          ?>
          
          <div class="swiper case-study-swiper newslider"
               data-slides-desktop="5"
               data-slides-tablet="3"
               data-slides-mobile="2"
               data-autoplay="1000"
               data-loop="1"
               data-speed="2000">
            <div class="swiper-wrapper">

              <?php foreach ($logos as $key => $logo_img):
                if ($key < 15):
                  $client = explode(".", $logo_img);
                  $client = $client[0];
                  if (strpos($client, '-') !== false) {
                    $client = explode("-", $client);
                    $client = $client[1];
                  }
                  $client = str_replace("_", " ", $client);
              ?>
                <div class="swiper-slide">
                  <div class="clients__logo-container">
                    <img src="<?php echo JURI::base(); ?>images/clients/<?php echo $folder_name ?>/<?php echo $logo_img ?>"
                         alt="<?php echo $client ?>"
                         title="<?php echo $client ?>">
                    <div class="client_name"><?php echo $client ?></div>
                  </div>
                </div>
              <?php endif; ?>
              <?php endforeach; ?>

            </div>

            <div class="slider-controls">
              <div class="swiper-pagination"></div>
              <div class="swiper-button-prev swiper-button-white"></div>
              <div class="swiper-button-next swiper-button-white"></div>
            </div>
          </div>

    </div>
</section>
<section class="cta-landing">
    <a class="maincta d-block mx-auto my-4" href="#contact-landing">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 211.471 60.314">
            <g transform="translate(0.5 0.5)">
                <text class="brochure-button-1" transform="translate(102.963 34)">
                    <tspan><?php echo htmlspecialchars($ui['cta_top'], ENT_QUOTES, 'UTF-8'); ?></tspan>
                </text>
                <path class="brochure-button-2" d="M-135.5,8.339V51.976c4.758,0,8.615,3.51,8.615,7.839h193.1c0-4.329,3.857-7.839,8.615-7.839.049,0,.1.006.145.007V8.333c-.049,0-.1.007-.145.007-4.758,0-8.615-3.51-8.615-7.839h-193.1C-126.885,4.829-130.742,8.339-135.5,8.339Z" transform="translate(135.5 -0.501)"></path>
                <path class="brochure-button-3" d="M-139.5,9.644V45.409c4.336,0,7.851,3.2,7.851,7.144H52.315c0-3.945,3.515-5.144,7.851-5.144.045,0,.087.005.132.006V9.638c-.045,0-.087.006-.132.006-4.336,0-7.851-3.2-7.851-7.144H-131.649C-131.649,6.445-135.164,9.644-139.5,9.644Z" transform="translate(144.837 2.13)"></path>
            </g>
        </svg>
    </a>
</section>
<section class="portfolio-landing scrollify__section">
  <?php echo JHtml::_('content.prepare', "{loadposition landingpage, none}");?>
</section>
<section class="contact-landing scrollify__section mt-5" id="contact-landing" data-scrollify-bg-type="color" data-scrollify-bg="#332113">
  <div class="row px-5 pt-5 pb-0" >
    <div class="col-12 col-md-5 col-lg-6 col-xl-6 d-flex flex-column justify-content-between pain-points">
      <?php
       $k = 1;
       if (!empty($atts->landing_points)) : ?>
        <?php foreach ($atts->landing_points as $key => $point): ?>
          <div class="landing-point">
            <div class="landing-number" data-paroller-factor="-0.1" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out"><?php echo $k ?></div>
            <h3><?php echo $point->title ?></h3>
          </div>
        <?php $k++; endforeach; ?>
      <?php endif;?>
    </div>

    <div class="col-12 col-md-7 col-lg-6 col-xl-6 pb-5 the-form">
      <div
        class="brochure brochure__bg--orange shadow__md--left-bottom">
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
                  aria-label="<?php echo htmlspecialchars($ui['ph_name'], ENT_QUOTES, 'UTF-8'); ?>"
                  placeholder="<?php echo htmlspecialchars($ui['ph_name'], ENT_QUOTES, 'UTF-8'); ?>"
                >
              </div>

              <div class="zcwf_col_fld control-group">
                <input
                  type="text"
                  id="Company"
                  name="Company"
                  maxlength="200"
                  aria-required="false"
                  aria-label="<?php echo htmlspecialchars($ui['ph_company'], ENT_QUOTES, 'UTF-8'); ?>"
                  placeholder="<?php echo htmlspecialchars($ui['ph_company'], ENT_QUOTES, 'UTF-8'); ?>"
                >
              </div>

              <div class="zcwf_col_fld control-group">
                <input
                  type="text"
                  id="Phone"
                  name="Phone"
                  maxlength="30"
                  aria-required="true"
                  aria-label="<?php echo htmlspecialchars($ui['ph_phone'], ENT_QUOTES, 'UTF-8'); ?>"
                  placeholder="<?php echo htmlspecialchars($ui['ph_phone'], ENT_QUOTES, 'UTF-8'); ?>"
                >
              </div>

              <div class="zcwf_col_fld control-group">
                <input
                  type="text"
                  id="Email"
                  name="Email"
                  maxlength="100"
                  aria-required="true"
                  aria-label="<?php echo htmlspecialchars($ui['ph_email'], ENT_QUOTES, 'UTF-8'); ?>"
                  placeholder="<?php echo htmlspecialchars($ui['ph_email'], ENT_QUOTES, 'UTF-8'); ?>"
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
                  aria-label="<?php echo htmlspecialchars($ui['ph_inquiry'], ENT_QUOTES, 'UTF-8'); ?>"
                  placeholder="<?php echo htmlspecialchars($ui['ph_inquiry'], ENT_QUOTES, 'UTF-8'); ?>"
                ></textarea>
              </div>

              <div class="zcwf_col_fld">
                <div class="recaptcha-wrap">
                  <div
                    class="g-recaptcha"
                    id="recap7005739000000690772"
                    data-sitekey="6LcNmjQsAAAAAAKmYYUhXUaX5rcvmvBnMnSjwppn"
                    data-theme="dark"
                    data-callback="rccallback7005739000000690772"
                    captcha-verified="false"
                  ></div>
                </div>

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
                  aria-label="<?php echo htmlspecialchars($ui['submit'], ENT_QUOTES, 'UTF-8'); ?>"
                  title="<?php echo htmlspecialchars($ui['submit'], ENT_QUOTES, 'UTF-8'); ?>"
                >
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 211.471 60.314">
                    <g transform="translate(0.5 0.5)">
                      <text class="contact-link-1" transform="translate(102.963 34)">
                        <tspan style="font-size:.9rem;"><?php echo htmlspecialchars(strtoupper($ui['submit']), ENT_QUOTES, 'UTF-8'); ?></tspan>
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

<?php if (!empty($atts->landing_faqs)) : ?>
<section class="faqs-landing scrollify__section mt-5 pt-5" data-scrollify-bg-type="color" data-scrollify-bg="">
  <div class="faqs-container">
    <h2><?php echo htmlspecialchars($ui['faqs_title'], ENT_QUOTES, 'UTF-8'); ?></h2>
    <div class="faqs-accordion">
      <?php foreach ($atts->landing_faqs as $key => $faq): ?>
        <div class="faq-item">
          <div class="faq-head" role="button" tabindex="0" aria-expanded="false">
            <span class="faq-q"><?php echo $faq->title ?></span>
            <span class="faq-icon" aria-hidden="true">+</span>
          </div>
          <div class="faq-body" aria-hidden="true">
            <div class="faq-body__inner">
              <?php echo $faq->text ?>
            </div>
          </div>
        </div>
      <?php endforeach;?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="cta-landing">
    <a class="maincta d-block mx-auto my-4" href="#contact-landing">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 211.471 60.314">
            <g transform="translate(0.5 0.5)">
                <text class="brochure-button-1" transform="translate(102.963 34)">
                    <tspan><?php echo htmlspecialchars($ui['cta_bottom'], ENT_QUOTES, 'UTF-8'); ?></tspan>
                </text>
                <path class="brochure-button-2" d="M-135.5,8.339V51.976c4.758,0,8.615,3.51,8.615,7.839h193.1c0-4.329,3.857-7.839,8.615-7.839.049,0,.1.006.145.007V8.333c-.049,0-.1.007-.145.007-4.758,0-8.615-3.51-8.615-7.839h-193.1C-126.885,4.829-130.742,8.339-135.5,8.339Z" transform="translate(135.5 -0.501)"></path>
                <path class="brochure-button-3" d="M-139.5,9.644V45.409c4.336,0,7.851,3.2,7.851,7.144H52.315c0-3.945,3.515-5.144,7.851-5.144.045,0,.087.005.132.006V9.638c-.045,0-.087.006-.132.006-4.336,0-7.851-3.2-7.851-7.144H-131.649C-131.649,6.445-135.164,9.644-139.5,9.644Z" transform="translate(144.837 2.13)"></path>
            </g>
        </svg>
    </a>
</section>

<script>
  (function () {
    const items = document.querySelectorAll(".faqs-accordion .faq-item");

    function toggleItem(item) {
      const head = item.querySelector(".faq-head");
      const body = item.querySelector(".faq-body");
      const icon = item.querySelector(".faq-icon");

      const isOpen = head.getAttribute("aria-expanded") === "true";

      // close
      if (isOpen) {
        head.setAttribute("aria-expanded", "false");
        body.setAttribute("aria-hidden", "true");
        icon.textContent = "+";
        body.style.maxHeight = "0px";
        return;
      }

      // open
      head.setAttribute("aria-expanded", "true");
      body.setAttribute("aria-hidden", "false");
      icon.textContent = "-";
      body.style.maxHeight = body.scrollHeight + "px";
    }

    // init: all closed
    items.forEach((item) => {
      const body = item.querySelector(".faq-body");
      body.style.maxHeight = "0px";
    });

    // click + keyboard
    items.forEach((item) => {
      const head = item.querySelector(".faq-head");
      const body = item.querySelector(".faq-body");

      head.addEventListener("click", () => toggleItem(item));

      head.addEventListener("keydown", (e) => {
        if (e.key === "Enter" || e.key === " ") {
          e.preventDefault();
          toggleItem(item);
        }
      });

      // keep height correct on resize if an item is open
      window.addEventListener("resize", () => {
        if (head.getAttribute("aria-expanded") === "true") {
          body.style.maxHeight = body.scrollHeight + "px";
        }
      });
    });
  })();
</script>

</div>
