<?php defined('_JEXEC') or die; ?>
  <header class="inner__header" id="web-service-header">
    <div class="inner__header--container">
      <?php echo JHtml::_('content.prepare', "{loadposition landing-heading, none}");?>
      <div class="inner__info landing_intro">
        <div class="inner__description mt-0">
          <p><?php echo JHtml::_('content.prepare', "{loadposition landing-intro, none}");?></p>
        </div>
      </div>
    </div>
  </header>

  <main class="scrollify" id="landing-projects" role="main">
    <div class="scrollify__content">
        <?php echo JHtml::_('content.prepare', "{loadposition landing-body, none}");?>
    </div>
  </main>


<main class="inner__main scrollify contact-page landing-contact" id="" role="main">
    <section class="scrollify__section contact-section">
      <div class="row px-5 pt-5 pb-0">
        <div class="col-12 col-md-5 col-lg-6 col-xl-6 d-flex flex-column">
          <h2 class="">Let's talk about your project</h2>
          <div class="contact-img text-center" >
            <img src="<?php echo JURI::base(); ?>templates/r9/images/furnitures/chair-large-right.png" alt="Contact Road9 Media" />
          </div>
        </div>
        <div class="col-12 col-md-7 col-lg-6 col-xl-6 pb-5">
        <div class="brochure brochure__bg--orange shadow__md--left-bottom" data-paroller-factor="-0.1" data-paroller-factor-md="0.05" data-paroller-factor-sm="0.000003" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
          <div class="brochure__content">
              
              <form id="request-form" action="<?php echo JRoute::_('index.php'); ?>" target="_parent" method="post" class="jform cols-2" enctype="multipart/form-data">
              <?php foreach ($this->form->getFieldsets() as $key => $fieldset) : ?>
                <?php if ($fieldset->name === 'captcha' && !$this->captchaEnabled) : ?>
                  <?php continue; ?>
                <?php endif; ?>
                <?php if ($fieldset->name === 'upload') : ?>
                  <?php continue; ?>
                <?php endif; ?>
                <?php $fields = $this->form->getFieldset($fieldset->name); ?>
                <?php if (count($fields)) : ?>
                    <?php if (isset($fieldset->label) && ($legend = trim(JText::_($fieldset->label))) !== '') : ?>
                    <?php endif; ?>
                    <?php foreach ($fields as $field) : ?>
                      <?php echo $field->renderField(); ?>
                    <?php endforeach; ?>
                <?php endif; ?> 
              <?php endforeach; ?>  

              <button class="contact_btn px-3 mt-5 mb-3" type="submit" data-wow-duration="2s">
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
              <input type="hidden" name="option" value="com_contact" />
              <input type="hidden" name="position_container" id="position_container" value="" />
              <input type="hidden" name="task" value="contact.submit" />
              <input type="hidden" name="return" value="<?php echo $this->return_page; ?>" />
              <input type="hidden" name="id" value="<?php echo $this->contact->slug; ?>" />
              <?php echo JHtml::_('form.token'); ?>
              </form>

          </div>
        </div>
        </div>
      </div>
    </section>
</main>