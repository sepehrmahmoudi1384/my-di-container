<?php

class Container
{
    private array $table = [];
    private array $path = [];

    public function register(string $class)
    {
        $ref = new ReflectionClass($class);

        $construct = $ref->getConstructor();
        if ($construct == null) {
            $this->table[$class] = [];
            return;
        }

        $params = $construct->getParameters();
        $this->table[$class] = [];
        foreach ($params as $param) {
            $this->table[$class][] = $param->getType()->getName();
        }
    }

    public function create(string $class)
    {
        if (in_array($class, $this->path)) {
            echo "<b style='color: blue;'>Error: circular dependency detected!</b>";
            exit;
        }

        $deps = [];
        $this->path[] = $class;

        foreach ($this->table[$class] as $dep) {
            $deps[] = $this->create($dep);
        }

        if(count($deps) === 0){
            $this->path = [];
        }

        return new $class(...$deps);
    }
}
