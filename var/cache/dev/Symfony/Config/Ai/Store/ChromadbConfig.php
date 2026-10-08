<?php

namespace Symfony\Config\Ai\Store;

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class ChromadbConfig 
{
    private $client;
    private $collection;
    private $embeddingFunction;
    private $_usedProperties = [];

    /**
     * @default 'Codewithkyrian\\ChromaDB\\Client'
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function client($value): static
    {
        $this->_usedProperties['client'] = true;
        $this->client = $value;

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
     * Service id of a Codewithkyrian\ChromaDB\Embeddings\EmbeddingFunction, required to query the store with a TextQuery.
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function embeddingFunction($value): static
    {
        $this->_usedProperties['embeddingFunction'] = true;
        $this->embeddingFunction = $value;

        return $this;
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('client', $config)) {
            $this->_usedProperties['client'] = true;
            $this->client = $config['client'];
            unset($config['client']);
        }

        if (array_key_exists('collection', $config)) {
            $this->_usedProperties['collection'] = true;
            $this->collection = $config['collection'];
            unset($config['collection']);
        }

        if (array_key_exists('embedding_function', $config)) {
            $this->_usedProperties['embeddingFunction'] = true;
            $this->embeddingFunction = $config['embedding_function'];
            unset($config['embedding_function']);
        }

        if ($config) {
            throw new InvalidConfigurationException(sprintf('The following keys are not supported by "%s": ', __CLASS__).implode(', ', array_keys($config)));
        }
    }

    public function toArray(): array
    {
        $output = [];
        if (isset($this->_usedProperties['client'])) {
            $output['client'] = $this->client;
        }
        if (isset($this->_usedProperties['collection'])) {
            $output['collection'] = $this->collection;
        }
        if (isset($this->_usedProperties['embeddingFunction'])) {
            $output['embedding_function'] = $this->embeddingFunction;
        }

        return $output;
    }

}
