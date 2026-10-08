<?php

namespace Symfony\Config\Ai\Platform;

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class GenericConfig 
{
    private $baseUrl;
    private $apiKey;
    private $httpClient;
    private $modelCatalog;
    private $supportsCompletions;
    private $supportsEmbeddings;
    private $completionsPath;
    private $embeddingsPath;
    private $_usedProperties = [];

    /**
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

    /**
     * @default true
     * @param ParamConfigurator|bool $value
     * @return $this
     */
    public function supportsCompletions($value): static
    {
        $this->_usedProperties['supportsCompletions'] = true;
        $this->supportsCompletions = $value;

        return $this;
    }

    /**
     * @default true
     * @param ParamConfigurator|bool $value
     * @return $this
     */
    public function supportsEmbeddings($value): static
    {
        $this->_usedProperties['supportsEmbeddings'] = true;
        $this->supportsEmbeddings = $value;

        return $this;
    }

    /**
     * @default '/v1/chat/completions'
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function completionsPath($value): static
    {
        $this->_usedProperties['completionsPath'] = true;
        $this->completionsPath = $value;

        return $this;
    }

    /**
     * @default '/v1/embeddings'
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function embeddingsPath($value): static
    {
        $this->_usedProperties['embeddingsPath'] = true;
        $this->embeddingsPath = $value;

        return $this;
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('base_url', $config)) {
            $this->_usedProperties['baseUrl'] = true;
            $this->baseUrl = $config['base_url'];
            unset($config['base_url']);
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

        if (array_key_exists('model_catalog', $config)) {
            $this->_usedProperties['modelCatalog'] = true;
            $this->modelCatalog = $config['model_catalog'];
            unset($config['model_catalog']);
        }

        if (array_key_exists('supports_completions', $config)) {
            $this->_usedProperties['supportsCompletions'] = true;
            $this->supportsCompletions = $config['supports_completions'];
            unset($config['supports_completions']);
        }

        if (array_key_exists('supports_embeddings', $config)) {
            $this->_usedProperties['supportsEmbeddings'] = true;
            $this->supportsEmbeddings = $config['supports_embeddings'];
            unset($config['supports_embeddings']);
        }

        if (array_key_exists('completions_path', $config)) {
            $this->_usedProperties['completionsPath'] = true;
            $this->completionsPath = $config['completions_path'];
            unset($config['completions_path']);
        }

        if (array_key_exists('embeddings_path', $config)) {
            $this->_usedProperties['embeddingsPath'] = true;
            $this->embeddingsPath = $config['embeddings_path'];
            unset($config['embeddings_path']);
        }

        if ($config) {
            throw new InvalidConfigurationException(sprintf('The following keys are not supported by "%s": ', __CLASS__).implode(', ', array_keys($config)));
        }
    }

    public function toArray(): array
    {
        $output = [];
        if (isset($this->_usedProperties['baseUrl'])) {
            $output['base_url'] = $this->baseUrl;
        }
        if (isset($this->_usedProperties['apiKey'])) {
            $output['api_key'] = $this->apiKey;
        }
        if (isset($this->_usedProperties['httpClient'])) {
            $output['http_client'] = $this->httpClient;
        }
        if (isset($this->_usedProperties['modelCatalog'])) {
            $output['model_catalog'] = $this->modelCatalog;
        }
        if (isset($this->_usedProperties['supportsCompletions'])) {
            $output['supports_completions'] = $this->supportsCompletions;
        }
        if (isset($this->_usedProperties['supportsEmbeddings'])) {
            $output['supports_embeddings'] = $this->supportsEmbeddings;
        }
        if (isset($this->_usedProperties['completionsPath'])) {
            $output['completions_path'] = $this->completionsPath;
        }
        if (isset($this->_usedProperties['embeddingsPath'])) {
            $output['embeddings_path'] = $this->embeddingsPath;
        }

        return $output;
    }

}
