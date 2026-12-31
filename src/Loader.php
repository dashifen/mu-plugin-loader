<?php
/**
 * @noinspection PhpIncludeInspection
 */

namespace Dashifen\WP\Plugins\MU\MUPluginLoader;

use WP_Plugins_List_Table;
use Dashifen\WP\Framework\Handlers\HandlerException;
use Dashifen\WP\Framework\Handlers\Plugins\AbstractMustUsePluginHandler;

class Loader extends AbstractMustUsePluginHandler implements LoaderInterface
{
  private array $plugins {
    get {
      
      // to get the list of plugins, we'll use glob to get a complete list of
      // PHP files in the WPMU dir.  then, we'll use array_filter and the core
      // get_plugin_data function to remove the ones that don't have a plugin
      // header by looking for empty names, which are required.  note:  we also
      // skip the files for this MU plugin, because it's already loaded, or we
      // wouldn't be here.
      
      $isPlugin = fn($file) => !str_contains($file, 'mu-plugin-loader')
        && !empty(get_plugin_data($file, translate: false)['Name']);
      
      return array_filter(glob(WPMU_PLUGIN_DIR . "/**/*.php"), $isPlugin);
    }
  }
  
  /**
   * Identifies and loads MU plugins that are located in sub-folders of the
   * wp-content/mu-plugins folder.  Allows WP Core to load any MU plugins that
   * are constructed in the typical way prescribed by WP.  Returns itself to
   * allow for method chaining.
   *
   * @return static
   */
  public function loadPlugins(): static
  {
    if (!function_exists('get_plugin_data')) {
      require_once ABSPATH . 'wp-admin/includes/plugin.php';
    }
    
    foreach ($this->plugins as $plugin) {
      require_once $plugin;
    }
    
    return $this;
  }
  
  /**
   * Uses addAction and/or addFilter to attach protected methods of this object
   * to the ecosystem of WordPress action and filter hooks.
   *
   * @return void
   * @throws HandlerException
   */
  protected function initialization(): void
  {
    $this->addAction('after_plugin_row_mu-plugin-loader-loader.php', 'showLoadedPlugins');
  }
  
  /**
   * Adds the plugins we load to the MU plugins table of the WP Dashboard.
   *
   * @return void
   */
  protected function showLoadedPlugins(): void
  {
    $table = new WP_Plugins_List_Table();
    foreach ($this->plugins as $plugin) {
      $pluginData = get_plugin_data($plugin, false);
      
      // to help identify the ones that we've loaded instead of any that WP
      // core might have loaded for us, we add an arrow as a prefix to the
      // plugin's name.
      
      $pluginData['Name'] = '➡️ ' . $pluginData['Name'];
      $table->single_row([$plugin, $pluginData]);
    }
  }
}
