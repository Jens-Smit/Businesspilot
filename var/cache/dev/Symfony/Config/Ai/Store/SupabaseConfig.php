<?php

namespace Symfony\Config\Ai\Store;

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class SupabaseConfig 
{
    private $httpClient;
    private $url;
    private $apiKey;
    private $table;
    private $vectorField;
    private $vectorDimension;
    private $functionName;
    private $_usedProperties = [];

    /**
     * Service ID of the HTTP client to use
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

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function url($value): static
    {
        $this->_usedProperties['url'] = true;
        $this->url = $value;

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
    public function table($value): static
    {
        $this->_usedProperties['table'] = true;
        $this->table = $value;

        return $this;
    }

    /**
     * @default 'embedding'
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
    public function vectorDimension($value): static
    {
        $this->_usedProperties['vectorDimension'] = true;
        $this->vectorDimension = $value;

        return $this;
    }

    /**
     * @default 'match_documents'
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function functionName($value): static
    {
        $this->_usedProperties['functionName'] = true;
        $this->functionName = $value;

        return $this;
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('http_client', $config)) {
            $this->_usedProperties['httpClient'] = true;
            $this->httpClient = $config['http_client'];
            unset($config['http_client']);
        }

        if (array_key_exists('url', $config)) {
            $this->_usedProperties['url'] = true;
            $this->url = $config['url'];
            unset($config['url']);
        }

        if (array_key_exists('api_key', $config)) {
            $this->_usedProperties['apiKey'] = true;
            $this->apiKey = $config['api_key'];
            unset($config['api_key']);
        }

        if (array_key_exists('table', $config)) {
            $this->_usedProperties['table'] = true;
            $this->table = $config['table'];
            unset($config['table']);
        }

        if (array_key_exists('vector_field', $config)) {
            $this->_usedProperties['vectorField'] = true;
            $this->vectorField = $config['vector_field'];
            unset($config['vector_field']);
        }

        if (array_key_exists('vector_dimension', $config)) {
            $this->_usedProperties['vectorDimension'] = true;
            $this->vectorDimension = $config['vector_dimension'];
            unset($config['vector_dimension']);
        }

        if (array_key_exists('function_name', $config)) {
            $this->_usedProperties['functionName'] = true;
            $this->functionName = $config['function_name'];
            unset($config['function_name']);
        }

        if ($config) {
            throw new InvalidConfigurationException(sprintf('The following keys are not supported by "%s": ', __CLASS__).implode(', ', array_keys($config)));
        }
    }

    public function toArray(): array
    {
        $output = [];
        if (isset($this->_usedProperties['httpClient'])) {
            $output['http_client'] = $this->httpClient;
        }
        if (isset($this->_usedProperties['url'])) {
            $output['url'] = $this->url;
        }
        if (isset($this->_usedProperties['apiKey'])) {
            $output['api_key'] = $this->apiKey;
        }
        if (isset($this->_usedProperties['table'])) {
            $output['table'] = $this->table;
        }
        if (isset($this->_usedProperties['vectorField'])) {
            $output['vector_field'] = $this->vectorField;
        }
        if (isset($this->_usedProperties['vectorDimension'])) {
            $output['vector_dimension'] = $this->vectorDimension;
        }
        if (isset($this->_usedProperties['functionName'])) {
            $output['function_name'] = $this->functionName;
        }

        return $output;
    }

}
