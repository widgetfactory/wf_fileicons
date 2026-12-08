<?php
/**
 * @package     Joomla.Plugin
 * @subpackage  System.WfFileIcons
 *
 * @copyright   Copyright (c) 2009-2026 Ryan Demmer. All rights reserved
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\CMS\WebAsset\WebAssetRegistry;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Joomla\Event\DispatcherInterface;
use Joomla\Plugin\System\WfFileIcons\Extension\FileIcons;

return new class() implements ServiceProviderInterface
{
    public function register(Container $container)
    {
        $container->set(
            PluginInterface::class,
            function (Container $container) {
                $plugin = new FileIcons(
                    $container->get(DispatcherInterface::class),
                    (array) PluginHelper::getPlugin('system', 'wf_fileicons')
                );

                $plugin->setApplication(Factory::getApplication());

                $container->get(WebAssetRegistry::class)->addRegistryFile('media/plg_system_wf_fileicons/joomla.asset.json');

                return $plugin;
            }
        );
    }
};
