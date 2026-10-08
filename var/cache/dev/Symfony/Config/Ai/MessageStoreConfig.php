<?php

namespace Symfony\Config\Ai;

require_once __DIR__.\DIRECTORY_SEPARATOR.'MessageStore'.\DIRECTORY_SEPARATOR.'CacheConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'MessageStore'.\DIRECTORY_SEPARATOR.'CloudflareConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'MessageStore'.\DIRECTORY_SEPARATOR.'DoctrineConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'MessageStore'.\DIRECTORY_SEPARATOR.'MeilisearchConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'MessageStore'.\DIRECTORY_SEPARATOR.'MemoryConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'MessageStore'.\DIRECTORY_SEPARATOR.'MongodbConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'MessageStore'.\DIRECTORY_SEPARATOR.'PogocacheConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'MessageStore'.\DIRECTORY_SEPARATOR.'RedisConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'MessageStore'.\DIRECTORY_SEPARATOR.'SessionConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'MessageStore'.\DIRECTORY_SEPARATOR.'SurrealdbConfig.php';

use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class MessageStoreConfig 
{
    private $cache;
    private $cloudflare;
    private $doctrine;
    private $meilisearch;
    private $memory;
    private $mongodb;
    private $pogocache;
    private $redis;
    private $session;
    private $surrealdb;
    private $_usedProperties = [];

    public function cache(string $name, array $value = []): \Symfony\Config\Ai\MessageStore\CacheConfig
    {
        if (!isset($this->cache[$name])) {
            $this->_usedProperties['cache'] = true;
            $this->cache[$name] = new \Symfony\Config\Ai\MessageStore\CacheConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "cache()" has already been initialized. You cannot pass values the second time you call cache().');
        }

        return $this->cache[$name];
    }

    public function cloudflare(string $name, array $value = []): \Symfony\Config\Ai\MessageStore\CloudflareConfig
    {
        if (!isset($this->cloudflare[$name])) {
            $this->_usedProperties['cloudflare'] = true;
            $this->cloudflare[$name] = new \Symfony\Config\Ai\MessageStore\CloudflareConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "cloudflare()" has already been initialized. You cannot pass values the second time you call cloudflare().');
        }

        return $this->cloudflare[$name];
    }

    public function doctrine(array $value = []): \Symfony\Config\Ai\MessageStore\DoctrineConfig
    {
        if (null === $this->doctrine) {
            $this->_usedProperties['doctrine'] = true;
            $this->doctrine = new \Symfony\Config\Ai\MessageStore\DoctrineConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "doctrine()" has already been initialized. You cannot pass values the second time you call doctrine().');
        }

        return $this->doctrine;
    }

    public function meilisearch(string $name, array $value = []): \Symfony\Config\Ai\MessageStore\MeilisearchConfig
    {
        if (!isset($this->meilisearch[$name])) {
            $this->_usedProperties['meilisearch'] = true;
            $this->meilisearch[$name] = new \Symfony\Config\Ai\MessageStore\MeilisearchConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "meilisearch()" has already been initialized. You cannot pass values the second time you call meilisearch().');
        }

        return $this->meilisearch[$name];
    }

    public function memory(string $name, array $value = []): \Symfony\Config\Ai\MessageStore\MemoryConfig
    {
        if (!isset($this->memory[$name])) {
            $this->_usedProperties['memory'] = true;
            $this->memory[$name] = new \Symfony\Config\Ai\MessageStore\MemoryConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "memory()" has already been initialized. You cannot pass values the second time you call memory().');
        }

        return $this->memory[$name];
    }

    public function mongodb(string $name, array $value = []): \Symfony\Config\Ai\MessageStore\MongodbConfig
    {
        if (!isset($this->mongodb[$name])) {
            $this->_usedProperties['mongodb'] = true;
            $this->mongodb[$name] = new \Symfony\Config\Ai\MessageStore\MongodbConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "mongodb()" has already been initialized. You cannot pass values the second time you call mongodb().');
        }

        return $this->mongodb[$name];
    }

    public function pogocache(string $name, array $value = []): \Symfony\Config\Ai\MessageStore\PogocacheConfig
    {
        if (!isset($this->pogocache[$name])) {
            $this->_usedProperties['pogocache'] = true;
            $this->pogocache[$name] = new \Symfony\Config\Ai\MessageStore\PogocacheConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "pogocache()" has already been initialized. You cannot pass values the second time you call pogocache().');
        }

        return $this->pogocache[$name];
    }

    public function redis(string $name, array $value = []): \Symfony\Config\Ai\MessageStore\RedisConfig
    {
        if (!isset($this->redis[$name])) {
            $this->_usedProperties['redis'] = true;
            $this->redis[$name] = new \Symfony\Config\Ai\MessageStore\RedisConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "redis()" has already been initialized. You cannot pass values the second time you call redis().');
        }

        return $this->redis[$name];
    }

    public function session(string $name, array $value = []): \Symfony\Config\Ai\MessageStore\SessionConfig
    {
        if (!isset($this->session[$name])) {
            $this->_usedProperties['session'] = true;
            $this->session[$name] = new \Symfony\Config\Ai\MessageStore\SessionConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "session()" has already been initialized. You cannot pass values the second time you call session().');
        }

        return $this->session[$name];
    }

    public function surrealdb(string $name, array $value = []): \Symfony\Config\Ai\MessageStore\SurrealdbConfig
    {
        if (!isset($this->surrealdb[$name])) {
            $this->_usedProperties['surrealdb'] = true;
            $this->surrealdb[$name] = new \Symfony\Config\Ai\MessageStore\SurrealdbConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "surrealdb()" has already been initialized. You cannot pass values the second time you call surrealdb().');
        }

        return $this->surrealdb[$name];
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('cache', $config)) {
            $this->_usedProperties['cache'] = true;
            $this->cache = array_map(fn ($v) => new \Symfony\Config\Ai\MessageStore\CacheConfig($v), $config['cache']);
            unset($config['cache']);
        }

        if (array_key_exists('cloudflare', $config)) {
            $this->_usedProperties['cloudflare'] = true;
            $this->cloudflare = array_map(fn ($v) => new \Symfony\Config\Ai\MessageStore\CloudflareConfig($v), $config['cloudflare']);
            unset($config['cloudflare']);
        }

        if (array_key_exists('doctrine', $config)) {
            $this->_usedProperties['doctrine'] = true;
            $this->doctrine = new \Symfony\Config\Ai\MessageStore\DoctrineConfig($config['doctrine']);
            unset($config['doctrine']);
        }

        if (array_key_exists('meilisearch', $config)) {
            $this->_usedProperties['meilisearch'] = true;
            $this->meilisearch = array_map(fn ($v) => new \Symfony\Config\Ai\MessageStore\MeilisearchConfig($v), $config['meilisearch']);
            unset($config['meilisearch']);
        }

        if (array_key_exists('memory', $config)) {
            $this->_usedProperties['memory'] = true;
            $this->memory = array_map(fn ($v) => new \Symfony\Config\Ai\MessageStore\MemoryConfig($v), $config['memory']);
            unset($config['memory']);
        }

        if (array_key_exists('mongodb', $config)) {
            $this->_usedProperties['mongodb'] = true;
            $this->mongodb = array_map(fn ($v) => new \Symfony\Config\Ai\MessageStore\MongodbConfig($v), $config['mongodb']);
            unset($config['mongodb']);
        }

        if (array_key_exists('pogocache', $config)) {
            $this->_usedProperties['pogocache'] = true;
            $this->pogocache = array_map(fn ($v) => new \Symfony\Config\Ai\MessageStore\PogocacheConfig($v), $config['pogocache']);
            unset($config['pogocache']);
        }

        if (array_key_exists('redis', $config)) {
            $this->_usedProperties['redis'] = true;
            $this->redis = array_map(fn ($v) => new \Symfony\Config\Ai\MessageStore\RedisConfig($v), $config['redis']);
            unset($config['redis']);
        }

        if (array_key_exists('session', $config)) {
            $this->_usedProperties['session'] = true;
            $this->session = array_map(fn ($v) => new \Symfony\Config\Ai\MessageStore\SessionConfig($v), $config['session']);
            unset($config['session']);
        }

        if (array_key_exists('surrealdb', $config)) {
            $this->_usedProperties['surrealdb'] = true;
            $this->surrealdb = array_map(fn ($v) => new \Symfony\Config\Ai\MessageStore\SurrealdbConfig($v), $config['surrealdb']);
            unset($config['surrealdb']);
        }

        if ($config) {
            throw new InvalidConfigurationException(sprintf('The following keys are not supported by "%s": ', __CLASS__).implode(', ', array_keys($config)));
        }
    }

    public function toArray(): array
    {
        $output = [];
        if (isset($this->_usedProperties['cache'])) {
            $output['cache'] = array_map(fn ($v) => $v->toArray(), $this->cache);
        }
        if (isset($this->_usedProperties['cloudflare'])) {
            $output['cloudflare'] = array_map(fn ($v) => $v->toArray(), $this->cloudflare);
        }
        if (isset($this->_usedProperties['doctrine'])) {
            $output['doctrine'] = $this->doctrine->toArray();
        }
        if (isset($this->_usedProperties['meilisearch'])) {
            $output['meilisearch'] = array_map(fn ($v) => $v->toArray(), $this->meilisearch);
        }
        if (isset($this->_usedProperties['memory'])) {
            $output['memory'] = array_map(fn ($v) => $v->toArray(), $this->memory);
        }
        if (isset($this->_usedProperties['mongodb'])) {
            $output['mongodb'] = array_map(fn ($v) => $v->toArray(), $this->mongodb);
        }
        if (isset($this->_usedProperties['pogocache'])) {
            $output['pogocache'] = array_map(fn ($v) => $v->toArray(), $this->pogocache);
        }
        if (isset($this->_usedProperties['redis'])) {
            $output['redis'] = array_map(fn ($v) => $v->toArray(), $this->redis);
        }
        if (isset($this->_usedProperties['session'])) {
            $output['session'] = array_map(fn ($v) => $v->toArray(), $this->session);
        }
        if (isset($this->_usedProperties['surrealdb'])) {
            $output['surrealdb'] = array_map(fn ($v) => $v->toArray(), $this->surrealdb);
        }

        return $output;
    }

}
