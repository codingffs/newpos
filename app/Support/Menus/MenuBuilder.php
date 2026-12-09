<?php

namespace App\Support\Menus;

use Closure;
use Countable;
use Illuminate\Config\Repository;
use Illuminate\Support\Arr;
use Illuminate\View\Factory as ViewFactory;

class MenuBuilder implements Countable
{
    protected $menu;
    protected $items = [];
    protected $presenter = Presenter::class;
    protected $styles = [];
    protected $prefixUrl;
    protected $view;
    protected $views;
    protected $ordering = false;
    protected $bindings = [];
    private $config;

    public function __construct($menu, Repository $config)
    {
        $this->menu = $menu;
        $this->config = $config;
    }

    public function getName(): string
    {
        return $this->menu;
    }

    public function whereTitle($title, ?callable $callback = null)
    {
        $item = $this->findBy('title', $title);

        if (is_callable($callback)) {
            return call_user_func($callback, $item);
        }

        return $item;
    }

    public function findBy($key, $value)
    {
        return collect($this->items)->first(fn ($item) => $item->{$key} == $value);
    }

    public function setViewFactory(ViewFactory $views): static
    {
        $this->views = $views;

        return $this;
    }

    public function setView($view): static
    {
        $this->view = $view;

        return $this;
    }

    public function setPrefixUrl($prefixUrl): static
    {
        $this->prefixUrl = $prefixUrl;

        return $this;
    }

    public function setStyles(array $styles): void
    {
        $this->styles = $styles;
    }

    public function setPresenter($presenter): void
    {
        $this->presenter = $presenter;
    }

    public function getPresenter()
    {
        return new $this->presenter();
    }

    public function style($name): static
    {
        if ($this->hasStyle($name)) {
            $this->setPresenter($this->getStyle($name));
        }

        return $this;
    }

    public function hasStyle($name): bool
    {
        return is_string($name) && array_key_exists($name, $this->getStyles());
    }

    public function getStyles(): array
    {
        return $this->styles ?: ($this->config->get('menus.styles') ?? []);
    }

    public function getStyle($name)
    {
        $style = $this->getStyles();

        return $style[$name];
    }

    public function setPresenterFromStyle($name): void
    {
        $this->setPresenter($this->getStyle($name));
    }

    public function setBindings(array $bindings): static
    {
        $this->bindings = $bindings;

        return $this;
    }

    public function resolve($key)
    {
        if (is_array($key)) {
            foreach ($key as $k => $v) {
                $key[$k] = $this->resolve($v);
            }
        } elseif (is_string($key)) {
            $matches = [];
            preg_match_all('/{[\s]*?([^\s]+)[\s]*?}/i', $key, $matches, PREG_SET_ORDER);
            foreach ($matches as $match) {
                if (array_key_exists($match[1], $this->bindings)) {
                    $key = preg_replace('/' . preg_quote($match[0], '/') . '/', $this->bindings[$match[1]], $key, 1);
                }
            }
        }

        return $key;
    }

    protected function resolveItems(array &$items): void
    {
        if (empty($this->bindings)) {
            return;
        }

        $resolver = fn ($property) => $this->resolve($property) ?: $property;

        foreach ($items as $item) {
            $item->fill(array_map($resolver, $item->getProperties()));
        }
    }

    public function add(array $attributes = []): MenuItem
    {
        $item = MenuItem::make($attributes);
        $this->items[] = $item;

        return $item;
    }

    public function dropdown($title, Closure $callback, $order = null, array $attributes = []): MenuItem
    {
        $properties = compact('title', 'order', 'attributes');

        if (func_num_args() === 3) {
            $arguments = func_get_args();
            $title = Arr::get($arguments, 0);
            $attributes = Arr::get($arguments, 2);
            $properties = compact('title', 'attributes');
        }

        $item = MenuItem::make($properties);
        call_user_func($callback, $item);
        $this->items[] = $item;

        return $item;
    }

    public function route($route, $title, $parameters = [], $order = null, $attributes = []): MenuItem
    {
        if (func_num_args() === 4) {
            $arguments = func_get_args();

            return $this->add([
                'route' => [Arr::get($arguments, 0), Arr::get($arguments, 2)],
                'title' => Arr::get($arguments, 1),
                'attributes' => Arr::get($arguments, 3),
            ]);
        }

        $route = [$route, $parameters];

        return $this->add(compact('route', 'title', 'parameters', 'attributes', 'order'));
    }

    protected function formatUrl($url): string
    {
        $uri = ! is_null($this->prefixUrl) ? $this->prefixUrl . $url : $url;

        return $uri == '/' ? '/' : ltrim(rtrim((string) $uri, '/'), '/');
    }

    public function url($url, $title, $order = 0, $attributes = []): MenuItem
    {
        if (func_num_args() === 3) {
            $arguments = func_get_args();

            return $this->add([
                'url' => $this->formatUrl(Arr::get($arguments, 0)),
                'title' => Arr::get($arguments, 1),
                'attributes' => Arr::get($arguments, 2),
            ]);
        }

        $url = $this->formatUrl($url);

        return $this->add(compact('url', 'title', 'order', 'attributes'));
    }

    public function addDivider($order = null): static
    {
        $this->items[] = new MenuItem(['name' => 'divider', 'order' => $order]);

        return $this;
    }

    public function addHeader($title, $order = null): static
    {
        $this->items[] = new MenuItem([
            'name' => 'header',
            'title' => $title,
            'order' => $order,
        ]);

        return $this;
    }

    public function header($title): static
    {
        return $this->addHeader($title);
    }

    public function divider(): static
    {
        return $this->addDivider();
    }

    public function count(): int
    {
        return count($this->items);
    }

    public function destroy(): static
    {
        $this->items = [];

        return $this;
    }

    public function render($presenter = null)
    {
        $this->resolveItems($this->items);

        if (! is_null($this->view)) {
            return $this->renderView($presenter);
        }

        if ($this->hasStyle($presenter)) {
            $this->setPresenterFromStyle($presenter);
        } elseif (! is_null($presenter)) {
            $this->setPresenter($presenter);
        }

        return $this->renderMenu();
    }

    public function renderView($presenter = null)
    {
        return $this->views->make($presenter ?: $this->view, [
            'items' => $this->getOrderedItems(),
        ]);
    }

    public function getItems(): array
    {
        return $this->items;
    }

    public function toCollection()
    {
        return collect($this->items);
    }

    public function toArray(): array
    {
        return $this->toCollection()->toArray();
    }

    public function enableOrdering(): static
    {
        $this->ordering = true;

        return $this;
    }

    public function disableOrdering(): static
    {
        $this->ordering = false;

        return $this;
    }

    public function getOrderedItems(): array
    {
        if (config('menus.ordering') || $this->ordering) {
            return $this->toCollection()->sortBy('order')->all();
        }

        return $this->items;
    }

    protected function renderMenu(): string
    {
        $presenter = $this->getPresenter();
        $menu = $presenter->getOpenTagWrapper();

        foreach ($this->getOrderedItems() as $item) {
            if ($item->hidden()) {
                continue;
            }

            if ($item->hasSubMenu()) {
                $menu .= $presenter->getMenuWithDropDownWrapper($item);
            } elseif ($item->isHeader()) {
                $menu .= $presenter->getHeaderWrapper($item);
            } elseif ($item->isDivider()) {
                $menu .= $presenter->getDividerWrapper();
            } else {
                $menu .= $presenter->getMenuWithoutDropdownWrapper($item);
            }
        }

        $menu .= $presenter->getCloseTagWrapper();

        return $menu;
    }
}
