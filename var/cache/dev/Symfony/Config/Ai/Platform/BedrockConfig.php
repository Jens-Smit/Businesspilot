<?php

namespace Symfony\Config\Ai\Platform;

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class BedrockConfig 
{
    private $api;
    private $bedrockRuntimeClient;
    private $apiKey;
    private $region;
    private $credentialProvider;
    private $httpClient;
    private $path;
    private $cacheRetention;
    private $workspace;
    private $modelCatalog;
    private $_usedProperties = [];

    /**
     * Inference engine and protocol: the SDK-based InvokeModel API, or one of the Bedrock Mantle routes
     * @default 'invoke_model'
     * @param ParamConfigurator|'invoke_model'|'completions'|'responses'|'messages' $value
     * @return $this
     */
    public function api($value): static
    {
        $this->_usedProperties['api'] = true;
        $this->api = $value;

        return $this;
    }

    /**
     * Service ID of the Bedrock runtime client to use; only valid with "api: invoke_model"
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function bedrockRuntimeClient($value): static
    {
        $this->_usedProperties['bedrockRuntimeClient'] = true;
        $this->bedrockRuntimeClient = $value;

        return $this;
    }

    /**
     * Bedrock API key; when omitted, requests are signed with AWS SigV4. Mantle only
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
     * AWS region the Mantle base URL is derived from, defaults to "us-west-2". Mantle only
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function region($value): static
    {
        $this->_usedProperties['region'] = true;
        $this->region = $value;

        return $this;
    }

    /**
     * Service ID of the AsyncAws credential provider used for SigV4 signing. Mantle only
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function credentialProvider($value): static
    {
        $this->_usedProperties['credentialProvider'] = true;
        $this->credentialProvider = $value;

        return $this;
    }

    /**
     * Service ID of the HTTP client to use, defaults to "http_client". Mantle only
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
     * Overrides the Mantle request path, for models served on the other path prefix
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function path($value): static
    {
        $this->_usedProperties['path'] = true;
        $this->path = $value;

        return $this;
    }

    /**
     * Anthropic Messages prompt-cache retention, defaults to "short"; only valid with "api: messages"
     * @default null
     * @param ParamConfigurator|'none'|'short'|'long' $value
     * @return $this
     */
    public function cacheRetention($value): static
    {
        $this->_usedProperties['cacheRetention'] = true;
        $this->cacheRetention = $value;

        return $this;
    }

    /**
     * Bedrock Mantle workspace ID sent with Anthropic Messages requests; only valid with "api: messages"
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function workspace($value): static
    {
        $this->_usedProperties['workspace'] = true;
        $this->workspace = $value;

        return $this;
    }

    /**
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
        if (array_key_exists('api', $config)) {
            $this->_usedProperties['api'] = true;
            $this->api = $config['api'];
            unset($config['api']);
        }

        if (array_key_exists('bedrock_runtime_client', $config)) {
            $this->_usedProperties['bedrockRuntimeClient'] = true;
            $this->bedrockRuntimeClient = $config['bedrock_runtime_client'];
            unset($config['bedrock_runtime_client']);
        }

        if (array_key_exists('api_key', $config)) {
            $this->_usedProperties['apiKey'] = true;
            $this->apiKey = $config['api_key'];
            unset($config['api_key']);
        }

        if (array_key_exists('region', $config)) {
            $this->_usedProperties['region'] = true;
            $this->region = $config['region'];
            unset($config['region']);
        }

        if (array_key_exists('credential_provider', $config)) {
            $this->_usedProperties['credentialProvider'] = true;
            $this->credentialProvider = $config['credential_provider'];
            unset($config['credential_provider']);
        }

        if (array_key_exists('http_client', $config)) {
            $this->_usedProperties['httpClient'] = true;
            $this->httpClient = $config['http_client'];
            unset($config['http_client']);
        }

        if (array_key_exists('path', $config)) {
            $this->_usedProperties['path'] = true;
            $this->path = $config['path'];
            unset($config['path']);
        }

        if (array_key_exists('cache_retention', $config)) {
            $this->_usedProperties['cacheRetention'] = true;
            $this->cacheRetention = $config['cache_retention'];
            unset($config['cache_retention']);
        }

        if (array_key_exists('workspace', $config)) {
            $this->_usedProperties['workspace'] = true;
            $this->workspace = $config['workspace'];
            unset($config['workspace']);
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
        if (isset($this->_usedProperties['api'])) {
            $output['api'] = $this->api;
        }
        if (isset($this->_usedProperties['bedrockRuntimeClient'])) {
            $output['bedrock_runtime_client'] = $this->bedrockRuntimeClient;
        }
        if (isset($this->_usedProperties['apiKey'])) {
            $output['api_key'] = $this->apiKey;
        }
        if (isset($this->_usedProperties['region'])) {
            $output['region'] = $this->region;
        }
        if (isset($this->_usedProperties['credentialProvider'])) {
            $output['credential_provider'] = $this->credentialProvider;
        }
        if (isset($this->_usedProperties['httpClient'])) {
            $output['http_client'] = $this->httpClient;
        }
        if (isset($this->_usedProperties['path'])) {
            $output['path'] = $this->path;
        }
        if (isset($this->_usedProperties['cacheRetention'])) {
            $output['cache_retention'] = $this->cacheRetention;
        }
        if (isset($this->_usedProperties['workspace'])) {
            $output['workspace'] = $this->workspace;
        }
        if (isset($this->_usedProperties['modelCatalog'])) {
            $output['model_catalog'] = $this->modelCatalog;
        }

        return $output;
    }

}
