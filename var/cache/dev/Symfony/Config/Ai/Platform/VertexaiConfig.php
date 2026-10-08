<?php

namespace Symfony\Config\Ai\Platform;

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class VertexaiConfig 
{
    private $location;
    private $projectId;
    private $apiKey;
    private $httpClient;
    private $_usedProperties = [];

    /**
     * Required for the project-scoped endpoint. Must be set together with "project_id".
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function location($value): static
    {
        $this->_usedProperties['location'] = true;
        $this->location = $value;

        return $this;
    }

    /**
     * Required for the project-scoped endpoint. Must be set together with "location".
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function projectId($value): static
    {
        $this->_usedProperties['projectId'] = true;
        $this->projectId = $value;

        return $this;
    }

    /**
     * When set without "location" and "project_id", uses the global endpoint. Note: API keys only identify the project for billing and do not provide identity-based access control. For production use with IAM, audit logging, or data residency, prefer the project-scoped endpoint with service account authentication.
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

    public function __construct(array $config = [])
    {
        if (array_key_exists('location', $config)) {
            $this->_usedProperties['location'] = true;
            $this->location = $config['location'];
            unset($config['location']);
        }

        if (array_key_exists('project_id', $config)) {
            $this->_usedProperties['projectId'] = true;
            $this->projectId = $config['project_id'];
            unset($config['project_id']);
        }

        if (array_key_exists('api_key', $config)) {
            $this->_usedProperties['apiKey'] = true;
            $this->apiKey = $config['api_key'];
            unset($config['api_key']);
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
        if (isset($this->_usedProperties['location'])) {
            $output['location'] = $this->location;
        }
        if (isset($this->_usedProperties['projectId'])) {
            $output['project_id'] = $this->projectId;
        }
        if (isset($this->_usedProperties['apiKey'])) {
            $output['api_key'] = $this->apiKey;
        }
        if (isset($this->_usedProperties['httpClient'])) {
            $output['http_client'] = $this->httpClient;
        }

        return $output;
    }

}
