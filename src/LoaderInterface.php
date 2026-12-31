<?php

namespace Dashifen\WP\Plugins\MU\MUPluginLoader;

use Dashifen\WP\Framework\Handlers\Plugins\PluginHandlerInterface;

interface LoaderInterface extends PluginHandlerInterface
{
  /**
   * Identifies and loads MU plugins that are located in sub-folders of the
   * wp-content/mu-plugins folder.  Allows WP Core to load any MU plugins that
   * are constructed in the typical way prescribed by WP.  Returns itself to
   * allow for method chaining.
   *
   * @return static
   */
  public function loadPlugins(): static;
}
