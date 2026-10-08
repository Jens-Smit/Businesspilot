<?php

namespace Symfony\Config\Ai\Store;

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class VektorConfig 
{
    private $storagePath;
    private $dimensions;
    private $_usedProperties = [];

    /**
     * @default '%kernel.project_dir%/var/share'
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function storagePath($value): static
    {
        $this->_usedProperties['storagePath'] = true;
        $this->storagePath = $value;

        return $this;
    }

    /**
     * @default 1536
     * @param ParamConfigurator|int $value
     * @return $this
     */
    public function dimensions($value): static
    {
        $this->_usedProperties['dimensions'] = true;
        $this->dimensions = $value;

        return $this;
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('storage_path', $config)) {
            $this->_usedProperties['storagePath'] = true;
            $this->storagePath = $config['storage_path'];
            unset($config['storage_path']);
        }

        if (array_key_exists('dimensions', $config)) {
            $this->_usedProperties['dimensions'] = true;
            $this->dimensions = $config['dimensions'];
            unset($config['dimensions']);
        }

        if ($config) {
            throw new InvalidConfigurationException(sprintf('The following keys are not supported by "%s": ', __CLASS__).implode(', ', array_keys($config)));
        }
    }

    public function toArray(): array
    {
        $output = [];
        if (isset($this->_usedProperties['storagePath'])) {
            $output['storage_path'] = $this->storagePath;
        }
        if (isset($this->_usedProperties['dimensions'])) {
            $output['dimensions'] = $this->dimensions;
        }

        return $output;
    }

}
