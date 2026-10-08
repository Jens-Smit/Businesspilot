<?php

namespace Symfony\Config\Ai\Store;

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class Neo4jConfig 
{
    private $endpoint;
    private $username;
    private $password;
    private $database;
    private $vectorIndexName;
    private $nodeName;
    private $vectorField;
    private $dimensions;
    private $distance;
    private $quantization;
    private $httpClient;
    private $_usedProperties = [];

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
    public function username($value): static
    {
        $this->_usedProperties['username'] = true;
        $this->username = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function password($value): static
    {
        $this->_usedProperties['password'] = true;
        $this->password = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function database($value): static
    {
        $this->_usedProperties['database'] = true;
        $this->database = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function vectorIndexName($value): static
    {
        $this->_usedProperties['vectorIndexName'] = true;
        $this->vectorIndexName = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function nodeName($value): static
    {
        $this->_usedProperties['nodeName'] = true;
        $this->nodeName = $value;

        return $this;
    }

    /**
     * @default 'embeddings'
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function vectorField($value): static
    {
        $this->_usedProperties['vectorField'] = true;
        $this->vectorField = $value;

        return $this;
    }

    /**
     * @default 1536
     * @param ParamConfigurator|int $value
     * @return $this
     */
    public function dimensions($value): static
    {
        $this->_usedProperties['dimensions'] = true;
        $this->dimensions = $value;

        return $this;
    }

    /**
     * @default 'cosine'
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function distance($value): static
    {
        $this->_usedProperties['distance'] = true;
        $this->distance = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|bool $value
     * @return $this
     */
    public function quantization($value): static
    {
        $this->_usedProperties['quantization'] = true;
        $this->quantization = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function httpClient($value): static
    {
        $this->_usedProperties['httpClient'] = true;
        $this->httpClient = $value;

        return $this;
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('endpoint', $config)) {
            $this->_usedProperties['endpoint'] = true;
            $this->endpoint = $config['endpoint'];
            unset($config['endpoint']);
        }

        if (array_key_exists('username', $config)) {
            $this->_usedProperties['username'] = true;
            $this->username = $config['username'];
            unset($config['username']);
        }

        if (array_key_exists('password', $config)) {
            $this->_usedProperties['password'] = true;
            $this->password = $config['password'];
            unset($config['password']);
        }

        if (array_key_exists('database', $config)) {
            $this->_usedProperties['database'] = true;
            $this->database = $config['database'];
            unset($config['database']);
        }

        if (array_key_exists('vector_index_name', $config)) {
            $this->_usedProperties['vectorIndexName'] = true;
            $this->vectorIndexName = $config['vector_index_name'];
            unset($config['vector_index_name']);
        }

        if (array_key_exists('node_name', $config)) {
            $this->_usedProperties['nodeName'] = true;
            $this->nodeName = $config['node_name'];
            unset($config['node_name']);
        }

        if (array_key_exists('vector_field', $config)) {
            $this->_usedProperties['vectorField'] = true;
            $this->vectorField = $config['vector_field'];
            unset($config['vector_field']);
        }

        if (array_key_exists('dimensions', $config)) {
            $this->_usedProperties['dimensions'] = true;
            $this->dimensions = $config['dimensions'];
            unset($config['dimensions']);
        }

        if (array_key_exists('distance', $config)) {
            $this->_usedProperties['distance'] = true;
            $this->distance = $config['distance'];
            unset($config['distance']);
        }

        if (array_key_exists('quantization', $config)) {
            $this->_usedProperties['quantization'] = true;
            $this->quantization = $config['quantization'];
            unset($config['quantization']);
        }

        if (array_key_exists('http_client', $config)) {
            $this->_usedProperties['httpClient'] = true;
            $this->httpClient = $config['http_client'];
            unset($config['http_client']);
        }

        if ($config) {
            throw new InvalidConfigurationException(sprintf('The following keys are not supported by "%s": ', __CLASS__).implode(', ', array_keys($config)));
        }
    }

    public function toArray(): array
    {
        $output = [];
        if (isset($this->_usedProperties['endpoint'])) {
            $output['endpoint'] = $this->endpoint;
        }
        if (isset($this->_usedProperties['username'])) {
            $output['username'] = $this->username;
        }
        if (isset($this->_usedProperties['password'])) {
            $output['password'] = $this->password;
        }
        if (isset($this->_usedProperties['database'])) {
            $output['database'] = $this->database;
        }
        if (isset($this->_usedProperties['vectorIndexName'])) {
            $output['vector_index_name'] = $this->vectorIndexName;
        }
        if (isset($this->_usedProperties['nodeName'])) {
            $output['node_name'] = $this->nodeName;
        }
        if (isset($this->_usedProperties['vectorField'])) {
            $output['vector_field'] = $this->vectorField;
        }
        if (isset($this->_usedProperties['dimensions'])) {
            $output['dimensions'] = $this->dimensions;
        }
        if (isset($this->_usedProperties['distance'])) {
            $output['distance'] = $this->distance;
        }
        if (isset($this->_usedProperties['quantization'])) {
            $output['quantization'] = $this->quantization;
        }
        if (isset($this->_usedProperties['httpClient'])) {
            $output['http_client'] = $this->httpClient;
        }

        return $output;
    }

}
