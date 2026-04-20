<?php defined('_JEXEC') or die; 
  $item = $this->item;
  $atts = json_decode($item->attribs);
  //var_dump($atts);
?>
<?php
  $images = json_decode($item->images);
  $introimg = $images->image_intro;
  use Joomla\CMS\Uri\Uri;
  $uri = Uri::getInstance();
  $url = $uri->toString();
?>
<script type="application/ld+json">{
  "@context": "https://schema.org",
  "@type": "Service",
  "name": "<?php echo $item->title ?>",
  "@id": "<?php echo $item->title ?>",
  "additionalType": "<?php echo $url ?>",
  "areaServed": "[Egypt,Dubai,Saudi Arabia]",
  "award": "Awwwards",
  "description": "<?php echo strip_tags($atts->service_intro) ?>",
  "image": "<?php echo JURI::base(); ?><?php echo $introimg ?>"
}</script>

  <header class="inner__header" id="web-service-header">
    <div class="inner__header--container">
      <div class="inner__logo">
        
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 451.426 278.707" title="Mobile Apps Development">
          <g transform="translate(32.774 116.171)">
            <path class="mobile-apps-3" d="M91.251,157.084l-.218-.037L76.848,196.255H69.719L55.607,157.192l-.218.037,1.018,23.241v8.33l5.674,1.089v6.366H40.15v-6.366l5.637-1.089V150.791L40.15,149.7v-6.4h19.5l13.493,39.026h.218L86.96,143.3h19.568v6.4l-5.674,1.092V188.8l5.674,1.089v6.366H84.6v-6.366l5.637-1.089v-8.33Z" transform="translate(-40.15 -142.736)"></path>
            <path class="mobile-apps-3" d="M159.23,162.969q0,8.572-4.9,14.172a17.432,17.432,0,0,1-25.6,0q-4.862-5.6-4.863-14.172v-.591q0-8.52,4.85-14.146a16.017,16.017,0,0,1,12.753-5.625,16.247,16.247,0,0,1,12.847,5.625q4.914,5.626,4.916,14.146v.591Zm-7.8-.643a17.426,17.426,0,0,0-2.518-9.834,8.373,8.373,0,0,0-7.448-3.777,8.158,8.158,0,0,0-7.354,3.751q-2.427,3.751-2.426,9.86v.643q0,6.161,2.452,9.926a8.192,8.192,0,0,0,7.354,3.764,8.34,8.34,0,0,0,7.448-3.764q2.491-3.764,2.492-9.926Z" transform="translate(-55.723 -142.607)"></path>
            <path class="mobile-apps-3" d="M186.882,143.3q6.885,0,10.743,2.68t3.858,8.011a8.47,8.47,0,0,1-1.433,4.836,8.665,8.665,0,0,1-4.165,3.2,8.271,8.271,0,0,1,5.264,3.215,9.587,9.587,0,0,1,1.755,5.706q0,5.6-3.7,8.479t-10.477,2.881H169.547v-4.689l4.154-.8v-28l-4.154-.8V143.3h17.335Zm-5.358,16.343h5.626a7.833,7.833,0,0,0,4.823-1.286,4.425,4.425,0,0,0,1.687-3.751,4.681,4.681,0,0,0-1.7-3.993,8.356,8.356,0,0,0-5.076-1.286h-5.358Zm0,5.412v11.252h7.206a7.273,7.273,0,0,0,4.743-1.353,4.9,4.9,0,0,0,1.634-4.006,6.247,6.247,0,0,0-1.393-4.381,5.707,5.707,0,0,0-4.394-1.513Z" transform="translate(-64.221 -142.736)"></path>
            <path class="mobile-apps-3" d="M212.463,148.013V143.3h16.155v4.715l-4.18.8v28l4.18.8v4.689H212.463v-4.689l4.18-.8v-28Z" transform="translate(-72.205 -142.736)"></path>
            <path class="mobile-apps-3" d="M234.346,182.308v-4.689l4.154-.8v-28l-4.154-.8V143.3H250.5v4.715l-4.18.8v27.489h11.011l.375-4.9h5.975v10.9Z" transform="translate(-76.276 -142.736)"></path>
            <path class="mobile-apps-3" d="M297.412,165.161H284.2v11.146H296.8l.349-4.662h5.948v10.663H272.228v-4.689l4.152-.8v-28l-4.152-.8V143.3h30.811V153.99h-6l-.349-4.663H284.2v9.808h13.209Z" transform="translate(-83.323 -142.736)"></path>
            <path class="mobile-apps-3" d="M328.074,177.618l2.786-.4L342.729,143.3h8.011l11.789,33.919,2.786.4v4.689H352.026v-4.689l2.706-.481-1.715-5.358H340.371l-1.715,5.358,2.706.481v4.689H328.073v-4.689Zm14.147-11.6h8.949l-4.394-13.744h-.16Z" transform="translate(-93.711 -142.736)"></path>
            <path class="mobile-apps-3" d="M393.935,143.3q6.7,0,10.569,3.442a12.418,12.418,0,0,1,0,18.018q-3.872,3.4-10.569,3.4h-6.591v8.654l4.18.8v4.689H375.368v-4.689l4.154-.8v-28l-4.154-.8V143.3h18.568Zm-6.591,18.835h6.591a6.462,6.462,0,0,0,4.942-1.783,6.366,6.366,0,0,0,1.674-4.54,6.631,6.631,0,0,0-1.674-4.649,6.357,6.357,0,0,0-4.942-1.836h-6.591Z" transform="translate(-102.51 -142.736)"></path>
            <path class="mobile-apps-3" d="M435.931,143.3q6.7,0,10.569,3.442a12.418,12.418,0,0,1,0,18.018q-3.872,3.4-10.569,3.4H429.34v8.654l4.18.8v4.689H417.363v-4.689l4.154-.8v-28l-4.154-.8V143.3h18.567Zm-6.591,18.835h6.591a6.462,6.462,0,0,0,4.942-1.783,6.366,6.366,0,0,0,1.674-4.54,6.631,6.631,0,0,0-1.674-4.649,6.357,6.357,0,0,0-4.942-1.836H429.34Z" transform="translate(-110.322 -142.736)"></path>
            <path class="mobile-apps-3" d="M503.42,162.09h-8.782l-1.524-8.021a15.557,15.557,0,0,0-4.452-1.682,25.907,25.907,0,0,0-6.215-.724q-4.813,0-7.44,2.027a6.316,6.316,0,0,0-2.628,5.233,5.725,5.725,0,0,0,2.746,4.873q2.747,1.9,9.486,4.03,9.664,2.688,14.657,7.1a14.726,14.726,0,0,1,4.995,11.592,13.866,13.866,0,0,1-5.935,11.83q-5.936,4.332-15.641,4.331a33.951,33.951,0,0,1-12.534-2.205,25.8,25.8,0,0,1-9.324-6.1V182.184h9.064l1.245,8.3a14.15,14.15,0,0,0,4.791,2.387,22.635,22.635,0,0,0,6.759.943q4.813,0,7.318-1.964a6.337,6.337,0,0,0,2.506-5.255,6.786,6.786,0,0,0-2.387-5.415q-2.386-2.043-8.361-3.85-10.388-3-15.721-7.137a13.526,13.526,0,0,1-5.333-11.312,13.9,13.9,0,0,1,6.016-11.609q6.016-4.514,15.119-4.632a35.124,35.124,0,0,1,12.272,2.046,28.3,28.3,0,0,1,9.3,5.454V162.09Z" transform="translate(-118.385 -142.613)"></path>
          </g>
          <path class="mobile-apps-1" d="M254.412,98.589h167.3c0,14.435,12.86,26.138,28.726,26.138.15,0,.32-.024.484-.024v88.062c-.151,0-.32-.021-.484-.021-15.865,0-28.726,11.7-28.726,26.136H29.226c0-14.433-12.86-26.136-28.726-26.136V124.724c15.865,0,28.726-11.7,28.726-26.136H197.013" transform="translate(0 -18.247)"></path>
          <line class="mobile-apps-2" x2="327.871" transform="translate(61.778 208.152)"></line>
          <line class="mobile-apps-2" x2="327.871" transform="translate(61.778 100.195)"></line>
          <g transform="translate(87.025 36.168)">
            <path class="mobile-apps-1" d="M380.924,48.26a3.94,3.94,0,0,1,7.881,0s.038,23.683-25.183,28.412-28.374,1.577-28.374,1.577,7.882-11.034,7.882-20.492h52.018s26.8,0,31.526,18.916H396.564a3.94,3.94,0,0,1,0-7.881" transform="translate(-149.297 -44.32)"></path>
            <path class="mobile-apps-1" d="M152.549,48.26a3.94,3.94,0,0,0-7.881,0s-.038,23.683,25.183,28.412,28.373,1.577,28.373,1.577-7.882-11.034-7.882-20.492H138.325s-26.8,0-31.526,18.916h30.11a3.94,3.94,0,1,0,0-7.881" transform="translate(-106.799 -44.32)"></path>
          </g>
          <circle class="mobile-apps-1" cx="28.581" cy="28.581" r="28.581" transform="translate(197.132 12.36)"></circle>
          <circle class="mobile-apps-1" cx="40.441" cy="40.441" r="40.441" transform="translate(185.273 0.5)"></circle>
          <g transform="translate(67.836 232.943)">
            <path class="mobile-apps-1" d="M373.677,311.3a3.941,3.941,0,0,0,3.94,3.94c.077,0,.155,0,.231-.007a3.627,3.627,0,0,0,2.79-5.541c-3.437-5.559-16.846-23.624-45.947-23.624v25.142s29.411-.711,50.758-20.873h39.61l.16.017a3.94,3.94,0,1,1,0,7.881" transform="translate(-113.406 -286.066)"></path>
            <path class="mobile-apps-1" d="M159.1,311.3a3.941,3.941,0,0,1-3.94,3.94c-.077,0-.155,0-.231-.007a3.627,3.627,0,0,1-2.789-5.541c3.437-5.559,16.846-23.624,45.947-23.624v25.142s-29.411-.711-50.758-20.873h-39.61l-.16.017a3.94,3.94,0,1,0,0,7.881" transform="translate(-103.617 -286.066)"></path>
          </g>
          <line class="mobile-apps-1" x2="72.104" transform="translate(189.661 268.995)"></line>
          <line class="mobile-apps-1" x2="25.141" transform="translate(213.142 278.207)"></line>
          <g transform="translate(120.117 181.254)">
            <path class="mobile-apps-3" d="M150.165,222.806v13.313c0,1.233.543,1.678,1.406,1.678s1.406-.444,1.406-1.678V222.806h2.564v13.141c0,2.762-1.38,4.339-4.044,4.339s-4.043-1.577-4.043-4.339V222.806Z" transform="translate(-147.454 -222.609)"></path>
            <path class="mobile-apps-3" d="M163.215,222.564c2.638,0,3.993,1.577,3.993,4.339v.542h-2.563v-.715c0-1.233-.492-1.7-1.356-1.7s-1.356.468-1.356,1.7c0,1.257.542,2.194,2.318,3.747,2.268,2,2.982,3.427,2.982,5.4,0,2.762-1.38,4.339-4.043,4.339s-4.044-1.577-4.044-4.339v-1.06h2.564v1.232c0,1.233.542,1.678,1.406,1.678s1.406-.444,1.406-1.678c0-1.257-.543-2.194-2.318-3.748-2.268-2-2.983-3.427-2.983-5.4C159.22,224.141,160.576,222.564,163.215,222.564Z" transform="translate(-149.629 -222.564)"></path>
            <path class="mobile-apps-3" d="M173.7,230.079h3.723v2.465H173.7V237.6h4.684v2.465h-7.4V222.8h7.4v2.466H173.7Z" transform="translate(-151.833 -222.609)"></path>
            <path class="mobile-apps-3" d="M187.81,240.064a5.3,5.3,0,0,1-.247-2.12v-2.712c0-1.6-.542-2.194-1.775-2.194h-.937v7.026H182.14V222.807h4.092c2.811,0,4.019,1.306,4.019,3.97v1.355c0,1.776-.567,2.909-1.775,3.476v.05c1.355.567,1.8,1.849,1.8,3.648v2.663a5.084,5.084,0,0,0,.3,2.1Zm-2.959-14.792v5.3h1.061c1.011,0,1.627-.444,1.627-1.824v-1.7c0-1.233-.419-1.775-1.38-1.775Z" transform="translate(-153.907 -222.609)"></path>
            <path class="mobile-apps-3" d="M201.724,230.079h3.723v2.465h-3.723V237.6h4.684v2.465h-7.4V222.8h7.4v2.466h-4.684Z" transform="translate(-157.045 -222.609)"></path>
            <path class="mobile-apps-3" d="M219.068,222.806l-2.834,8.382,3.032,8.876h-2.859l-2.195-6.829h-.05l-2.219,6.829H209.4l3.033-8.876-2.835-8.382h2.811l2.021,6.36h.05l2.072-6.36Z" transform="translate(-158.978 -222.609)"></path>
            <path class="mobile-apps-3" d="M231.224,227.071v2.243c0,2.762-1.332,4.265-4.044,4.265H225.9v6.484h-2.711V222.806h3.993C229.893,222.806,231.224,224.31,231.224,227.071Zm-5.326-1.8v5.843h1.282c.864,0,1.332-.394,1.332-1.627V226.9c0-1.233-.468-1.627-1.332-1.627Z" transform="translate(-161.542 -222.609)"></path>
            <path class="mobile-apps-3" d="M237.319,230.079h3.723v2.465h-3.723V237.6H242v2.465h-7.4V222.8H242v2.466h-4.684Z" transform="translate(-163.667 -222.609)"></path>
            <path class="mobile-apps-3" d="M251.425,240.064a5.3,5.3,0,0,1-.247-2.12v-2.712c0-1.6-.542-2.194-1.775-2.194h-.937v7.026h-2.711V222.807h4.092c2.811,0,4.019,1.306,4.019,3.97v1.355c0,1.776-.567,2.909-1.775,3.476v.05c1.355.567,1.8,1.849,1.8,3.648v2.663a5.083,5.083,0,0,0,.3,2.1Zm-2.959-14.792v5.3h1.061c1.011,0,1.627-.444,1.627-1.824v-1.7c0-1.233-.419-1.775-1.38-1.775Z" transform="translate(-165.741 -222.609)"></path>
            <path class="mobile-apps-3" d="M257.933,222.806h2.711v17.258h-2.711Z" transform="translate(-168.006 -222.609)"></path>
            <path class="mobile-apps-3" d="M266.4,230.079h3.723v2.465H266.4V237.6h4.684v2.465h-7.4V222.8h7.4v2.466H266.4Z" transform="translate(-169.077 -222.609)"></path>
            <path class="mobile-apps-3" d="M277.3,227.564h-.05v12.5h-2.44V222.806h3.4l2.736,10.33h.05v-10.33h2.416v17.258h-2.786Z" transform="translate(-171.145 -222.609)"></path>
            <path class="mobile-apps-3" d="M295.586,233.584v2.292c0,2.762-1.38,4.339-4.044,4.339s-4.044-1.578-4.044-4.339V226.9c0-2.762,1.38-4.339,4.044-4.339s4.044,1.577,4.044,4.339v1.677h-2.564v-1.849c0-1.233-.542-1.7-1.406-1.7s-1.406.468-1.406,1.7v9.318c0,1.233.543,1.678,1.406,1.678s1.406-.444,1.406-1.678v-2.465h2.564Z" transform="translate(-173.506 -222.564)"></path>
            <path class="mobile-apps-3" d="M302.175,230.079H305.9v2.465h-3.723V237.6h4.684v2.465h-7.4V222.8h7.4v2.466h-4.684Z" transform="translate(-175.732 -222.609)"></path>
            <path class="mobile-apps-3" d="M314.165,222.564c2.638,0,3.993,1.577,3.993,4.339v.542H315.6v-.715c0-1.233-.492-1.7-1.356-1.7s-1.356.468-1.356,1.7c0,1.257.542,2.194,2.318,3.747,2.268,2,2.982,3.427,2.982,5.4,0,2.762-1.38,4.339-4.043,4.339s-4.044-1.577-4.044-4.339v-1.06h2.564v1.232c0,1.233.542,1.678,1.406,1.678s1.406-.444,1.406-1.678c0-1.257-.543-2.194-2.318-3.748-2.268-2-2.983-3.427-2.983-5.4C310.171,224.141,311.527,222.564,314.165,222.564Z" transform="translate(-177.71 -222.564)"></path>
            <path class="mobile-apps-3" d="M332.536,230.868h-.05l-.961,9.2H327.8l-1.923-17.258h2.638l1.43,13.61H330l1.282-13.61h2.613l1.332,13.708h.05l1.38-13.708h2.367L337.1,240.064h-3.6Z" transform="translate(-180.646 -222.609)"></path>
            <path class="mobile-apps-3" d="M346.4,230.079h3.723v2.465H346.4V237.6h4.684v2.465h-7.4V222.8h7.4v2.466H346.4Z" transform="translate(-183.96 -222.609)"></path>
            <path class="mobile-apps-3" d="M367.646,226.776v.616c0,1.775-.543,2.885-1.75,3.451v.05c1.455.567,2.021,1.849,2.021,3.674v1.4c0,2.662-1.406,4.093-4.118,4.093h-4.264V222.807h4.092C366.438,222.806,367.646,224.113,367.646,226.776Zm-5.4-1.5v4.561h1.061c1.011,0,1.627-.444,1.627-1.825v-.961c0-1.233-.419-1.775-1.381-1.775Zm0,7.026v5.3H363.8c.912,0,1.406-.419,1.406-1.7v-1.5c0-1.6-.518-2.1-1.75-2.1h-1.209Z" transform="translate(-186.907 -222.609)"></path>
            <path class="mobile-apps-3" d="M374.394,222.806v13.313c0,1.233.543,1.678,1.406,1.678s1.406-.444,1.406-1.678V222.806h2.564v13.141c0,2.762-1.38,4.339-4.044,4.339s-4.043-1.577-4.043-4.339V222.806Z" transform="translate(-189.167 -222.609)"></path>
            <path class="mobile-apps-3" d="M383.891,222.806H386.6v17.258h-2.711Z" transform="translate(-191.438 -222.609)"></path>
            <path class="mobile-apps-3" d="M389.647,222.806h2.711V237.6h4.462v2.465h-7.174Z" transform="translate(-192.508 -222.609)"></path>
            <path class="mobile-apps-3" d="M397.432,222.806h8.382v2.466H402.98v14.792h-2.712V225.272h-2.835v-2.466Z" transform="translate(-193.957 -222.609)"></path>
          </g>
          <line class="mobile-apps-2" x2="196.222" transform="translate(127.602 170.763)"></line>
          <g transform="translate(173.155 235.699)">
            <path class="mobile-apps-3" d="M229.921,294.73h4.506c2.847,0,4.244,1.578,4.244,4.477v9.163c0,2.9-1.4,4.478-4.244,4.478h-4.506Zm2.849,2.589V310.26h1.6c.905,0,1.449-.466,1.449-1.76v-9.421c0-1.294-.544-1.759-1.449-1.759Z" transform="translate(-229.921 -294.522)"></path>
            <path class="mobile-apps-3" d="M241.705,302.367h3.909v2.589h-3.909v5.305h4.917v2.589h-7.766V294.73h7.766v2.589h-4.917Z" transform="translate(-228.92 -294.522)"></path>
            <path class="mobile-apps-3" d="M251.21,309.51h.052l2.147-14.78h2.614l-2.795,18.119h-4.246l-2.795-18.119h2.872Z" transform="translate(-228.098 -294.522)"></path>
            <path class="mobile-apps-3" d="M258.506,302.367h3.909v2.589h-3.909v5.305h4.918v2.589h-7.765V294.73h7.765v2.589h-4.918Z" transform="translate(-227.037 -294.522)"></path>
            <path class="mobile-apps-3" d="M263.662,294.73h2.849v15.53H271.2v2.589h-7.534Z" transform="translate(-226.141 -294.522)"></path>
            <path class="mobile-apps-3" d="M270.785,299.1c0-2.9,1.526-4.556,4.323-4.556s4.322,1.657,4.322,4.556v9.421c0,2.9-1.528,4.557-4.322,4.557s-4.323-1.657-4.323-4.557Zm2.847,9.6c0,1.292.568,1.786,1.476,1.786s1.476-.493,1.476-1.786v-9.786c0-1.294-.57-1.786-1.476-1.786s-1.476.491-1.476,1.786Z" transform="translate(-225.342 -294.543)"></path>
            <path class="mobile-apps-3" d="M288.087,299.207v2.355c0,2.9-1.4,4.478-4.246,4.478H282.5v6.808h-2.849V294.73h4.193C286.692,294.73,288.087,296.308,288.087,299.207Zm-5.589-1.888v6.133h1.344c.907,0,1.4-.414,1.4-1.708v-2.718c0-1.294-.492-1.707-1.4-1.707Z" transform="translate(-224.349 -294.522)"></path>
            <path class="mobile-apps-3" d="M293.872,307.594h.052l1.915-12.864h3.96v18.119h-2.691V299.854h-.052l-1.916,12.994h-2.691l-2.071-12.814h-.052v12.814H287.84V294.73h3.96Z" transform="translate(-223.432 -294.522)"></path>
            <path class="mobile-apps-3" d="M302.742,302.367h3.909v2.589h-3.909v5.305h4.917v2.589h-7.765V294.73h7.765v2.589h-4.917Z" transform="translate(-222.081 -294.522)"></path>
            <path class="mobile-apps-3" d="M310.489,299.725h-.052V312.85h-2.562V294.73h3.572l2.874,10.845h.052V294.73h2.538v18.119h-2.926Z" transform="translate(-221.187 -294.522)"></path>
            <path class="mobile-apps-3" d="M316.533,294.73h8.8v2.589h-2.976v15.53H319.51v-15.53h-2.976V294.73Z" transform="translate(-220.217 -294.522)"></path>
          </g>
          <g transform="translate(211.398 25.848)">
            <path class="mobile-apps-4" d="M257.833,60.924V32.362a2.827,2.827,0,0,1,2.823-2.824h.686l1.352,5.854a1.255,1.255,0,0,0,1.229.976H279a1.257,1.257,0,0,0,1.229-.976l1.265-5.48.076-.487.474.114a2.84,2.84,0,0,1,2.654,1.386.341.341,0,0,0,.209.156.341.341,0,0,0,.379-.5,3.527,3.527,0,0,0-3.02-1.721H260.656a3.511,3.511,0,0,0-3.507,3.507V60.924h.685Zm23.051-31.386-1.3,5.63.017.161-.144.164c-.152.169-.176.2-1.821.2H276.5c-2.082-.006-5.83-.018-12.575,0v0c-.48.025-.51-.177-.78-1.382-.164-.731-.445-1.993-.961-4.171l-.141-.594Z" transform="translate(-257.149 -28.856)"></path>
            <path class="mobile-apps-4" d="M296.262,35.873V62.829h.682V35.873a.341.341,0,1,0-.682,0Z" transform="translate(-268.316 -30.762)"></path>
            <path class="mobile-apps-4" d="M261.538,62.973V56.038h19.99v6.935h.625V43.882a1.138,1.138,0,0,0-1.136-1.136H262.05a1.138,1.138,0,0,0-1.136,1.136V62.973Zm0-19.091.071-.513h19.407l.512.072V55.415h-19.99Z" transform="translate(-257.218 -30.406)"></path>
            <path class="mobile-apps-4" d="M276.249,68.567a.312.312,0,1,1,0-.623h8.629a.312.312,0,1,1,0,.623Z" transform="translate(-262.436 -39.158)"></path>
            <path class="mobile-apps-4" d="M276.851,71.326a.312.312,0,0,1,0,.623h-.6a.312.312,0,1,1,0-.623Z" transform="translate(-262.436 -40.333)"></path>
            <path class="mobile-apps-4" d="M281.783,71.949a.312.312,0,0,1,0-.623H286.8a.312.312,0,1,1,0,.623Z" transform="translate(-264.358 -40.333)"></path>
            <path class="mobile-apps-4" d="M264.9,66.613h4.311a.648.648,0,0,1,.646.646v3.274a.648.648,0,0,1-.646.646H264.9a.648.648,0,0,1-.647-.646V67.259A.648.648,0,0,1,264.9,66.613Zm-.023,3.944h4.357V67.238h-4.357Z" transform="translate(-258.378 -38.696)"></path>
          </g>
        </svg>
        
      </div>
      <div class="inner__info">
        <div class="inner__description">
          <h1><?php echo $atts->service_h1 ?></h1>
          <p><?php echo $atts->service_intro ?></p>
        </div>
        <div class="inner__view-all">
          <a href="<?php echo JURI::base(); ?><?php echo $atts->portfolio_link ?>">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 271.471 60.314">
              <g transform="translate(30.5 0.5)">
                <g>
                  <text class="view-all-projects-3" transform="translate(83.963 34)">
                    <tspan x="0" y="0">VIEW Mobile Apps PROJECTS</tspan>
                  </text>
                  <g transform="translate(1138.649 1249.356) rotate(180)">
                    <g transform="translate(981.624 1226.352) rotate(180)">
                      <path class="view-all-projects-2" id="Path_522" d="M6.141,12.282,0,6.141,6.141,0" transform="translate(54.498 12.282) rotate(180)"></path>
                      <path class="view-all-projects-4" id="Path_523" d="M53.743,0H20" transform="translate(0 6.194)"></path>
                    </g>
                  </g>
                </g>
                <path class="view-all-projects-1" d="M-165.5,8.339V51.976c4.758,0,8.615,3.51,8.615,7.839h253.1c0-4.329,3.857-7.839,8.615-7.839.049,0,.1.006.145.007V8.333c-.049,0-.1.007-.145.007-4.758,0-8.615-3.51-8.615-7.839h-253.1C-156.885,4.829-160.742,8.339-165.5,8.339Z" transform="translate(135.5 -0.501)"></path>
                <path class="view-all-projects-2" d="M-169.5,9.644V45.409c4.336,0,7.851,3.2,7.851,7.144H82.315c0-3.945,3.515-5.144,7.851-5.144.045,0,.087.005.132.006V9.638c-.045,0-.087.006-.132.006-4.336,0-7.851-3.2-7.851-7.144H-161.649C-161.649,6.445-165.164,9.644-169.5,9.644Z" transform="translate(144.837 2.13)"></path>
              </g>
            </svg>
          </a>
        </div>
      </div>
    </div>
  </header>


      <main class="inner__main scrollify apps-main" id="web-service-main" role="main">
        <!-- RESEARCH SERVICE SEC-->
        <section class="section__service scrollify__section" id="research-service">
          
          <div class="connector connector-short connector-center connector-top"></div>

          <div class="brochure" data-paroller-factor="0.1" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <h2 class="brochure__title"><?php echo $atts->service_block->service_block0->title ?></h2>
            <div class="brochure__content">
              <p><?php echo $atts->service_block->service_block0->text ?></p>
            </div>
          </div>

          <div class="connector connector-center d-none d-sm-block connector-medium connector-bottom-more"></div>
        </section>
        <!-- RESEARCH SERVICE SEC END //-->
        <!-- DATA STRUCTURE SEC-->
        <section class="section__service scrollify__section " id="data-structure-service" data-scrollify-bg="#312723" data-scrollify-bg-type="color">
          <div class="section__service--item" data-paroller-factor="-0.1" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <img alt="<?php echo $item->title ?>" src="<?php echo $atts->service_block->service_block1->img ?>">
          </div>
          <div class="brochure brochure__bg--green shadow__md--right-bottom" data-paroller-factor="0.2" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <h2 class="brochure__title"><?php echo $atts->service_block->service_block1->title ?></h2>
            <div class="brochure__content">
              <p><?php echo $atts->service_block->service_block1->text; ?></p>
            </div>
          </div>

          <div class="connector connector-center connector-medium connector-bottom-more"></div>
        </section>
        <!-- DATA STRUCTURE SEC END //-->
        <!-- UI DESIGN SEC-->
        <section class="section__service scrollify__section" id="ux-design-service" data-scrollify-bg="#221810" data-scrollify-bg-type="color">
          <div class="brochure" data-paroller-factor="0.1" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <h2 class="brochure__title"><?php echo $atts->service_block->service_block2->title ?></h2>
            <div class="brochure__content">
              <p><?php echo $atts->service_block->service_block2->text ?></p>
            </div>
          </div>


          <div class="connector connector-center connector-medium connector-bottom-more d-none d-sm-block">
          </div>
        </section>
        <!-- UI DESIGN SEC END //-->
        
        <!-- CMS CUSTOMIZING SEC-->
        <section class="section__service scrollify__section" id="cms-customizing-service" data-scrollify-bg="#332213" data-scrollify-bg-type="color">
          <div class="section__service--item" data-paroller-factor="-0.1" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <img alt="<?php echo $item->title ?>" src="<?php echo $atts->service_block->service_block3->img ?>">
          </div>
          <div class="brochure brochure__bg--white shadow__md--right-bottom" data-paroller-factor="0.2" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <h2 class="brochure__title"><?php echo $atts->service_block->service_block3->title ?></h2>
            <div class="brochure__content">
              <p><?php echo $atts->service_block->service_block3->text ?></p>
              <div class="logos">
                <?php foreach ($atts->service_logos as $key => $logo): ?>
                  <img alt="<?php echo $item->title ?> logo" src="<?php echo $logo->img ?>" />
                <?php endforeach; ?>
              </div>
            </div>
          </div>
          <div class="connector connector-center connector-medium connector-bottom" >
          </div>
        </section>
        <!-- CMS CUSTOMIZING SEC END //-->

        <!-- CMS CUSTOMIZING SEC-->
        <section class="section__service scrollify__section" id="cms-customizing-service" data-scrollify-bg="#1F1C1A" data-scrollify-bg-type="color">
          <div class="brochure brochure__bg--green shadow__md--right-bottom" data-paroller-factor="0.2" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <h2 class="brochure__title"><?php echo $atts->service_block->service_block4->title ?></h2>
            <div class="brochure__content">
              <p><?php echo $atts->service_block->service_block4->text ?></p>
            </div>
          </div>
          <div class="connector connector-center connector-medium connector-bottom-more animate connector-md-bottom d-none d-md-block" >
          </div>
        </section>
        <!-- CMS CUSTOMIZING SEC END //-->

        <!-- TESTING & LAUNCHING SEC-->
        <section class="section__service scrollify__section" id="testing-launching-service" style="background-color: #284E48"  data-scrollify-bg-type="color">
          
          <div class="section__service--item" data-paroller-direction="horizontal" data-paroller-factor="0.075" data-paroller-factor-md="-0.04" data-paroller-factor-sm="-0.02" data-paroller-factor-xs="-0.01" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <img alt="<?php echo $item->title ?>" src="<?php echo $atts->service_block->service_block5->img ?>">
          </div>

          <div class="brochure" data-paroller-factor="0.1" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <h2 class="brochure__title"><?php echo $atts->service_block->service_block5->title ?></h2>
            <div class="brochure__content">
              <p><?php echo $atts->service_block->service_block5->text ?></p>
            </div>
          </div>
          <div class="connector connector5 section__service--line-4 d-none">
          </div>
        </section>
        <!-- TESTING & LAUNCHING SEC END //-->
      </main>