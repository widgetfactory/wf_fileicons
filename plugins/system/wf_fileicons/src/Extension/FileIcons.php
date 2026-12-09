<?php
/**
 * @package     Joomla.Plugin
 * @subpackage  System.WfFileIcons
 *
 * @copyright   Copyright (c) 2009-2026 Ryan Demmer. All rights reserved
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace Joomla\Plugin\System\WfFileIcons\Extension;

use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Uri\Uri;
use Joomla\Event\Event;
use Joomla\Event\SubscriberInterface;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Adds a file type icon to links inserted with the JCE File Manager
 *
 * @since  1.0.0
 */
final class FileIcons extends CMSPlugin implements SubscriberInterface
{
    // classes the File Manager has added to file links, current and legacy
    private const MARKERS = ['wf_file', 'jce_file'];

    public static function getSubscribedEvents(): array
    {
        return [
            'onBeforeCompileHead' => 'onBeforeCompileHead',
            'onWfEditorBeforeSettings' => 'onWfEditorBeforeSettings',
        ];
    }

    public function onBeforeCompileHead(Event $event): void
    {
        $app = $this->getApplication();

        if (!$app->isClient('site')) {
            return;
        }

        $document = $app->getDocument();

        if ($document->getType() !== 'html') {
            return;
        }

        if ($this->params->get('load_assets', 'auto') !== 'always' && !$this->bufferHasFileLinks($document)) {
            return;
        }

        $wa = $document->getWebAssetManager();

        foreach ($this->getAssets() as $name) {
            $wa->useStyle('plg_system_wf_fileicons.' . $name);
        }
    }

    public function onWfEditorBeforeSettings(Event $event): void
    {
        if (!(int) $this->params->get('editor', 1)) {
            return;
        }

        $settings = $event->getArgument('settings');

        $css = array_filter(explode(',', (string) ($settings['content_css'] ?? '')));

        foreach ($this->getAssets() as $name) {
            $file = $name === 'style' ? 'fileicons' : 'fileicons-' . $name;
            $css[] = Uri::root(true) . '/media/plg_system_wf_fileicons/css/' . $file . '.css';
        }

        $settings['content_css'] = implode(',', $css);

        $event->setArgument('settings', $settings);
    }

    private function getAssets(): array
    {
        $assets = ['style'];

        if ($this->params->get('icons', 'all') === 'selected') {
            $assets[] = 'selected';
        }

        $assets[] = $this->params->get('existing_icons', 'keep') === 'replace' ? 'replace' : 'keep';

        if ($this->params->get('colour', 'type') === 'text') {
            $assets[] = 'text';
        }

        return $assets;
    }

    // check the rendered component and module buffers, which includes cached content
    private function bufferHasFileLinks($document): bool
    {
        $buffer = $document->getBuffer();

        if (empty($buffer) || !is_array($buffer)) {
            return false;
        }

        $found = false;

        array_walk_recursive($buffer, function ($value) use (&$found) {
            if ($found || !is_string($value)) {
                return;
            }

            foreach (self::MARKERS as $marker) {
                if (strpos($value, $marker) !== false) {
                    $found = true;
                    return;
                }
            }
        });

        return $found;
    }
}
