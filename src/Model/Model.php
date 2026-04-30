<?php

declare(strict_types=1);

namespace TikTok\BusinessApi\Model;

use ArrayAccess;
use JsonSerializable;

class Model implements ArrayAccess, JsonSerializable
{
    protected array $data = [];

    public function __construct(array $data = [])
    {
        $this->data = $data;
    }

    public static function constructFromObject(array|object|null $data, ?self $obj = null): static
    {
        $instance = $obj ?? new static();
        if ($data !== null) {
            foreach ((array)$data as $key => $value) {
                $instance->data[$key] = $value;
            }
        }
        return $instance;
    }

    public function __get(string $name): mixed
    {
        return $this->data[$name] ?? null;
    }

    public function __set(string $name, mixed $value): void
    {
        $this->data[$name] = $value;
    }

    public function toArray(): array
    {
        return $this->data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }

    public function offsetExists(mixed $offset): bool
    {
        return array_key_exists($offset, $this->data);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return $this->data[$offset] ?? null;
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        if ($offset === null) {
            $this->data[] = $value;
            return;
        }
        $this->data[$offset] = $value;
    }

    public function offsetUnset(mixed $offset): void
    {
        unset($this->data[$offset]);
    }
}
