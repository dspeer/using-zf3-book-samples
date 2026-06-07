<?php
namespace Application\View\Helper;

use Shared\View\Helper\Menu as SharedMenu;

/**
 * This view helper class displays a menu bar with i18n translation and icon support.
 */
class Menu extends SharedMenu
{
    /**
     * Renders the menu without float support (simpler layout for i18n demo).
     * @return string HTML code of the menu.
     */
    public function render()
    {
        if (count($this->items) == 0)
            return '';

        $result = '<nav class="navbar navbar-default" role="navigation">';
        $result .= '<div class="navbar-header">';
        $result .= '<button type="button" class="navbar-toggle" data-toggle="collapse"';
        $result .= 'data-target=".navbar-ex1-collapse">';
        $result .= '<span class="sr-only">Toggle navigation</span>';
        $result .= '<span class="icon-bar"></span>';
        $result .= '<span class="icon-bar"></span>';
        $result .= '<span class="icon-bar"></span>';
        $result .= '</button>';
        $result .= '</div>';

        $result .= '<div class="collapse navbar-collapse navbar-ex1-collapse">';
        $result .= '<ul class="nav navbar-nav">';

        foreach ($this->items as $item) {
            $result .= $this->renderItem($item);
        }

        $result .= '</ul>';
        $result .= '</div>';
        $result .= '</nav>';

        return $result;
    }

    /**
     * Renders an item with translation and icon support.
     * @param array $item The menu item info.
     * @return string HTML code of the item.
     */
    protected function renderItem($item)
    {
        $escapeHtml = $this->getView()->plugin('escapeHtml');
        $translate = $this->getView()->plugin('translate');

        $id = isset($item['id']) ? $item['id'] : '';
        $isActive = ($id == $this->activeItemId);
        $label = isset($item['label']) ? $translate($item['label']) : '';
        $icon = isset($item['icon']) ? $item['icon'] : '';

        $result = '';

        if (isset($item['dropdown'])) {

            $dropdownItems = $item['dropdown'];

            $result .= '<li class="dropdown ' . ($isActive ? 'active' : '') . '">';
            $result .= '<a href="#" class="dropdown-toggle" data-toggle="dropdown">';
            if ($icon) {
                $result .= '<span class="glyphicon ' . $icon . '" aria-hidden="true"></span> ';
            }
            $result .= $escapeHtml($label) . ' <b class="caret"></b>';
            $result .= '</a>';

            $result .= '<ul class="dropdown-menu">';
            foreach ($dropdownItems as $item) {
                $link = isset($item['link']) ? $item['link'] : '#';
                $label = isset($item['label']) ? $translate($item['label']) : '';
                $icon = isset($item['icon']) ? $item['icon'] : '';

                $result .= '<li>';
                $result .= '<a href="' . $escapeHtml($link) . '">';
                if ($icon) {
                    $result .= '<span class="glyphicon ' . $icon . '" aria-hidden="true"></span> ';
                }
                $result .= $escapeHtml($label) . '</a>';
                $result .= '</li>';
            }
            $result .= '</ul>';
            $result .= '</li>';

        } else {
            $link = isset($item['link']) ? $item['link'] : '#';

            $result .= $isActive ? '<li class="active">' : '<li>';

            $result .= '<a href="' . $escapeHtml($link) . '">';
            if ($icon) {
                $result .= '<span class="glyphicon ' . $icon . '" aria-hidden="true"></span> ';
            }
            $result .= $escapeHtml($label) . '</a>';
            $result .= '</li>';
        }

        return $result;
    }
}
