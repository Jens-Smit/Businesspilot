<?php

namespace Symfony\Config\Ai\Store;

require_once __DIR__.\DIRECTORY_SEPARATOR.'MariadbConfig'.\DIRECTORY_SEPARATOR.'SetupOptionsConfig.php';

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class MariadbConfig 
{
    private $connection;
    private $tableName;
    private $indexName;
    private $vectorFieldName;
    private $setupOptions;
    private $distance;
    private $_usedProperties = [];

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function connection($value): static
    {
        $this->_usedProperties['connection'] = true;
        $this->connection = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function tableName($value): static
    {
        $this->_usedProperties['tableName'] = true;
        $this->tableName = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function indexName($value): static
    {
        $this->_usedProperties['indexName'] = true;
        $this->indexName = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function vectorFieldName($value): static
    {
        $this->_usedProperties['vectorFieldName'] = true;
        $this->vectorFieldName = $value;

        return $this;
    }

    public function setupOptions(array $value = []): \Symfony\Config\Ai\Store\MariadbConfig\SetupOptionsConfig
    {
        if (null === $this->setupOptions) {
            $this->_usedProperties['setupOptions'] = true;
            $this->setupOptions = new \Symfony\Config\Ai\Store\MariadbConfig\SetupOptionsConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "setupOptions()" has already been initialized. You cannot pass values the second time you call setupOptions().');
        }

        return $this->setupOptions;
    }

    /**
     * Distance metric to use for vector similarity search
     * @default 'euclidean'
     * @param ParamConfigurator|'cosine'|'euclidean'|'distance' $value
     * @return $this
     */
    public function distance($value): static
    {
        $this->_usedProperties['distance'] = true;
        $this->distance = $value;

        return $this;
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('connection', $config)) {
            $this->_usedProperties['connection'] = true;
            $this->connection = $config['connection'];
            unset($config['connection']);
        }

        if (array_key_exists('table_name', $config)) {
            $this->_usedProperties['tableName'] = true;
            $this->tableName = $config['table_name'];
            unset($config['table_name']);
        }

        if (array_key_exists('index_name', $config)) {
            $this->_usedProperties['indexName'] = true;
            $this->indexName = $config['index_name'];
            unset($config['index_name']);
        }

        if (array_key_exists('vector_field_name', $config)) {
            $this->_usedProperties['vectorFieldName'] = true;
            $this->vectorFieldName = $config['vector_field_name'];
            unset($config['vector_field_name']);
        }

        if (array_key_exists('setup_options', $config)) {
            $this->_usedProperties['setupOptions'] = true;
            $this->setupOptions = new \Symfony\Config\Ai\Store\MariadbConfig\SetupOptionsConfig($config['setup_options']);
            unset($config['setup_options']);
        }

        if (array_key_exists('distance', $config)) {
            $this->_usedProperties['distance'] = true;
            $this->distance = $config['distance'];
            unset($config['distance']);
        }

        if ($config) {
            throw new InvalidConfigurationException(sprintf('The following keys are not supported by "%s": ', __CLASS__).implode(', ', array_keys($config)));
        }
    }

    public function toArray(): array
    {
        $output = [];
        if (isset($this->_usedProperties['connection'])) {
            $output['connection'] = $this->connection;
        }
        if (isset($this->_usedProperties['tableName'])) {
            $output['table_name'] = $this->tableName;
        }
        if (isset($this->_usedProperties['indexName'])) {
            $output['index_name'] = $this->indexName;
        }
        if (isset($this->_usedProperties['vectorFieldName'])) {
            $output['vector_field_name'] = $this->vectorFieldName;
        }
        if (isset($this->_usedProperties['setupOptions'])) {
            $output['setup_options'] = $this->setupOptions->toArray();
        }
        if (isset($this->_usedProperties['distance'])) {
            $output['distance'] = $this->distance;
        }

        return $output;
    }

}
