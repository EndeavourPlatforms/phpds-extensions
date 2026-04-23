<?php

namespace Endeavour\DsExtensions;

use Ds\Seq;
use Traversable;


/**
 * @method void allocate(int $capacity)
 * @method void apply(callable $callback)
 * @method int capacity()
 * @method void clear()
 * @method bool contains(...$values)
 * @method mixed find($value)
 * @method mixed first()
 * @method mixed get(int $index)
 * @method Traversable getIterator()
 * @method void insert(int $index, ...$values)
 * @method string join(?string $glue = null)
 * @method mixed last()
 * @method mixed pop()
 * @method mixed push(...$values)
 * @method mixed reduce(callable $callback, $initial = null)
 * @method mixed remove(int $index)
 * @method void reverse()
 * @method void rotate(int $rotations)
 * @method void set(int $index, $value)
 * @method mixed shift()
 * @method void sort(?callable $comparator = null)
 * @method float sum()
 * @method void unshift($values)
 * @method int count()
 * @method bool isEmpty()
 * @method array toArray()
 * @method mixed jsonSerializable()
 */
trait SeqTrait {
    private Seq $seq;

    public function __call($name, $arguments)
    {
        if (!method_exists($this->seq, $name)) {
            throw new \Exception('method does not exist');
        }

        return $this->seq->{$name}(...$arguments);
    }

    public function getSeq(): Seq
    {
        return $this->seq;
    }

    public function copy(): self
    {
        return new self(...$this->seq->copy());
    }

    public function filter(?callable $callback = null): self
    {
        return new self(...$this->seq->filter($callback));
    }

    public function map(callable $callback): self
    {
        return new self(...$this->seq->map($callback));
    }

    public function merge($values): self
    {
        return new self(...$this->seq->merge($values));
    }

    public function reversed(): self
    {
        return new self(...$this->seq->reversed());
    }

    public function slice(int $index, int $length = null): self
    {
        return new self(...$this->seq->slice($index, $length));
    }

    public function sorted(?callable $comparator = null): self
    {
        return new self(...$this->seq->sorted($comparator));
    }
}