<?php

namespace Dashifen\WP\Plugins\MU;

use Dashifen\WP\Plugins\MU\MUPluginLoader\Loader;
use Dashifen\WP\Framework\Handlers\HandlerException;

(function () {
  try {
    if (!defined('WP_INSTALLING') || !WP_INSTALLING) {
      
      // note: this is technically not the main plugin file; that honor lies
      // in the hands of the mu-plugin-loader-loader.php file.  we'll make sure
      // to specify it here or our plugin handler will complain.
      
      new Loader('mu-plugin-loader-loader.php')
        ->loadPlugins()
        ->initialize();
    }
  } catch (HandlerException $e) {
    Loader::catcher($e);
  }
})();
