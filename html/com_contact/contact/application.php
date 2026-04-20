<?php defined('_JEXEC') or die; ?>
<?php
	use Joomla\CMS\Factory;
	$app = Factory::getApplication();
	$input = $app->input;
	$position = $input->getString("job");
?>
<main class="inner__main scrollify contact-page" id="" role="main">
  <section class="scrollify__section contact-section">
  	<div class="row px-5 pt-5 pb-0">
  		<div class="col-12 col-md-5 col-lg-6 col-xl-4 d-flex flex-column justify-content-between">
  			<h1 class="web-app__title contact-title p-0 m-0">Tell us about yourself</h1>
  		</div>
  		<div class="col-12 col-md-7 col-lg-6 col-xl-8 pb-5 mb-5">
			<div class="brochure brochure__bg--orange shadow__md--left-bottom mb-5" data-paroller-factor="0.1" data-paroller-factor-md="0.05" data-paroller-factor-sm="0.000003" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
				<div class="brochure__content">
				  	<form id="request-form" action="<?php echo JRoute::_('index.php'); ?>" target="_parent" method="post" class="jform cols-2 application-form" enctype="multipart/form-data">
						<?php foreach ($this->form->getFieldsets() as $key => $fieldset) : ?>
							<?php if ($fieldset->name === 'captcha' && !$this->captchaEnabled) : ?>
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
						<input type="hidden" name="position_container" id="position_container" value="<?php echo $position; ?>" />
						<input type="hidden" name="task" value="contact.submit" />
						<input type="hidden" name="return" value="<?php echo $this->return_page; ?>" />
						<input type="hidden" name="id" value="<?php echo $this->contact->slug; ?>" />
						<?php echo JHtml::_('form.token'); ?>
					  </form>
				</div>
<script>
(function () {
  function byId(id){ return document.getElementById(id); }

  function init() {
    var form   = byId('request-form');
    var nameEl = byId('jform_contact_name');
    var jobEl  = byId('jform_com_fields_job');
    var subjEl = byId('jform_contact_emailmsg');

    if (!form || !nameEl || !jobEl || !subjEl) return;

    // optional: keep it uneditable
    subjEl.readOnly = true;

    function update() {
      var name = (nameEl.value || '').trim();
      var job  = (jobEl.value  || '').trim();

      var parts = [];
      if (name) parts.push(name);
      if (job)  parts.push(job);

      subjEl.value = parts.length ? parts.join(' | ') : '';

      // help validators that listen to input/change
      if (typeof Event === 'function') {
        subjEl.dispatchEvent(new Event('input', { bubbles: true }));
        subjEl.dispatchEvent(new Event('change', { bubbles: true }));
      }
    }

    // Update when ANY field inside the form changes
    function onAnyFieldEvent(e) {
      // ignore events coming from the subject itself to avoid loops
      if (e && e.target && e.target.id === 'jform_contact_emailmsg') return;
      update();
    }

    form.addEventListener('input', onAnyFieldEvent, true);
    form.addEventListener('change', onAnyFieldEvent, true);
    form.addEventListener('keyup', onAnyFieldEvent, true); // for older behaviors

    // initial + right before submit
    update();
    form.addEventListener('submit', function () { update(); }, true);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
</script>


			</div>
  		</div>
  	</div>
  </section> 	
</main>