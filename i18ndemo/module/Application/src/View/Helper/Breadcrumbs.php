<?php
namespace Application\View\Helper;

use Shared\View\Helper\Breadcrumbs as SharedBreadcrumbs;

/**
 * This view helper class displays breadcrumbs with i18n translation support.
 */
class Breadcrumbs extends SharedBreadcrumbs
{
    /**
     * Renders an item with translation support.
     * @param string $label
     * @param string $link
     * @param boolean $isActive
     * @return string HTML code of the item.
     */
    protected function renderItem($label, $link, $isActive)
    {
        $escapeHtml = $this->getView()->plugin('escapeHtml');
        $translate = $this->getView()->plugin('translate');

        $label = $translate($label);

        $result = $isActive ? '<li class="active">' : '<li>';

        if (!$isActive)
            $result .= '<a href="' . $escapeHtml($link) . '">' . $escapeHtml($label) . '</a>';
        else
            $result .= $escapeHtml($label);

        $result .= '</li>';

        return $result;
    }
}
