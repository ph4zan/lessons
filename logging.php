<?php

interface StorageInterface
{
    function write(string $key, mixed $value);

    function read(string $key);

    function delete(string $key);
}

abstract class BaseStorage implements StorageInterface
{
    public function logAction(string $action)
    {
        echo "Вызвано действие: " . $action . " " . date("Y:m:d H:i:s") . "\n";
    }
    public function write($key, $value)
    {
        $this->logAction("write");
        $this->doWrite($key, $value);
    }

    public function read($key)
    {
        $this->logAction("read");
        return $this->doRead($key);
    }

    public function delete($key)
    {
        $this->logAction("delete");
        return $this->doDelete($key);
    }

    abstract protected function doWrite($key, $value);
    abstract protected function doRead($key);
    abstract protected function doDelete($key);
}

class FileStorage extends BaseStorage
{
    protected function doWrite($key, $value)
    {
        $lines = explode("\n", file_get_contents('data.txt'));
        $new = [];
        foreach ($lines as $line) {
            if ($line === '') continue;
            [$new_key, $new_val] = explode(" - ", $line);

            if ($key !== $new_key) {
                $new[] = $new_key . " - " . $new_val;
            }
        }
        $new[]= $key . ' - ' . $value;
        file_put_contents('data.txt', implode("\n", $new));
    }

    protected function doRead($key)
    {
        $lines = explode("\n", file_get_contents('data.txt'));
        foreach ($lines as $line) {
            $arr_key = explode(" - ", $line)[0];
            if ($key == $arr_key) {
                return explode(" - ", $line)[1];
            }
        }
        return null;
    }

    protected function doDelete($key)
    {
        $lines = explode("\n", file_get_contents('data.txt'));
        $new = [];
        foreach ($lines as $line) {
            if ($line === '') continue;
            [$new_key, $new_val] = explode(" - ", $line);

            if ($key !== $new_key) {
                $new[] = $new_key . " - " . $new_val;
            }
        }

        file_put_contents('data.txt', implode("\n", $new));

        return true;
    }
}

class CacheManager
{
    private StorageInterface $storage;
    public function __construct(StorageInterface $storage)
    {
        $this->storage = $storage;
    }

    public function set($key, $value)
    {
        $this->storage->write($key, $value);
    }

    public function get($key)
    {
        return $this->storage->read($key);
    }

    public function delete($key)
    {
        return $this->storage->delete($key);
    }
}

$storage = new FileStorage();
$cache = new CacheManager($storage);

$cache->set("user2", "alex");
$cache->set("user1", "ivan");
var_dump($cache->delete("user1"));

echo $cache->get("user1");
echo $cache->get("user2");
