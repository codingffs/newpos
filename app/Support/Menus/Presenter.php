<?php

namespace App\Support\Menus;

abstract class Presenter
{
    public function getOpenTagWrapper()
    {
        return '';
    }

    public function getCloseTagWrapper()
    {
        return '';
    }

    public function getMenuWithoutDropdownWrapper($item)
    {
        return '';
    }

    public function getDividerWrapper()
    {
        return '';
    }

    public function getHeaderWrapper($item)
    {
        return '';
    }

    public function getMenuWithDropDownWrapper($item)
    {
        return '';
    }

    public function getMultiLevelDropdownWrapper($item)
    {
        return '';
    }

    public function getChildMenuItems(MenuItem $item)
    {
        $results = '';
        foreach ($item->getChilds() as $child) {
            if ($child->hidden()) {
                continue;
            }

            if ($child->hasSubMenu()) {
                $results .= $this->getMultiLevelDropdownWrapper($child);
            } elseif ($child->isHeader()) {
                $results .= $this->getHeaderWrapper($child);
            } elseif ($child->isDivider()) {
                $results .= $this->getDividerWrapper();
            } else {
                $results .= $this->getMenuWithoutDropdownWrapper($child);
            }
        }

        return $results;
    }
}
