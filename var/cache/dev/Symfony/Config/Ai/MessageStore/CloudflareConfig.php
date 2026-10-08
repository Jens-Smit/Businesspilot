<?php

namespace Symfony\Config\Ai\MessageStore;

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class CloudflareConfig 
{
    private $accountId;
    private $apiKey;
    private $namespace;
    private $endpointUrl;
    private $_usedProperties = [];

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function accountId($value): static
    {
        $this->_usedProperties['accountId'] = true;
        $this->accountId = $value;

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
    public function namespace($value): static
    {
        $this->_usedProperties['namespace'] = true;
        $this->namespace = $value;

        return $this;
    }

    /**
     * If the version of the Cloudflare API is updated, use this key to support it.
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function endpointUrl($value): static
    {
        $this->_usedProperties['endpointUrl'] = true;
        $this->endpointUrl = $value;

        return $this;
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('account_id', $config)) {
            $this->_usedProperties['accountId'] = true;
            $this->accountId = $config['account_id'];
            unset($config['account_id']);
        }

        if (array_key_exists('api_key', $config)) {
            $this->_usedProperties['apiKey'] = true;
            $this->apiKey = $config['api_key'];
            unset($config['api_key']);
        }

        if (array_key_exists('namespace', $config)) {
            $this->_usedProperties['namespace'] = true;
            $this->namespace = $config['namespace'];
            unset($config['namespace']);
        }

        if (array_key_exists('endpoint_url', $config)) {
            $this->_usedProperties['endpointUrl'] = true;
            $this->endpointUrl = $config['endpoint_url'];
            unset($config['endpoint_url']);
        }

        if ($config) {
            throw new InvalidConfigurationException(sprintf('The following keys are not supported by "%s": ', __CLASS__).implode(', ', array_keys($config)));
        }
    }

    public function toArray(): array
    {
        $output = [];
        if (isset($this->_usedProperties['accountId'])) {
            $output['account_id'] = $this->accountId;
        }
        if (isset($this->_usedProperties['apiKey'])) {
            $output['api_key'] = $this->apiKey;
        }
        if (isset($this->_usedProperties['namespace'])) {
            $output['namespace'] = $this->namespace;
        }
        if (isset($this->_usedProperties['endpointUrl'])) {
            $output['endpoint_url'] = $this->endpointUrl;
        }

        return $output;
    }

}
