<?php

namespace Symfony\Config\Ai\Store;

require_once __DIR__.\DIRECTORY_SEPARATOR.'MongodbConfig'.\DIRECTORY_SEPARATOR.'SetupOptionsConfig.php';

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class MongodbConfig 
{
    private $client;
    private $database;
    private $collection;
    private $indexName;
    private $vectorField;
    private $bulkWrite;
    private $setupOptions;
    private $_usedProperties = [];

    /**
     * @default 'MongoDB\\Client'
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
    public function database($value): static
    {
        $this->_usedProperties['database'] = true;
        $this->database = $value;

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
     * @default 'vector'
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function vectorField($value): static
    {
        $this->_usedProperties['vectorField'] = true;
        $this->vectorField = $value;

        return $this;
    }

    /**
     * @default false
     * @param ParamConfigurator|bool $value
     * @return $this
     */
    public function bulkWrite($value): static
    {
        $this->_usedProperties['bulkWrite'] = true;
        $this->bulkWrite = $value;

        return $this;
    }

    public function setupOptions(array $value = []): \Symfony\Config\Ai\Store\MongodbConfig\SetupOptionsConfig
    {
        if (null === $this->setupOptions) {
            $this->_usedProperties['setupOptions'] = true;
            $this->setupOptions = new \Symfony\Config\Ai\Store\MongodbConfig\SetupOptionsConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "setupOptions()" has already been initialized. You cannot pass values the second time you call setupOptions().');
        }

        return $this->setupOptions;
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('client', $config)) {
            $this->_usedProperties['client'] = true;
            $this->client = $config['client'];
            unset($config['client']);
        }

        if (array_key_exists('database', $config)) {
            $this->_usedProperties['database'] = true;
            $this->database = $config['database'];
            unset($config['database']);
        }

        if (array_key_exists('collection', $config)) {
            $this->_usedProperties['collection'] = true;
            $this->collection = $config['collection'];
            unset($config['collection']);
        }

        if (array_key_exists('index_name', $config)) {
            $this->_usedProperties['indexName'] = true;
            $this->indexName = $config['index_name'];
            unset($config['index_name']);
        }

        if (array_key_exists('vector_field', $config)) {
            $this->_usedProperties['vectorField'] = true;
            $this->vectorField = $config['vector_field'];
            unset($config['vector_field']);
        }

        if (array_key_exists('bulk_write', $config)) {
            $this->_usedProperties['bulkWrite'] = true;
            $this->bulkWrite = $config['bulk_write'];
            unset($config['bulk_write']);
        }

        if (array_key_exists('setup_options', $config)) {
            $this->_usedProperties['setupOptions'] = true;
            $this->setupOptions = new \Symfony\Config\Ai\Store\MongodbConfig\SetupOptionsConfig($config['setup_options']);
            unset($config['setup_options']);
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
        if (isset($this->_usedProperties['database'])) {
            $output['database'] = $this->database;
        }
        if (isset($this->_usedProperties['collection'])) {
            $output['collection'] = $this->collection;
        }
        if (isset($this->_usedProperties['indexName'])) {
            $output['index_name'] = $this->indexName;
        }
        if (isset($this->_usedProperties['vectorField'])) {
            $output['vector_field'] = $this->vectorField;
        }
        if (isset($this->_usedProperties['bulkWrite'])) {
            $output['bulk_write'] = $this->bulkWrite;
        }
        if (isset($this->_usedProperties['setupOptions'])) {
            $output['setup_options'] = $this->setupOptions->toArray();
        }

        return $output;
    }

}
