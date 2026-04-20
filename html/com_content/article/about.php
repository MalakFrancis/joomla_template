<?php defined('_JEXEC') or die;
  use Joomla\CMS\Uri\Uri;
  $item = $this->item;
  $atts = json_decode($item->attribs);

  $uri = Uri::getInstance();
  $url = $uri->toString();
  $doc = JFactory::getDocument();

  // OG / Twitter meta
  $doc->setMetaData('og:title',       $doc->getTitle(),                            'property');
  $doc->setMetaData('og:description', $doc->getDescription(),                      'property');
  $doc->setMetaData('og:type',        'website',                                   'property');
  $doc->setMetaData('og:url',         $url,                                        'property');
  $doc->setMetaData('og:image',       JURI::base() . 'images/about/team/main.jpg', 'property');
  $doc->setMetaData('og:site_name',   'Road9 Media',                               'property');
  $doc->setMetaData('twitter:card',        'summary_large_image');
  $doc->setMetaData('twitter:site',        '@Road9Media');
  $doc->setMetaData('twitter:title',       $doc->getTitle());
  $doc->setMetaData('twitter:description', $doc->getDescription());
  $doc->setMetaData('twitter:image',       JURI::base() . 'images/about/team/main.jpg');
?>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "AboutPage",
  "@id": "<?php echo htmlspecialchars($url, ENT_QUOTES, 'UTF-8'); ?>",
  "url": "<?php echo htmlspecialchars($url, ENT_QUOTES, 'UTF-8'); ?>",
  "name": "<?php echo htmlspecialchars($doc->getTitle(), ENT_QUOTES, 'UTF-8'); ?>",
  "description": "<?php echo htmlspecialchars($doc->getDescription(), ENT_QUOTES, 'UTF-8'); ?>",
  "provider": {
    "@type": "Organization",
    "name": "Road9 Media",
    "url": "https://road9.media",
    "sameAs": [
      "https://www.facebook.com/Road9Media",
      "https://twitter.com/Road9Media",
      "https://www.linkedin.com/company/road9media"
    ]
  }
}
</script>
<header>

  <header class="inner__header" id="about-header">
    <div class="inner__item">
      <h2>
        <img src="<?php echo JURI::base(); ?>templates/r9/images/furnitures/lamp-4.png" alt="About Road9 Media — Egypt's Integrated Digital Agency Since 2008">
      </h2>
    </div>
    <div class="inner__header--container" data-paroller-factor="0.2" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
      <div class="inner__logo">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 577.231 364.211">
          <g transform="translate(0 0.1)">
            <g transform="translate(100.454 154.497)">
              <g>
                <path class="road9-media-1" d="M150.962,191.9c9.308,0,16.669,2.115,22,6.431s7.954,10.154,7.954,17.685a18.063,18.063,0,0,1-3.3,10.831,23.8,23.8,0,0,1-9.815,7.446c4.823,1.438,8.377,3.808,10.492,7.192a22.634,22.634,0,0,1,3.215,12.438v4.146a6.976,6.976,0,0,0,1.1,4.231,4.534,4.534,0,0,0,3.554,1.777l2.031.254v9.985h-8.546c-5.415,0-9.138-1.438-11.338-4.315s-3.3-6.685-3.3-11.254v-4.654c0-3.977-1.1-7.108-3.215-9.392s-5.162-3.469-9.054-3.554H139.2v21.746l8.8,1.692v9.9H113.9v-9.9l8.8-1.692V203.831l-8.8-1.692v-9.985h37.062Zm-11.677,36.3h11.423c4.569,0,8.038-1.015,10.323-2.962s3.469-4.823,3.469-8.462a11.861,11.861,0,0,0-3.385-8.885c-2.285-2.2-5.669-3.3-10.069-3.3H139.369V228.2Z" transform="translate(-113.9 -183.959)"></path>
                <path class="road9-media-1" d="M280.146,233.385c0,12.1-3.469,22-10.323,29.869-6.938,7.869-15.908,11.846-27.077,11.846-11.085,0-20.054-3.977-26.908-11.846S205.6,245.4,205.6,233.385v-1.269c0-12.015,3.385-21.915,10.238-29.869S231.662,190.4,242.746,190.4c11.169,0,20.223,3.977,27.077,11.846,6.938,7.954,10.408,17.854,10.408,29.869v1.269Zm-16.415-1.354c0-8.546-1.777-15.4-5.331-20.731s-8.8-7.954-15.738-7.954-12.1,2.623-15.485,7.954q-5.077,7.869-5.077,20.815v1.354c0,8.631,1.692,15.654,5.162,20.9s8.631,7.954,15.485,7.954c6.938,0,12.185-2.623,15.738-7.954s5.246-12.269,5.246-20.9Z" transform="translate(-128.008 -183.728)"></path>
                <path class="road9-media-1" d="M293.285,264.231l5.838-.846L324.169,191.8h16.923l24.877,71.585,5.838.846v9.9H343.8v-9.9l5.669-1.015-3.638-11.338H319.177l-3.638,11.338,5.669,1.015v9.9H293.2v-9.9Zm29.785-24.454h18.869l-9.308-29.023h-.338Z" transform="translate(-141.485 -183.943)"></path>
                <path class="road9-media-1" d="M426.262,191.885q15.1,0,24.877,9.646c6.515,6.431,9.815,14.638,9.815,24.708v13.623c0,10.069-3.3,18.362-9.815,24.708s-14.808,9.562-24.877,9.562H389.2v-9.9l8.8-1.692V203.477l-8.8-1.692V191.8h37.062ZM414.5,204.577v56.946h10.915c5.923,0,10.577-2.031,13.877-6.008,3.385-3.977,4.992-9.223,4.992-15.654V226.154c0-6.346-1.692-11.508-4.992-15.569-3.385-3.977-7.954-6.008-13.877-6.008H414.5Z" transform="translate(-156.254 -183.943)"></path>
                <path class="road9-media-1" d="M547.494,237.587a12.384,12.384,0,0,1-4.823,3.469,21.354,21.354,0,0,1-8.292,1.354,19.766,19.766,0,0,1-13.031-3.469,14.586,14.586,0,0,1-4.062-11.677V198.918c0-10.831,7.108-16.331,21.323-16.331a25.963,25.963,0,0,1,16.331,4.231,14.264,14.264,0,0,1,5.331,12.015v65.492a14.6,14.6,0,0,1-5.331,12.015,26.028,26.028,0,0,1-16.331,4.315,24.994,24.994,0,0,1-15.654-4.315,14.641,14.641,0,0,1-5.5-12.015V247.741H529.81v16.585a7,7,0,0,0,2.285,5.585,9.679,9.679,0,0,0,6.6,1.946,10.128,10.128,0,0,0,6.769-1.946,7.285,7.285,0,0,0,2.285-5.585V237.587Zm0-38.585a6.839,6.839,0,0,0-2.2-5.669,10.306,10.306,0,0,0-6.854-1.692,11.2,11.2,0,0,0-6.769,1.608,7.117,7.117,0,0,0-2.115,5.838v27.754c0,4.569,2.962,6.854,8.8,6.854,5.585,0,8.546-1.862,8.969-5.669V199Z" transform="translate(-191.948 -182.515)"></path>
              </g>
            </g>
            <g transform="translate(149 316.1)">
              <path class="road9-media-1" d="M181.838,386.223h0l1.946-12.523h3.892v17.6h-2.623V378.692h-.085L183.108,391.3h-2.623l-2.031-12.438h-.085V391.3H176V373.7h3.892Z" transform="translate(-176 -373.531)"></path>
              <path class="road9-media-1" d="M191.9,377.9c0-2.792,1.523-4.4,4.231-4.4s4.231,1.608,4.231,4.4v9.138c0,2.792-1.523,4.4-4.231,4.4s-4.231-1.608-4.231-4.4Zm2.708,9.392c0,1.269.592,1.777,1.438,1.777s1.438-.508,1.438-1.777v-9.562c0-1.269-.592-1.777-1.438-1.777s-1.438.508-1.438,1.777Z" transform="translate(-178.446 -373.5)"></path>
              <path class="road9-media-1" d="M209.754,391.3a5.168,5.168,0,0,1-.254-2.2v-2.792c0-1.608-.592-2.2-1.777-2.2h-.931V391.3H204V373.7h4.146c2.877,0,4.146,1.354,4.146,4.062v1.354q0,2.665-1.777,3.554v.085c1.354.592,1.862,1.862,1.862,3.723v2.708a4.138,4.138,0,0,0,.338,2.115h-2.961Zm-3.046-15.062v5.415h1.1c1.015,0,1.692-.423,1.692-1.862v-1.777c0-1.269-.423-1.777-1.438-1.777Z" transform="translate(-180.308 -373.531)"></path>
              <path class="road9-media-1" d="M218.708,381.162h3.808V383.7h-3.808v5.162h4.823V391.4H216V373.8h7.531v2.538h-4.823Z" transform="translate(-182.154 -373.546)"></path>
              <path class="road9-media-1" d="M230.5,373.7h8.546v2.538h-2.877v15.146h-2.792V376.238H230.5V373.7Z" transform="translate(-184.385 -373.531)"></path>
              <path class="road9-media-1" d="M244.792,391.3H242V373.7h2.792v7.531h3.131V373.7h2.792v17.6h-2.792v-7.531h-3.131Z" transform="translate(-186.154 -373.531)"></path>
              <path class="road9-media-1" d="M263.631,391.3h-2.792l-.508-3.215h-3.385l-.508,3.215H253.9l2.792-17.6h4.062Zm-6.346-5.585h2.708l-1.269-8.885h-.085Z" transform="translate(-187.985 -373.531)"></path>
              <path class="road9-media-1" d="M269.438,378.623h0l-.085,12.777H266.9V373.8h3.469l2.792,10.577h.085V373.8H275.7v17.6h-2.877Z" transform="translate(-189.985 -373.546)"></path>
              <path class="road9-media-1" d="M286.2,375.9a2.746,2.746,0,0,0,3.046-2.2h1.862v17.6h-2.792V377.846H286.2V375.9Z" transform="translate(-192.954 -373.531)"></path>
              <path class="road9-media-1" d="M295.7,377.9c0-2.792,1.523-4.4,4.231-4.4s4.231,1.608,4.231,4.4v9.138c0,2.792-1.523,4.4-4.231,4.4s-4.231-1.608-4.231-4.4Zm2.792,9.392c0,1.269.592,1.777,1.438,1.777s1.438-.508,1.438-1.777v-9.562c0-1.269-.592-1.777-1.438-1.777s-1.438.508-1.438,1.777Z" transform="translate(-194.415 -373.5)"></path>
              <path class="road9-media-1" d="M314.869,385.462,311.4,373.7h2.877l2.115,8.038h.085l2.115-8.038h2.623l-3.469,11.762V391.3h-2.792v-5.838Z" transform="translate(-196.831 -373.531)"></path>
              <path class="road9-media-1" d="M327.008,381.162h3.808V383.7h-3.808v5.162h4.823V391.4H324.3V373.8h7.531v2.538h-4.823Z" transform="translate(-198.815 -373.546)"></path>
              <path class="road9-media-1" d="M343.931,391.3h-2.792l-.508-3.215h-3.385l-.508,3.215H334.2l2.792-17.6h4.062Zm-6.262-5.585h2.708l-1.269-8.885h-.085Z" transform="translate(-200.338 -373.531)"></path>
              <path class="road9-media-1" d="M353.054,391.3a5.168,5.168,0,0,1-.254-2.2v-2.792c0-1.608-.592-2.2-1.777-2.2h-.931V391.3H347.3V373.7h4.146c2.877,0,4.146,1.354,4.146,4.062v1.354q0,2.665-1.777,3.554v.085c1.354.592,1.862,1.862,1.862,3.723v2.708a4.139,4.139,0,0,0,.338,2.115h-2.962Zm-3.046-15.062v5.415h1.1c1.015,0,1.692-.423,1.692-1.862v-1.777c0-1.269-.423-1.777-1.438-1.777Z" transform="translate(-202.354 -373.531)"></path>
              <path class="road9-media-1" d="M362.846,373.5c2.708,0,4.062,1.608,4.062,4.4v.592h-2.623v-.762c0-1.269-.508-1.777-1.354-1.777s-1.354.508-1.354,1.777.592,2.2,2.369,3.808c2.285,2.031,3.046,3.469,3.046,5.5,0,2.792-1.438,4.4-4.146,4.4s-4.146-1.608-4.146-4.4v-1.1h2.623v1.269c0,1.269.592,1.692,1.438,1.692s1.439-.423,1.439-1.692-.592-2.2-2.369-3.808c-2.285-2.031-3.046-3.469-3.046-5.5C358.785,375.108,360.138,373.5,362.846,373.5Z" transform="translate(-204.108 -373.5)"></path>
              <path class="road9-media-1" d="M374.7,377.9c0-2.792,1.523-4.4,4.231-4.4s4.231,1.608,4.231,4.4v9.138c0,2.792-1.523,4.4-4.231,4.4s-4.231-1.608-4.231-4.4Zm2.792,9.392c0,1.269.592,1.777,1.438,1.777s1.438-.508,1.438-1.777v-9.562c0-1.269-.592-1.777-1.438-1.777s-1.438.508-1.438,1.777Z" transform="translate(-206.569 -373.5)"></path>
              <path class="road9-media-1" d="M389.492,381.585h3.554v2.538h-3.554V391.4H386.7V373.8h7.362v2.538h-4.569Z" transform="translate(-208.415 -373.546)"></path>
              <path class="road9-media-1" d="M401.6,373.7h2.792v17.6H401.6Z" transform="translate(-210.708 -373.531)"></path>
              <path class="road9-media-1" d="M409.838,378.623h0l-.085,12.777H407.3V373.8h3.469l2.792,10.577h.085V373.8H416.1v17.6h-2.877Z" transform="translate(-211.585 -373.546)"></path>
              <path class="road9-media-1" d="M422.538,378.623h0l-.085,12.777H420V373.8h3.469l2.792,10.577h.085V373.8H428.8v17.6h-2.877Z" transform="translate(-213.539 -373.546)"></path>
              <path class="road9-media-1" d="M432.4,377.9c0-2.792,1.523-4.4,4.231-4.4s4.231,1.608,4.231,4.4v9.138c0,2.792-1.523,4.4-4.231,4.4s-4.231-1.608-4.231-4.4Zm2.792,9.392c0,1.269.592,1.777,1.438,1.777s1.439-.508,1.439-1.777v-9.562c0-1.269-.592-1.777-1.439-1.777s-1.438.508-1.438,1.777Z" transform="translate(-215.446 -373.5)"></path>
              <path class="road9-media-1" d="M448.508,388.085h0l2.115-14.385h2.538l-2.708,17.6h-4.146L443.6,373.7h2.792Z" transform="translate(-217.169 -373.531)"></path>
              <path class="road9-media-1" d="M465.331,391.3h-2.792l-.508-3.215h-3.385l-.508,3.215H455.6l2.792-17.6h4.062Zm-6.346-5.585h2.708l-1.269-8.885h-.085Z" transform="translate(-219.015 -373.531)"></path>
              <path class="road9-media-1" d="M467.6,373.7h8.546v2.538h-2.877v15.146h-2.792V376.238H467.6Z" transform="translate(-220.862 -373.531)"></path>
              <path class="road9-media-1" d="M479.2,373.7h2.792v17.6H479.2Z" transform="translate(-222.646 -373.531)"></path>
              <path class="road9-media-1" d="M484.6,377.9c0-2.792,1.523-4.4,4.231-4.4s4.231,1.608,4.231,4.4v9.138c0,2.792-1.523,4.4-4.231,4.4s-4.231-1.608-4.231-4.4Zm2.708,9.392c0,1.269.592,1.777,1.438,1.777s1.438-.508,1.438-1.777v-9.562c0-1.269-.592-1.777-1.438-1.777s-1.438.508-1.438,1.777Z" transform="translate(-223.477 -373.5)"></path>
              <path class="road9-media-1" d="M499.138,378.623h0l-.085,12.777H496.6V373.8h3.469l2.792,10.577h.085V373.8H505.4v17.6h-2.877Z" transform="translate(-225.323 -373.546)"></path>
            </g>
            <g transform="translate(0.5 0.4)">
              <path class="road9-media-2" d="M263.454,406.2v19.631S208.877,406.2,149.9,406.2" transform="translate(-23.485 -62.831)"></path>
              <path class="road9-media-2" d="M312.9,332.4s6.431,17.515,8.631,25.977" transform="translate(-48.562 -51.477)"></path>
              <path class="road9-media-2" d="M275,332.4s16.754,20.392,18.954,25.977" transform="translate(-42.731 -51.477)"></path>
              <path class="road9-media-2" d="M230.2,332.4s24.2,17.515,33.254,25.977" transform="translate(-35.839 -51.477)"></path>
              <path class="road9-media-2" d="M164.7,332.4s47.131,16.838,58.723,25.977" transform="translate(-25.762 -51.477)"></path>
              <path class="road9-media-2" d="M102.6,345.8s54.238,8.969,63.292,14.638" transform="translate(-16.208 -53.539)"></path>
              <path class="road9-media-2" d="M468.223,370.308c10.492-4.908,38.585-4.908,38.585-4.908v-33H304.746v25.977H466.7v36.469H317.269a7.744,7.744,0,0,1,.085,1.438,12.608,12.608,0,1,1-25.215,0,8.208,8.208,0,0,1,.085-1.438H142.708V358.377H304.661V332.4H102.6v33s28.092,0,38.585,4.908" transform="translate(-16.208 -51.477)"></path>
              <path class="road9-media-2" d="M398.8,406.2v19.631S453.377,406.2,512.354,406.2" transform="translate(-61.777 -62.831)"></path>
              <path class="road9-media-2" d="M368.531,332.4s-6.431,17.515-8.631,25.977" transform="translate(-55.792 -51.477)"></path>
              <path class="road9-media-2" d="M404.554,332.4S387.8,352.792,385.6,358.377" transform="translate(-59.746 -51.477)"></path>
              <path class="road9-media-2" d="M446.654,332.4s-24.2,17.515-33.254,25.977" transform="translate(-64.023 -51.477)"></path>
              <path class="road9-media-2" d="M507.623,332.4s-47.131,16.838-58.723,25.977" transform="translate(-69.485 -51.477)"></path>
              <path class="road9-media-2" d="M568.792,345.8s-54.238,8.969-63.292,14.638" transform="translate(-78.192 -53.539)"></path>
              <path class="road9-media-2" d="M288.785,305.015H525.031s1.777-31.138,29.869-31.138V252.3s21.831-.592,21.831-22.762v.338c0-22.169-21.831-22.762-21.831-22.762V185.538c-28.092,0-29.869-31.138-29.869-31.138H52.2s-1.777,31.138-29.869,31.138v21.577S.5,207.708.5,229.877v-.338C.5,251.708,22.331,252.3,22.331,252.3v21.577c28.092,0,29.869,31.138,29.869,31.138H288.785Z" transform="translate(-0.5 -24.092)"></path>
              <path class="road9-media-2" d="M62.392,296.862a55.856,55.856,0,0,0-3.808-10.069c-5.331-10.408-13.792-17.262-24.369-19.885V244.231l-9.731-.085a16.8,16.8,0,0,1-6.938-2.115c-2.454-1.438-5.162-3.892-5.246-10.492.085-6.854,3.046-9.308,5.669-10.746a16.975,16.975,0,0,1,6.431-1.862l9.731-.254V196.254c10.577-2.623,19.038-9.392,24.369-19.885A55.857,55.857,0,0,0,62.308,166.3H518.385a55.864,55.864,0,0,0,3.808,10.069c5.331,10.408,13.792,17.262,24.369,19.885v22.677l9.731.085a16.8,16.8,0,0,1,6.938,2.115c2.454,1.438,5.161,3.892,5.246,10.492-.085,6.854-3.046,9.308-5.669,10.746a16.975,16.975,0,0,1-6.431,1.862l-9.731.254v22.423c-10.577,2.623-19.038,9.392-24.369,19.885a55.864,55.864,0,0,0-3.808,10.069H62.392Z" transform="translate(-2.315 -25.923)"></path>
              <path class="road9-media-2" d="M101.6,147.438V131.277c7.615-1.862,13.708-6.769,17.515-14.3a33.739,33.739,0,0,0,2.708-7.277H486.431a38.9,38.9,0,0,0,2.708,7.277c3.808,7.531,9.9,12.438,17.515,14.3v16.331" transform="translate(-16.054 -17.215)"></path>
              <line class="road9-media-2" x1="72.769" transform="translate(104.923 111.777)"></line>
              <line class="road9-media-2" x1="77" transform="translate(100.692 119.815)"></line>
              <line class="road9-media-2" x1="68.538" transform="translate(109.154 103.738)"></line>
              <line class="road9-media-2" x2="72.769" transform="translate(398.538 111.777)"></line>
              <line class="road9-media-2" x2="77" transform="translate(398.538 119.815)"></line>
              <line class="road9-media-2" x2="68.538" transform="translate(398.538 103.738)"></line>
              <path class="road9-media-2" d="M168.1,97.515a193.2,193.2,0,0,1,292.6,0" transform="translate(-26.285 -5.031)"></path>
              <path class="road9-media-2" d="M146.1,92.885A210.181,210.181,0,0,1,298.831,13.177v-.338a12.438,12.438,0,0,1,24.877,0v.338A210.044,210.044,0,0,1,476.438,92.885" transform="translate(-22.9 -0.4)"></path>
              <path class="road9-media-2" d="M340.8,30.5V97.515h0" transform="translate(-52.854 -5.031)"></path>
              <path class="road9-media-2" d="M318.7,31.6l18.615,65.915h0l.085.085h0v.085h0" transform="translate(-49.454 -5.2)"></path>
              <path class="road9-media-2" d="M294.9,35.2l38.754,62.954h0l.085.085h0" transform="translate(-45.792 -5.754)"></path>
              <path class="road9-media-2" d="M267.7,42.5l61.769,56.777v.085h.085" transform="translate(-41.608 -6.877)"></path>
              <path class="road9-media-2" d="M241.5,53.3l83.938,47.723h.085" transform="translate(-37.577 -8.538)"></path>
              <path class="road9-media-2" d="M214.7,68.6l106.615,34.777h.085" transform="translate(-33.454 -10.892)"></path>
              <path class="road9-media-2" d="M191.4,86.3l126.331,19.8h.085" transform="translate(-29.869 -13.615)"></path>
              <path class="road9-media-2" d="M359.4,31.5,340.785,97.246l-.085.254v.085h0v.085h0" transform="translate(-52.839 -5.185)"></path>
              <path class="road9-media-2" d="M379.538,35.1,340.785,98.054v.085H340.7v.085h0" transform="translate(-52.839 -5.738)"></path>
              <path class="road9-media-2" d="M402.638,42.4,340.785,99.262h0v.085H340.7" transform="translate(-52.839 -6.862)"></path>
              <path class="road9-media-2" d="M424.977,53.2l-84.192,47.808H340.7" transform="translate(-52.839 -8.523)"></path>
              <path class="road9-media-2" d="M447.738,68.5,340.785,103.362H340.7" transform="translate(-52.839 -10.877)"></path>
              <path class="road9-media-2" d="M467.454,86.3,340.785,106.1H340.7" transform="translate(-52.839 -13.615)"></path>
            </g>
            <g transform="translate(196.808 101.177)">
              <g>
                <path class="road9-media-1" d="M232.5,139.954l1.608-.085,7.615-19.969h1.692l7.531,19.969,1.608.085v1.269h-5.246v-1.269l1.862-.169-1.777-4.823h-9.646l-1.777,4.823,1.862.169v1.269h-5.246v-1.269Zm5.838-6.515H246.8L242.654,122.1h-.085Z" transform="translate(-232.5 -119.562)"></path>
                <path class="road9-media-1" d="M291.415,119.9a8.324,8.324,0,0,1,5.162,1.438,5.39,5.39,0,0,1,.931,7.108,4.534,4.534,0,0,1-2.538,1.692A5.446,5.446,0,0,1,298.185,132a5.022,5.022,0,0,1,1.185,3.385,5.241,5.241,0,0,1-1.862,4.4,7.645,7.645,0,0,1-4.992,1.523H282.7v-1.269l2.369-.169V121.423l-2.369-.169v-1.269h8.715Zm-4.485,9.562h4.908a5.553,5.553,0,0,0,3.554-1.015,3.666,3.666,0,0,0,1.269-3.046,3.493,3.493,0,0,0-1.354-3.046,6.565,6.565,0,0,0-3.977-1.015h-4.485v8.123Zm0,1.523v8.8H292.6a5.608,5.608,0,0,0,3.723-1.185,3.992,3.992,0,0,0,1.354-3.3,4.081,4.081,0,0,0-1.269-3.131,4.8,4.8,0,0,0-3.554-1.269h-5.923Z" transform="translate(-240.223 -119.562)"></path>
                <path class="road9-media-1" d="M348.862,130.669a11.88,11.88,0,0,1-2.538,7.869,8.353,8.353,0,0,1-6.685,3.046,8.186,8.186,0,0,1-6.6-3.046,11.88,11.88,0,0,1-2.538-7.869v-.254a11.881,11.881,0,0,1,2.538-7.869,8.186,8.186,0,0,1,6.6-3.046,8.352,8.352,0,0,1,6.685,3.046,11.881,11.881,0,0,1,2.538,7.869Zm-1.777-.338a10.741,10.741,0,0,0-2.031-6.769,6.708,6.708,0,0,0-5.5-2.538,6.546,6.546,0,0,0-5.415,2.538,10.552,10.552,0,0,0-1.946,6.769v.338a11.08,11.08,0,0,0,1.946,6.769,6.546,6.546,0,0,0,5.415,2.538,6.708,6.708,0,0,0,5.5-2.538,10.577,10.577,0,0,0,2.031-6.769Z" transform="translate(-247.577 -119.5)"></path>
                <path class="road9-media-1" d="M385.931,119.9v1.269l-2.369.169v13.031a5.367,5.367,0,0,0,1.608,4.231,5.9,5.9,0,0,0,4.231,1.523,6.111,6.111,0,0,0,4.315-1.523,5.415,5.415,0,0,0,1.692-4.231V121.338l-2.369-.169V119.9h6.515v1.269l-2.369.169v13.031a6.482,6.482,0,0,1-2.115,5.331,8.106,8.106,0,0,1-5.585,1.862,7.885,7.885,0,0,1-5.5-1.862,6.71,6.71,0,0,1-2.115-5.331V121.338l-2.369-.169V119.9h6.431Z" transform="translate(-255.115 -119.562)"></path>
                <path class="road9-media-1" d="M446.392,119.9v4.485h-1.523l-.169-3.046h-5.923v18.446l2.369.169v1.269h-6.6v-1.269l2.369-.169V121.338h-5.923l-.085,3.046H429.3V119.9Z" transform="translate(-262.777 -119.562)"></path>
              </g>
            </g>
          </g>
        </svg>
      </div>
    </div>
  </header>
  <main class="inner__main" id="about-main" role="main">
      <!-- what we do section-->
      <section class="section__service scrollify__section" id="about-we-do">
        <div class="section__service--content">
          <div class="section__image section__image--left" data-paroller-factor="0.1" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <img src="<?php echo JURI::base(); ?>images/about/team/main.jpg" alt="What we do">
          </div>
          <div class="brochure brochure__float--right brochure__bg--green shadow__md--left-bottom"  data-paroller-factor="0.17" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <h1 class="brochure__title"><?php echo $atts->about_intro_title ?></h1>
            <div class="brochure__content">
              <p><?php echo $atts->about_intro_text ?></p>
            </div>
          </div>
        </div>
      </section>
      <!-- what we do section end //-->
      <!-- our store-->
      <section class="section__service scrollify__section" id="about-story">
        <div class="section__service--item" data-paroller-factor="-0.2" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
          <img alt="Clock" src="<?php echo JURI::base(); ?>templates/r9/images/furnitures/clock.png">
        </div>
        <div class="section__service--content">
          <div class="section__slider section__slider--right" data-paroller-factor="0.1" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <div class="swiper-container">
              <div class="swiper-wrapper">

                <?php foreach ($atts->about_story as $key => $storyimg):?>
                <div class="swiper-slide">
                  <div class="service__card">
                      <img class="service__card--bg" src="<?php echo $storyimg->img ?>" alt="Our story">
                  </div>
                </div>
                <?php endforeach; ?>
              </div>
              <div class="swiper-pagination bottomnone"></div>
              <div class="swiper-button-prev swiper-button-white bottomnone"></div>
              <div class="swiper-button-next swiper-button-white bottomnone"></div>
            </div>
          </div>
          <div class="brochure brochure__float--left brochure__bg--orange shadow__md--right-bottom align-items-start text-left"  data-paroller-factor="0.17" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <h2 class="brochure__title h1">story</h2>
            <div class="brochure__content">
              <div class="swiper-container">
                <div class="swiper-wrapper">
                  <?php foreach ($atts->about_story as $key => $storytext):?>
                  <div class="swiper-slide">
                    <h5 data-swiper-parallax="-250"><?php echo $storytext->title; ?></h5>
                    <p data-swiper-parallax="-200">
                      <?php echo $storytext->text ?>
                    </p>
                  </div>
                  <?php endforeach; ?>

                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- our store end//-->
      <!-- our culture-->
      <section class="section__service scrollify__section" id="about-culture">
        <div class="section__service--item" data-paroller-factor="-0.2" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
          <img alt="Sax graphic" src="<?php echo JURI::base(); ?>templates/r9/images/furnitures/sax.png">
        </div>

        <div class="section__service--content">
          <div class="section__slider section__slider--left" data-paroller-factor="0.1" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <div class="swiper-container">
              <div class="swiper-wrapper">
                <?php foreach ($atts->about_culture_gallery as $key => $cultureimages): ?>
                <div class="swiper-slide">
                  <div class="service__card"><img class="service__card--bg" src="<?php echo $cultureimages->img ?>" alt="Road9 Media's culture"></div>
                </div>
                <?php endforeach; ?>

              </div>
<!--               <div class="swiper-pagination"></div>
              <div class="swiper-button-prev swiper-button-white"></div>
              <div class="swiper-button-next swiper-button-white"></div> -->
            </div>
          </div>
          <div class="brochure brochure__float--right brochure__bg--cyan shadow__md--left-bottom align-items-start text-left" data-paroller-factor="0.17" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <h2 class="brochure__title"><?php echo $atts->about_culture_title ?></h2>
            <div class="brochure__content">
              <p><?php echo $atts->about_culture_text ?></p>
            </div>

            <a class="brochure__link" href="<?php echo $atts->about_about_culture_link; ?>">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 211.471 60.314">
                <g transform="translate(0 0.7)">
                  <path class="brochure-button-arrow-1" d="M-135.5,8.339V51.976c4.758,0,8.615,3.51,8.615,7.839h193.1c0-4.329,3.857-7.839,8.615-7.839.049,0,.1.006.145.007V8.333c-.049,0-.1.007-.145.007-4.758,0-8.615-3.51-8.615-7.839h-193.1C-126.885,4.829-130.742,8.339-135.5,8.339Z" transform="translate(136 -0.701)"></path>
                  <path class="brochure-button-arrow-2" d="M-139.5,9.644V45.409c4.336,0,7.851,3.2,7.851,7.144H52.315c0-3.945,3.515-5.144,7.851-5.144.045,0,.087.005.132.006V9.638c-.045,0-.087.006-.132.006-4.336,0-7.851-3.2-7.851-7.144H-131.649C-131.649,6.445-135.164,9.644-139.5,9.644Z" transform="translate(145 2.299)"></path>
                  <g transform="translate(1.037 0.3)">
                    <text class="brochure-button-arrow-3" transform="translate(120 34)">
                      <tspan x="-43.127" y="0">JOIN OUR TEAM</tspan>
                    </text>
                    <g transform="translate(1105 1249.356) rotate(180)">
                      <g transform="translate(981.624 1226.352) rotate(180)">
                        <path class="brochure-button-arrow-5" d="M6.141,12.282,0,6.141,6.141,0" transform="translate(54.498 12.282) rotate(180)"></path>
                        <path class="brochure-button-arrow-4" d="M53.743,0H20" transform="translate(0 6.194)"></path>
                      </g>
                    </g>
                  </g>
                </g>
              </svg>
            </a>
          </div>
        </div>
      </section>
      <!--<section class="section__service scrollify__section px-5 about-values-section" data-scrollify-bg="#312723" data-scrollify-bg-type="color">
        <div class="section__service--content">
          <div class="about-values" data-paroller-factor="0.2" data-paroller-factor-sm="0.00002" data-paroller-factor-xs="0.00002" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
             <h3 class="brochure__title px-3 pb-1" >We believe that</h3>
            <?php echo JHtml::_('content.prepare', "{loadposition values, none}");?>
          </div>
        </div>
      </section> -->
  </main>
  <!-- our culture end//-->

  <!-- testimonial sec-->
  <?php if ($atts->about_clients): ?>
  <section class="testimonial scrollify__section" style="background: #f7f4ef">
    <div class="testimonial__container">
      <div class="testimonial__slider">
        <div class="swiper-container">
          <div class="swiper-wrapper">
            <?php foreach ($atts->about_clients as $key => $test): ?>
            <div class="swiper-slide">
              <figure class="testimonial__card">
                <figcaption class="testimonal__info">
                  <img class="testimonial__logo" src="<?php echo $test->img; ?>" alt="<?php echo $test->title ?>" data-swiper-parallax="-100">
                  <p class="testimonial__name" data-swiper-parallax="-150"><?php echo $test->title ?></p>
                  <p class="testimonial__position" data-swiper-parallax="-200"><?php echo $test->subtitle ?></p>
                </figcaption>
                <blockquote class="testimonial__quote" data-swiper-parallax="-250">
                  <p><?php echo $test->text ?></p>
                </blockquote>
                <footer class="testimonial__footer" data-swiper-parallax="-300">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 145.064 31.002">
                    <g transform="translate(145.064 31.002) rotate(180)">
                      <path class="frame-down-2" d="M13.849,11.806C12.23,8.634,7.8,8.7,7.8,8.7a7.286,7.286,0,1,0,.066,14.572H58.192a16.577,16.577,0,0,1,7.633,1.85A11.688,11.688,0,0,1,72.5,35.993h.066A11.6,11.6,0,0,1,79.24,25.122a16.478,16.478,0,0,1,7.633-1.85H137.2A7.286,7.286,0,1,0,137.262,8.7s-4.461-.066-6.047,3.139" transform="translate(0 -5.49)"></path>
                      <path class="frame-down-1" d="M206.648,18.673l5.782-6.08L206.648.5h-.132L200.7,12.593l5.815,6.08Z" transform="translate(-134.05)"></path>
                    </g>
                  </svg>
                </footer>
              </figure>
            </div>
            <?php endforeach; ?>
          </div>
          <div class="swiper-pagination swiper-pagination-black"></div>
          <div class="swiper-button-prev swiper-button-black"></div>
          <div class="swiper-button-next swiper-button-black"></div>
        </div>
      </div>
    </div>
  </section>
  <?php endif; ?>
  <!-- testimonial sec end //-->
  <?php
  $images = json_decode($item->images);
  $logos_path = JPATH_BASE."/images/portfolios/".$images->gallery;
  $logos = JFolder::files($logos_path, $filter = '.', false, false);
  ?>
<!--   <section class="clients clients-about scrollify__section" data-scrollify-bg-type="color" data-scrollify-bg="#f7f4ef">
    <div class="clients__content p-0 m-0">
      <div class="clients__logos">
        <?php foreach ($logos as $key => $logo_img):
          $client = explode(".", $logo_img);
          $client = $client[0];
          if (strpos($client, '-') !== false) {
            $client = explode("-", $client);
            $client = $client[1];
          }
          $client = str_replace("_", " ", $client);
          ?>
          <div class="clients__logo-container">
              <img src="<?php echo JURI::base(); ?>images/portfolios/clients/<?php echo $logo_img ?>" alt="Road9 Media Digital Agency Egypt & Dubai, clients" title="<?php echo $client ?>">
              <div class="client_name"><?php echo $client ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section> -->
