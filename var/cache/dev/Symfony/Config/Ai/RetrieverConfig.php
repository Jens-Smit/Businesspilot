<?php

namespace Symfony\Config\Ai;

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class RetrieverConfig 
{
    private $vectorizer;
    private $store;
    private $_usedProperties = [];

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
        if (isset($this->_usedProperties['vectorizer'])) {
            $output['vectorizer'] = $this->vectorizer;
        }
        if (isset($this->_usedProperties['store'])) {
            $output['store'] = $this->store;
        }

        return $output;
    }

}
