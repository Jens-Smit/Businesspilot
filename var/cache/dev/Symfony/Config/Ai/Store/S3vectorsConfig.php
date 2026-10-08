<?php

namespace Symfony\Config\Ai\Store;

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class S3vectorsConfig 
{
    private $client;
    private $configuration;
    private $vectorBucketName;
    private $indexName;
    private $filter;
    private $topK;
    private $_usedProperties = [];

    /**
     * Service reference to an existing S3VectorsClient
     * @default null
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
     * @param ParamConfigurator|list<ParamConfigurator|mixed> $value
     *
     * @return $this
     */
    public function configuration(ParamConfigurator|array $value): static
    {
        $this->_usedProperties['configuration'] = true;
        $this->configuration = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function vectorBucketName($value): static
    {
        $this->_usedProperties['vectorBucketName'] = true;
        $this->vectorBucketName = $value;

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
     * @param ParamConfigurator|list<ParamConfigurator|mixed> $value
     *
     * @return $this
     */
    public function filter(ParamConfigurator|array $value): static
    {
        $this->_usedProperties['filter'] = true;
        $this->filter = $value;

        return $this;
    }

    /**
     * Default number of results to return
     * @default 3
     * @param ParamConfigurator|int $value
     * @return $this
     */
    public function topK($value): static
    {
        $this->_usedProperties['topK'] = true;
        $this->topK = $value;

        return $this;
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('client', $config)) {
            $this->_usedProperties['client'] = true;
            $this->client = $config['client'];
            unset($config['client']);
        }

        if (array_key_exists('configuration', $config)) {
            $this->_usedProperties['configuration'] = true;
            $this->configuration = $config['configuration'];
            unset($config['configuration']);
        }

        if (array_key_exists('vector_bucket_name', $config)) {
            $this->_usedProperties['vectorBucketName'] = true;
            $this->vectorBucketName = $config['vector_bucket_name'];
            unset($config['vector_bucket_name']);
        }

        if (array_key_exists('index_name', $config)) {
            $this->_usedProperties['indexName'] = true;
            $this->indexName = $config['index_name'];
            unset($config['index_name']);
        }

        if (array_key_exists('filter', $config)) {
            $this->_usedProperties['filter'] = true;
            $this->filter = $config['filter'];
            unset($config['filter']);
        }

        if (array_key_exists('top_k', $config)) {
            $this->_usedProperties['topK'] = true;
            $this->topK = $config['top_k'];
            unset($config['top_k']);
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
        if (isset($this->_usedProperties['configuration'])) {
            $output['configuration'] = $this->configuration;
        }
        if (isset($this->_usedProperties['vectorBucketName'])) {
            $output['vector_bucket_name'] = $this->vectorBucketName;
        }
        if (isset($this->_usedProperties['indexName'])) {
            $output['index_name'] = $this->indexName;
        }
        if (isset($this->_usedProperties['filter'])) {
            $output['filter'] = $this->filter;
        }
        if (isset($this->_usedProperties['topK'])) {
            $output['top_k'] = $this->topK;
        }

        return $output;
    }

}
