<?php

namespace App\Support\Menus;

use Closure;
use Countable;
use Illuminate\Config\Repository;
use Illuminate\View\Factory;

class Menu implements Countable
{
    protected $menus = [];
    private $config;
    private $views;

    public function __construct(Factory $views, Repository $config)
    {
        $this->views = $views;
        $this->config = $config;
    }

    public function make($name, Closure $callback)
    {
        return $this->create($name, $callback);
    }

    public function create($name, Closure $resolver)
    {
        $builder = new MenuBuilder($name, $this->config);
        $builder->setViewFactory($this->views);
        $this->menus[$name] = $builder;

        return $resolver($builder);
    }

    public function has($name): bool
    {
        return array_key_exists($name, $this->menus);
    }

    public function instance($name)
    {
        return $this->has($name) ? $this->menus[$name] : null;
    }

    public function modify($name, Closure $callback): void
    {
        if ($this->has($name)) {
            $callback($this->menus[$name]);
        }
    }

    public function get($name, $presenter = null, $bindings = [])
    {
        return $this->has($name)
            ? $this->menus[$name]->setBindings($bindings)->render($presenter)
            : null;
    }

    public function render($name, $presenter = null, $bindings = [])
    {
        return $this->get($name, $presenter, $bindings);
    }

    public function all(): array
    {
        return $this->menus;
    }

    public function count(): int
    {
        return count($this->menus);
    }

    public function destroy(): void
    {
        $this->menus = [];
    }
}
