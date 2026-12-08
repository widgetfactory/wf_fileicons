<?php
/**
 * @package     Joomla.Plugin
 * @subpackage  System.WfFileIcons
 *
 * @copyright   Copyright (c) 2009-2026 Ryan Demmer. All rights reserved
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

use Joomla\CMS\Installer\InstallerAdapter;
use Joomla\CMS\Installer\InstallerScriptInterface;
use Joomla\Database\DatabaseInterface;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

return new class() implements ServiceProviderInterface
{
    public function register(Container $container)
    {
        $container->set(
            InstallerScriptInterface::class,
            new class($container->get(DatabaseInterface::class)) implements InstallerScriptInterface
            {
                private DatabaseInterface $db;

                public function __construct(DatabaseInterface $db)
                {
                    $this->db = $db;
                }

                public function install(InstallerAdapter $parent): bool
                {
                    return true;
                }

                public function update(InstallerAdapter $parent): bool
                {
                    return true;
                }

                public function uninstall(InstallerAdapter $parent): bool
                {
                    return true;
                }

                public function preflight(string $type, InstallerAdapter $parent): bool
                {
                    return true;
                }

                public function postflight(string $type, InstallerAdapter $parent): bool
                {
                    // enabled on first install, so it works without a trip to the plugin manager
                    if ($type !== 'install') {
                        return true;
                    }

                    $query = $this->db->getQuery(true)
                        ->update($this->db->quoteName('#__extensions'))
                        ->set($this->db->quoteName('enabled') . ' = 1')
                        ->where($this->db->quoteName('type') . ' = ' . $this->db->quote('plugin'))
                        ->where($this->db->quoteName('folder') . ' = ' . $this->db->quote('system'))
                        ->where($this->db->quoteName('element') . ' = ' . $this->db->quote('wf_fileicons'));

                    $this->db->setQuery($query)->execute();

                    return true;
                }
            }
        );
    }
};
