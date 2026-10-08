<?php

namespace Symfony\Config\Ai\MessageStore;

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class RedisConfig 
{
    private $connectionParameters;
    private $client;
    private $endpoint;
    private $indexName;
    private $_usedProperties = [];

    /**
     * see https://github.com/phpredis/phpredis?tab=readme-ov-file#example-1
     * @default null
     * @param ParamConfigurator|mixed $value
     *
     * @return $this
     */
    public function connectionParameters(mixed $value): static
    {
        $this->_usedProperties['connectionParameters'] = true;
        $this->connectionParameters = $value;

        return $this;
    }

    /**
     * a service id of a Redis client
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function client($value): static
    {
        $this->_usedProperties['client'] = true;
        $this->client = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function endpoint($value): static
    {
        $this->_usedProperties['endpoint'] = true;
        $this->endpoint = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function indexName($value): static
    {
        $this->_usedProperties['indexName'] = true;
        $this->indexName = $value;

        return $this;
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('connection_parameters', $config)) {
            $this->_usedProperties['connectionParameters'] = true;
            $this->connectionParameters = $config['connection_parameters'];
            unset($config['connection_parameters']);
        }

        if (array_key_exists('client', $config)) {
            $this->_usedProperties['client'] = true;
            $this->client = $config['client'];
            unset($config['client']);
        }

        if (array_key_exists('endpoint', $config)) {
            $this->_usedProperties['endpoint'] = true;
            $this->endpoint = $config['endpoint'];
            unset($config['endpoint']);
        }

        if (array_key_exists('index_name', $config)) {
            $this->_usedProperties['indexName'] = true;
            $this->indexName = $config['index_name'];
            unset($config['index_name']);
        }

        if ($config) {
            throw new InvalidConfigurationException(sprintf('The following keys are not supported by "%s": ', __CLASS__).implode(', ', array_keys($config)));
        }
    }

    public function toArray(): array
    {
        $output = [];
        if (isset($this->_usedProperties['connectionParameters'])) {
            $output['connection_parameters'] = $this->connectionParameters;
        }
        if (isset($this->_usedProperties['client'])) {
            $output['client'] = $this->client;
        }
        if (isset($this->_usedProperties['endpoint'])) {
            $output['endpoint'] = $this->endpoint;
        }
        if (isset($this->_usedProperties['indexName'])) {
            $output['index_name'] = $this->indexName;
        }

        return $output;
    }

}
