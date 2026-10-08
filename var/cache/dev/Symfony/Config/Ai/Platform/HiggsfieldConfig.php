<?php

namespace Symfony\Config\Ai\Platform;

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class HiggsfieldConfig 
{
    private $apiKey;
    private $apiSecret;
    private $baseUrl;
    private $httpClient;
    private $modelCatalog;
    private $_usedProperties = [];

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
    public function apiSecret($value): static
    {
        $this->_usedProperties['apiSecret'] = true;
        $this->apiSecret = $value;

        return $this;
    }

    /**
     * Base URL of the Higgsfield API. Defaults to "https://platform.higgsfield.ai" when null.
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function baseUrl($value): static
    {
        $this->_usedProperties['baseUrl'] = true;
        $this->baseUrl = $value;

        return $this;
    }

    /**
     * Service ID of the HTTP client to use
     * @default 'http_client'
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
     * Service ID of the model catalog to use
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function modelCatalog($value): static
    {
        $this->_usedProperties['modelCatalog'] = true;
        $this->modelCatalog = $value;

        return $this;
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('api_key', $config)) {
            $this->_usedProperties['apiKey'] = true;
            $this->apiKey = $config['api_key'];
            unset($config['api_key']);
        }

        if (array_key_exists('api_secret', $config)) {
            $this->_usedProperties['apiSecret'] = true;
            $this->apiSecret = $config['api_secret'];
            unset($config['api_secret']);
        }

        if (array_key_exists('base_url', $config)) {
            $this->_usedProperties['baseUrl'] = true;
            $this->baseUrl = $config['base_url'];
            unset($config['base_url']);
        }

        if (array_key_exists('http_client', $config)) {
            $this->_usedProperties['httpClient'] = true;
            $this->httpClient = $config['http_client'];
            unset($config['http_client']);
        }

        if (array_key_exists('model_catalog', $config)) {
            $this->_usedProperties['modelCatalog'] = true;
            $this->modelCatalog = $config['model_catalog'];
            unset($config['model_catalog']);
        }

        if ($config) {
            throw new InvalidConfigurationException(sprintf('The following keys are not supported by "%s": ', __CLASS__).implode(', ', array_keys($config)));
        }
    }

    public function toArray(): array
    {
        $output = [];
        if (isset($this->_usedProperties['apiKey'])) {
            $output['api_key'] = $this->apiKey;
        }
        if (isset($this->_usedProperties['apiSecret'])) {
            $output['api_secret'] = $this->apiSecret;
        }
        if (isset($this->_usedProperties['baseUrl'])) {
            $output['base_url'] = $this->baseUrl;
        }
        if (isset($this->_usedProperties['httpClient'])) {
            $output['http_client'] = $this->httpClient;
        }
        if (isset($this->_usedProperties['modelCatalog'])) {
            $output['model_catalog'] = $this->modelCatalog;
        }

        return $output;
    }

}
