<?php

namespace Symfony\Config\Ai\Store;

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class SqliteConfig 
{
    private $dsn;
    private $connection;
    private $tableName;
    private $strategy;
    private $vec;
    private $distance;
    private $vectorDimension;
    private $_usedProperties = [];

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function dsn($value): static
    {
        $this->_usedProperties['dsn'] = true;
        $this->dsn = $value;

        return $this;
    }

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
    public function strategy($value): static
    {
        $this->_usedProperties['strategy'] = true;
        $this->strategy = $value;

        return $this;
    }

    /**
     * @default false
     * @param ParamConfigurator|bool $value
     * @return $this
     */
    public function vec($value): static
    {
        $this->_usedProperties['vec'] = true;
        $this->vec = $value;

        return $this;
    }

    /**
     * @default 'cosine'
     * @param ParamConfigurator|'cosine'|'L2' $value
     * @return $this
     */
    public function distance($value): static
    {
        $this->_usedProperties['distance'] = true;
        $this->distance = $value;

        return $this;
    }

    /**
     * @default 1536
     * @param ParamConfigurator|int $value
     * @return $this
     */
    public function vectorDimension($value): static
    {
        $this->_usedProperties['vectorDimension'] = true;
        $this->vectorDimension = $value;

        return $this;
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('dsn', $config)) {
            $this->_usedProperties['dsn'] = true;
            $this->dsn = $config['dsn'];
            unset($config['dsn']);
        }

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

        if (array_key_exists('strategy', $config)) {
            $this->_usedProperties['strategy'] = true;
            $this->strategy = $config['strategy'];
            unset($config['strategy']);
        }

        if (array_key_exists('vec', $config)) {
            $this->_usedProperties['vec'] = true;
            $this->vec = $config['vec'];
            unset($config['vec']);
        }

        if (array_key_exists('distance', $config)) {
            $this->_usedProperties['distance'] = true;
            $this->distance = $config['distance'];
            unset($config['distance']);
        }

        if (array_key_exists('vector_dimension', $config)) {
            $this->_usedProperties['vectorDimension'] = true;
            $this->vectorDimension = $config['vector_dimension'];
            unset($config['vector_dimension']);
        }

        if ($config) {
            throw new InvalidConfigurationException(sprintf('The following keys are not supported by "%s": ', __CLASS__).implode(', ', array_keys($config)));
        }
    }

    public function toArray(): array
    {
        $output = [];
        if (isset($this->_usedProperties['dsn'])) {
            $output['dsn'] = $this->dsn;
        }
        if (isset($this->_usedProperties['connection'])) {
            $output['connection'] = $this->connection;
        }
        if (isset($this->_usedProperties['tableName'])) {
            $output['table_name'] = $this->tableName;
        }
        if (isset($this->_usedProperties['strategy'])) {
            $output['strategy'] = $this->strategy;
        }
        if (isset($this->_usedProperties['vec'])) {
            $output['vec'] = $this->vec;
        }
        if (isset($this->_usedProperties['distance'])) {
            $output['distance'] = $this->distance;
        }
        if (isset($this->_usedProperties['vectorDimension'])) {
            $output['vector_dimension'] = $this->vectorDimension;
        }

        return $output;
    }

}
