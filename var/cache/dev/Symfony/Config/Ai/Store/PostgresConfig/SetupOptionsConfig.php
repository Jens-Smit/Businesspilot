<?php

namespace Symfony\Config\Ai\Store\PostgresConfig;

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class SetupOptionsConfig 
{
    private $vectorType;
    private $vectorSize;
    private $indexMethod;
    private $indexOpclass;
    private $_usedProperties = [];

    /**
     * @default 'vector'
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function vectorType($value): static
    {
        $this->_usedProperties['vectorType'] = true;
        $this->vectorType = $value;

        return $this;
    }

    /**
     * @default 1536
     * @param ParamConfigurator|int $value
     * @return $this
     */
    public function vectorSize($value): static
    {
        $this->_usedProperties['vectorSize'] = true;
        $this->vectorSize = $value;

        return $this;
    }

    /**
     * @default 'ivfflat'
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function indexMethod($value): static
    {
        $this->_usedProperties['indexMethod'] = true;
        $this->indexMethod = $value;

        return $this;
    }

    /**
     * @default 'vector_cosine_ops'
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function indexOpclass($value): static
    {
        $this->_usedProperties['indexOpclass'] = true;
        $this->indexOpclass = $value;

        return $this;
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('vector_type', $config)) {
            $this->_usedProperties['vectorType'] = true;
            $this->vectorType = $config['vector_type'];
            unset($config['vector_type']);
        }

        if (array_key_exists('vector_size', $config)) {
            $this->_usedProperties['vectorSize'] = true;
            $this->vectorSize = $config['vector_size'];
            unset($config['vector_size']);
        }

        if (array_key_exists('index_method', $config)) {
            $this->_usedProperties['indexMethod'] = true;
            $this->indexMethod = $config['index_method'];
            unset($config['index_method']);
        }

        if (array_key_exists('index_opclass', $config)) {
            $this->_usedProperties['indexOpclass'] = true;
            $this->indexOpclass = $config['index_opclass'];
            unset($config['index_opclass']);
        }

        if ($config) {
            throw new InvalidConfigurationException(sprintf('The following keys are not supported by "%s": ', __CLASS__).implode(', ', array_keys($config)));
        }
    }

    public function toArray(): array
    {
        $output = [];
        if (isset($this->_usedProperties['vectorType'])) {
            $output['vector_type'] = $this->vectorType;
        }
        if (isset($this->_usedProperties['vectorSize'])) {
            $output['vector_size'] = $this->vectorSize;
        }
        if (isset($this->_usedProperties['indexMethod'])) {
            $output['index_method'] = $this->indexMethod;
        }
        if (isset($this->_usedProperties['indexOpclass'])) {
            $output['index_opclass'] = $this->indexOpclass;
        }

        return $output;
    }

}
