<?php

namespace Symfony\Config\Ai;

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class IndexerConfig 
{
    private $loader;
    private $source;
    private $transformers;
    private $filters;
    private $vectorizer;
    private $store;
    private $_usedProperties = [];

    /**
     * Service name of loader
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function loader($value): static
    {
        $this->_usedProperties['loader'] = true;
        $this->loader = $value;

        return $this;
    }

    /**
     * Source identifier (file path, URL, etc.) or array of sources
     * @default null
     * @param ParamConfigurator|mixed $value
     *
     * @return $this
     */
    public function source(mixed $value = NULL): static
    {
        $this->_usedProperties['source'] = true;
        $this->source = $value;

        return $this;
    }

    /**
     * @param ParamConfigurator|list<ParamConfigurator|mixed> $value
     *
     * @return $this
     */
    public function transformers(ParamConfigurator|array $value): static
    {
        $this->_usedProperties['transformers'] = true;
        $this->transformers = $value;

        return $this;
    }

    /**
     * @param ParamConfigurator|list<ParamConfigurator|mixed> $value
     *
     * @return $this
     */
    public function filters(ParamConfigurator|array $value): static
    {
        $this->_usedProperties['filters'] = true;
        $this->filters = $value;

        return $this;
    }

    /**
     * Service name of vectorizer
     * @default 'Symfony\\AI\\Store\\Document\\VectorizerInterface'
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function vectorizer($value): static
    {
        $this->_usedProperties['vectorizer'] = true;
        $this->vectorizer = $value;

        return $this;
    }

    /**
     * Service name of store
     * @default 'Symfony\\AI\\Store\\StoreInterface'
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function store($value): static
    {
        $this->_usedProperties['store'] = true;
        $this->store = $value;

        return $this;
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('loader', $config)) {
            $this->_usedProperties['loader'] = true;
            $this->loader = $config['loader'];
            unset($config['loader']);
        }

        if (array_key_exists('source', $config)) {
            $this->_usedProperties['source'] = true;
            $this->source = $config['source'];
            unset($config['source']);
        }

        if (array_key_exists('transformers', $config)) {
            $this->_usedProperties['transformers'] = true;
            $this->transformers = $config['transformers'];
            unset($config['transformers']);
        }

        if (array_key_exists('filters', $config)) {
            $this->_usedProperties['filters'] = true;
            $this->filters = $config['filters'];
            unset($config['filters']);
        }

        if (array_key_exists('vectorizer', $config)) {
            $this->_usedProperties['vectorizer'] = true;
            $this->vectorizer = $config['vectorizer'];
            unset($config['vectorizer']);
        }

        if (array_key_exists('store', $config)) {
            $this->_usedProperties['store'] = true;
            $this->store = $config['store'];
            unset($config['store']);
        }

        if ($config) {
            throw new InvalidConfigurationException(sprintf('The following keys are not supported by "%s": ', __CLASS__).implode(', ', array_keys($config)));
        }
    }

    public function toArray(): array
    {
        $output = [];
        if (isset($this->_usedProperties['loader'])) {
            $output['loader'] = $this->loader;
        }
        if (isset($this->_usedProperties['source'])) {
            $output['source'] = $this->source;
        }
        if (isset($this->_usedProperties['transformers'])) {
            $output['transformers'] = $this->transformers;
        }
        if (isset($this->_usedProperties['filters'])) {
            $output['filters'] = $this->filters;
        }
        if (isset($this->_usedProperties['vectorizer'])) {
            $output['vectorizer'] = $this->vectorizer;
        }
        if (isset($this->_usedProperties['store'])) {
            $output['store'] = $this->store;
        }

        return $output;
    }

}
