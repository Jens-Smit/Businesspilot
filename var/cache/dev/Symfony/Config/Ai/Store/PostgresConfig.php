<?php

namespace Symfony\Config\Ai\Store;

require_once __DIR__.\DIRECTORY_SEPARATOR.'PostgresConfig'.\DIRECTORY_SEPARATOR.'SetupOptionsConfig.php';

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class PostgresConfig 
{
    private $dsn;
    private $username;
    private $password;
    private $tableName;
    private $vectorField;
    private $distance;
    private $lang;
    private $dbalConnection;
    private $setupOptions;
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
    public function username($value): static
    {
        $this->_usedProperties['username'] = true;
        $this->username = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function password($value): static
    {
        $this->_usedProperties['password'] = true;
        $this->password = $value;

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
     * @default 'embedding'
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
     * Distance metric to use for vector similarity search
     * @default 'l2'
     * @param ParamConfigurator|'cosine'|'inner_product'|'l1'|'l2' $value
     * @return $this
     */
    public function distance($value): static
    {
        $this->_usedProperties['distance'] = true;
        $this->distance = $value;

        return $this;
    }

    /**
     * @default 'english'
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function lang($value): static
    {
        $this->_usedProperties['lang'] = true;
        $this->lang = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function dbalConnection($value): static
    {
        $this->_usedProperties['dbalConnection'] = true;
        $this->dbalConnection = $value;

        return $this;
    }

    public function setupOptions(array $value = []): \Symfony\Config\Ai\Store\PostgresConfig\SetupOptionsConfig
    {
        if (null === $this->setupOptions) {
            $this->_usedProperties['setupOptions'] = true;
            $this->setupOptions = new \Symfony\Config\Ai\Store\PostgresConfig\SetupOptionsConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "setupOptions()" has already been initialized. You cannot pass values the second time you call setupOptions().');
        }

        return $this->setupOptions;
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('dsn', $config)) {
            $this->_usedProperties['dsn'] = true;
            $this->dsn = $config['dsn'];
            unset($config['dsn']);
        }

        if (array_key_exists('username', $config)) {
            $this->_usedProperties['username'] = true;
            $this->username = $config['username'];
            unset($config['username']);
        }

        if (array_key_exists('password', $config)) {
            $this->_usedProperties['password'] = true;
            $this->password = $config['password'];
            unset($config['password']);
        }

        if (array_key_exists('table_name', $config)) {
            $this->_usedProperties['tableName'] = true;
            $this->tableName = $config['table_name'];
            unset($config['table_name']);
        }

        if (array_key_exists('vector_field', $config)) {
            $this->_usedProperties['vectorField'] = true;
            $this->vectorField = $config['vector_field'];
            unset($config['vector_field']);
        }

        if (array_key_exists('distance', $config)) {
            $this->_usedProperties['distance'] = true;
            $this->distance = $config['distance'];
            unset($config['distance']);
        }

        if (array_key_exists('lang', $config)) {
            $this->_usedProperties['lang'] = true;
            $this->lang = $config['lang'];
            unset($config['lang']);
        }

        if (array_key_exists('dbal_connection', $config)) {
            $this->_usedProperties['dbalConnection'] = true;
            $this->dbalConnection = $config['dbal_connection'];
            unset($config['dbal_connection']);
        }

        if (array_key_exists('setup_options', $config)) {
            $this->_usedProperties['setupOptions'] = true;
            $this->setupOptions = new \Symfony\Config\Ai\Store\PostgresConfig\SetupOptionsConfig($config['setup_options']);
            unset($config['setup_options']);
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
        if (isset($this->_usedProperties['username'])) {
            $output['username'] = $this->username;
        }
        if (isset($this->_usedProperties['password'])) {
            $output['password'] = $this->password;
        }
        if (isset($this->_usedProperties['tableName'])) {
            $output['table_name'] = $this->tableName;
        }
        if (isset($this->_usedProperties['vectorField'])) {
            $output['vector_field'] = $this->vectorField;
        }
        if (isset($this->_usedProperties['distance'])) {
            $output['distance'] = $this->distance;
        }
        if (isset($this->_usedProperties['lang'])) {
            $output['lang'] = $this->lang;
        }
        if (isset($this->_usedProperties['dbalConnection'])) {
            $output['dbal_connection'] = $this->dbalConnection;
        }
        if (isset($this->_usedProperties['setupOptions'])) {
            $output['setup_options'] = $this->setupOptions->toArray();
        }

        return $output;
    }

}
