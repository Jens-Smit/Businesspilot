<?php

namespace Symfony\Config\Ai\Platform;

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class CacheConfig 
{
    private $platform;
    private $service;
    private $cacheKey;
    private $ttl;
    private $_usedProperties = [];

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function platform($value): static
    {
        $this->_usedProperties['platform'] = true;
        $this->platform = $value;

        return $this;
    }

    /**
     * The cache service id as defined under the "cache" configuration key
     * @default 'cache.app'
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function service($value): static
    {
        $this->_usedProperties['service'] = true;
        $this->service = $value;

        return $this;
    }

    /**
     * Key used to store platform results, if not set, the current platform name will be used, the "prompt_cache_key" can be set during platform call to override this value
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function cacheKey($value): static
    {
        $this->_usedProperties['cacheKey'] = true;
        $this->cacheKey = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|int $value
     * @return $this
     */
    public function ttl($value): static
    {
        $this->_usedProperties['ttl'] = true;
        $this->ttl = $value;

        return $this;
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('platform', $config)) {
            $this->_usedProperties['platform'] = true;
            $this->platform = $config['platform'];
            unset($config['platform']);
        }

        if (array_key_exists('service', $config)) {
            $this->_usedProperties['service'] = true;
            $this->service = $config['service'];
            unset($config['service']);
        }

        if (array_key_exists('cache_key', $config)) {
            $this->_usedProperties['cacheKey'] = true;
            $this->cacheKey = $config['cache_key'];
            unset($config['cache_key']);
        }

        if (array_key_exists('ttl', $config)) {
            $this->_usedProperties['ttl'] = true;
            $this->ttl = $config['ttl'];
            unset($config['ttl']);
        }

        if ($config) {
            throw new InvalidConfigurationException(sprintf('The following keys are not supported by "%s": ', __CLASS__).implode(', ', array_keys($config)));
        }
    }

    public function toArray(): array
    {
        $output = [];
        if (isset($this->_usedProperties['platform'])) {
            $output['platform'] = $this->platform;
        }
        if (isset($this->_usedProperties['service'])) {
            $output['service'] = $this->service;
        }
        if (isset($this->_usedProperties['cacheKey'])) {
            $output['cache_key'] = $this->cacheKey;
        }
        if (isset($this->_usedProperties['ttl'])) {
            $output['ttl'] = $this->ttl;
        }

        return $output;
    }

}
