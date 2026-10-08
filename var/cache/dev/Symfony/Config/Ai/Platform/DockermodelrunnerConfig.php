<?php

namespace Symfony\Config\Ai\Platform;

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class DockermodelrunnerConfig 
{
    private $hostUrl;
    private $httpClient;
    private $_usedProperties = [];

    /**
     * @default 'http://127.0.0.1:12434'
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function hostUrl($value): static
    {
        $this->_usedProperties['hostUrl'] = true;
        $this->hostUrl = $value;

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
        if (array_key_exists('host_url', $config)) {
            $this->_usedProperties['hostUrl'] = true;
            $this->hostUrl = $config['host_url'];
            unset($config['host_url']);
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
        if (isset($this->_usedProperties['hostUrl'])) {
            $output['host_url'] = $this->hostUrl;
        }
        if (isset($this->_usedProperties['httpClient'])) {
            $output['http_client'] = $this->httpClient;
        }

        return $output;
    }

}
