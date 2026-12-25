<?php

namespace Dashifen\WP\Plugins\MU;

use Dashifen\WPHandler\Handlers\HandlerException;
use Dashifen\WP\Plugins\MU\MUPluginLoader\Loader;

(function () {
  try {
    if (!defined('WP_INSTALLING') || !WP_INSTALLING) {
      $loader = new Loader();
      $loader->initialize();
      $loader->loadPlugins();
    }
  } catch (HandlerException $e) {
    Loader::catcher($e);
  }
})();
