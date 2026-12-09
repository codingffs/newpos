<?php

namespace App\Support\Menus;

use Closure;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Request;

class MenuItem implements Arrayable
{
    public $url = null;
    public $route = null;
    public $title = null;
    public $name = null;
    public $icon = null;
    public $parent = null;
    public $attributes = [];
    public $active = null;
    public $order = null;

    protected $properties = [];
    protected $childs = [];
    protected $hideWhen = null;

    protected $fillable = [
        'url',
        'route',
        'title',
        'name',
        'icon',
        'parent',
        'attributes',
        'active',
        'order',
        'hideWhen',
    ];

    public function __construct(array $properties = [])
    {
        $this->properties = $properties;
        $this->fill($properties);
    }

    protected static function setIconAttribute(array $properties): array
    {
        $icon = Arr::get($properties, 'attributes.icon');
        if (! is_null($icon)) {
            $properties['icon'] = $icon;
            Arr::forget($properties, 'attributes.icon');
        }

        return $properties;
    }

    public static function make(array $properties): static
    {
        return new static(self::setIconAttribute($properties));
    }

    public function fill(array $attributes): void
    {
        foreach ($attributes as $key => $value) {
            if (in_array($key, $this->fillable, true)) {
                $this->{$key} = $value;
            }
        }
    }

    public function child(array $attributes): static
    {
        $this->childs[] = static::make($attributes);

        return $this;
    }

    public function dropdown($title, Closure $callback, $order = 0, array $attributes = []): static
    {
        $properties = compact('title', 'order', 'attributes');

        if (func_num_args() === 3) {
            $arguments = func_get_args();
            $title = Arr::get($arguments, 0);
            $attributes = Arr::get($arguments, 2);
            $properties = compact('title', 'attributes');
        }

        $child = static::make($properties);
        call_user_func($callback, $child);
        $this->childs[] = $child;

        return $child;
    }

    public function route($route, $title, $parameters = [], $order = 0, $attributes = []): static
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

        return $this->add(compact('route', 'title', 'order', 'attributes'));
    }

    public function url($url, $title, $order = 0, $attributes = []): static
    {
        if (func_num_args() === 3) {
            $arguments = func_get_args();

            return $this->add([
                'url' => Arr::get($arguments, 0),
                'title' => Arr::get($arguments, 1),
                'attributes' => Arr::get($arguments, 2),
            ]);
        }

        return $this->add(compact('url', 'title', 'order', 'attributes'));
    }

    public function add(array $properties): static
    {
        $item = static::make($properties);
        $this->childs[] = $item;

        return $item;
    }

    public function addDivider($order = null): static
    {
        $item = static::make(['name' => 'divider', 'order' => $order]);
        $this->childs[] = $item;

        return $item;
    }

    public function divider($order = null): static
    {
        return $this->addDivider($order);
    }

    public function addHeader($title): static
    {
        $item = static::make(['name' => 'header', 'title' => $title]);
        $this->childs[] = $item;

        return $item;
    }

    public function header($title): static
    {
        return $this->addHeader($title);
    }

    public function getChilds(): array
    {
        if (config('menus.ordering')) {
            return collect($this->childs)->sortBy('order')->all();
        }

        return $this->childs;
    }

    public function getUrl(): string
    {
        if ($this->route !== null) {
            return route($this->route[0], $this->route[1]);
        }

        if (empty($this->url)) {
            return url('/#');
        }

        return url($this->url);
    }

    public function getRequest(): string
    {
        return ltrim(str_replace(url('/'), '', $this->getUrl()), '/');
    }

    public function getIcon($default = null)
    {
        if ($this->icon !== null && $this->icon !== '') {
            return '<i class="' . $this->icon . '"></i>';
        }
        if ($default === null) {
            return $default;
        }

        return '<i class="' . $default . '"></i>';
    }

    public function getProperties(): array
    {
        return $this->properties;
    }

    public function getAttributes(): string
    {
        $attributes = is_array($this->attributes) ? $this->attributes : [];
        Arr::forget($attributes, ['active', 'inactive', 'icon']);

        $html = [];
        foreach ($attributes as $key => $value) {
            if (is_numeric($key)) {
                $element = e($value);
            } elseif (is_bool($value)) {
                $element = $value ? $key . '="' . e($key) . '"' : null;
            } elseif (! is_null($value)) {
                $element = $key . '="' . e($value) . '"';
            } else {
                $element = null;
            }

            if (! is_null($element)) {
                $html[] = $element;
            }
        }

        return count($html) > 0 ? ' ' . implode(' ', $html) : '';
    }

    public function isDivider(): bool
    {
        return $this->is('divider');
    }

    public function isHeader(): bool
    {
        return $this->is('header');
    }

    public function is($name): bool
    {
        return $this->name == $name;
    }

    public function hasSubMenu(): bool
    {
        return ! empty($this->childs);
    }

    public function hasChilds(): bool
    {
        return $this->hasSubMenu();
    }

    public function hasActiveOnChild(): bool
    {
        if ($this->inactive()) {
            return false;
        }

        return $this->hasChilds() ? $this->getActiveStateFromChilds() : false;
    }

    public function getActiveStateFromChilds(): bool
    {
        foreach ($this->getChilds() as $child) {
            if ($child->inactive()) {
                continue;
            }
            if ($child->hasChilds()) {
                if ($child->getActiveStateFromChilds()) {
                    return true;
                }
            } elseif ($child->isActive()) {
                return true;
            } elseif ($child->hasRoute() && $child->getActiveStateFromRoute()) {
                return true;
            } elseif ($child->getActiveStateFromUrl()) {
                return true;
            }
        }

        return false;
    }

    public function inactive(): bool
    {
        $inactive = $this->getInactiveAttribute();

        if (is_bool($inactive)) {
            return $inactive;
        }

        if ($inactive instanceof Closure) {
            return (bool) call_user_func($inactive);
        }

        return false;
    }

    public function getActiveAttribute()
    {
        return Arr::get($this->attributes ?? [], 'active');
    }

    public function getInactiveAttribute()
    {
        return Arr::get($this->attributes ?? [], 'inactive');
    }

    public function isActive(): bool
    {
        if ($this->inactive()) {
            return false;
        }

        $active = $this->getActiveAttribute();

        if (is_bool($active)) {
            return $active;
        }

        if ($active instanceof Closure) {
            return (bool) call_user_func($active);
        }

        if ($this->hasRoute()) {
            return $this->getActiveStateFromRoute();
        }

        return $this->getActiveStateFromUrl();
    }

    protected function hasRoute(): bool
    {
        return ! empty($this->route);
    }

    protected function getActiveStateFromRoute(): bool
    {
        return Request::is(str_replace(url('/') . '/', '', $this->getUrl()));
    }

    protected function getActiveStateFromUrl(): bool
    {
        return Request::is((string) $this->url);
    }

    public function order($order): static
    {
        $this->order = $order;

        return $this;
    }

    public function hideWhen(Closure $callback): static
    {
        $this->hideWhen = $callback;

        return $this;
    }

    public function hidden(): bool
    {
        if (is_null($this->hideWhen)) {
            return false;
        }

        return call_user_func($this->hideWhen) == true;
    }

    public function toArray(): array
    {
        return $this->getProperties();
    }
}
