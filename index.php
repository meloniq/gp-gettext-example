<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/src/gettext.php';
transtations_init();
require __DIR__ . '/header.php';
?>


<!-- returns translation -->
<p><?php echo __('Hello world!'); ?></p>

<!-- displays translation -->
<p><?php _e('Displayed text'); ?></p>


<?php
require __DIR__ . '/footer.php';
