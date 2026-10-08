<?php

namespace Symfony\Config\Ai\Store;

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class MilvusConfig 
{
    private $endpoint;
    private $apiKey;
    private $database;
    private $collection;
    private $vectorField;
    private $dimensions;
    private $metricType;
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
    public function apiKey($value): static
    {
        $this->_usedProperties['apiKey'] = true;
        $this->apiKey = $value;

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
    public function collection($value): static
    {
        $this->_usedProperties['collection'] = true;
        $this->collection = $value;

        return $this;
    }

    /**
     * @default '_vectors'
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
     * @default 'COSINE'
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function metricType($value): static
    {
        $this->_usedProperties['metricType'] = true;
        $this->metricType = $value;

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

        if (array_key_exists('api_key', $config)) {
            $this->_usedProperties['apiKey'] = true;
            $this->apiKey = $config['api_key'];
            unset($config['api_key']);
        }

        if (array_key_exists('database', $config)) {
            $this->_usedProperties['database'] = true;
            $this->database = $config['database'];
            unset($config['database']);
        }

        if (array_key_exists('collection', $config)) {
            $this->_usedProperties['collection'] = true;
            $this->collection = $config['collection'];
            unset($config['collection']);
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

        if (array_key_exists('metric_type', $config)) {
            $this->_usedProperties['metricType'] = true;
            $this->metricType = $config['metric_type'];
            unset($config['metric_type']);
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
        if (isset($this->_usedProperties['apiKey'])) {
            $output['api_key'] = $this->apiKey;
        }
        if (isset($this->_usedProperties['database'])) {
            $output['database'] = $this->database;
        }
        if (isset($this->_usedProperties['collection'])) {
            $output['collection'] = $this->collection;
        }
        if (isset($this->_usedProperties['vectorField'])) {
            $output['vector_field'] = $this->vectorField;
        }
        if (isset($this->_usedProperties['dimensions'])) {
            $output['dimensions'] = $this->dimensions;
        }
        if (isset($this->_usedProperties['metricType'])) {
            $output['metric_type'] = $this->metricType;
        }
        if (isset($this->_usedProperties['httpClient'])) {
            $output['http_client'] = $this->httpClient;
        }

        return $output;
    }

}
