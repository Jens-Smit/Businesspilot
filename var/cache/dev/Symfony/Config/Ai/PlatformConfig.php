<?php

namespace Symfony\Config\Ai;

require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'AlbertConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'AmazeeaiConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'AnthropicConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'AzureConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'BedrockConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'CacheConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'CartesiaConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'CerebrasConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'CohereConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'DecartConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'DeepgramConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'DeepseekConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'DockermodelrunnerConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'EdenaiConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'ElevenlabsConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'FailoverConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'FireworksConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'GeminiConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'GenericConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'HiggsfieldConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'HuggingfaceConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'LmstudioConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'MinimaxConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'MistralConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'OllamaConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'OpenaiConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'OpenresponsesConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'OpenrouterConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'OvhConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'PerplexityConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'ScalewayConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'TogetherConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'TransformersphpConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'TypesafeConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'VeniceConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'VertexaiConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Platform'.\DIRECTORY_SEPARATOR.'VoyageConfig.php';

use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class PlatformConfig 
{
    private $albert;
    private $amazeeai;
    private $anthropic;
    private $azure;
    private $bedrock;
    private $cache;
    private $cartesia;
    private $cerebras;
    private $cohere;
    private $decart;
    private $deepgram;
    private $deepseek;
    private $dockermodelrunner;
    private $edenai;
    private $elevenlabs;
    private $failover;
    private $fireworks;
    private $gemini;
    private $generic;
    private $higgsfield;
    private $huggingface;
    private $lmstudio;
    private $minimax;
    private $mistral;
    private $ollama;
    private $openai;
    private $openresponses;
    private $openrouter;
    private $ovh;
    private $perplexity;
    private $scaleway;
    private $together;
    private $transformersphp;
    private $typesafe;
    private $venice;
    private $vertexai;
    private $voyage;
    private $_usedProperties = [];

    public function albert(array $value = []): \Symfony\Config\Ai\Platform\AlbertConfig
    {
        if (null === $this->albert) {
            $this->_usedProperties['albert'] = true;
            $this->albert = new \Symfony\Config\Ai\Platform\AlbertConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "albert()" has already been initialized. You cannot pass values the second time you call albert().');
        }

        return $this->albert;
    }

    public function amazeeai(array $value = []): \Symfony\Config\Ai\Platform\AmazeeaiConfig
    {
        if (null === $this->amazeeai) {
            $this->_usedProperties['amazeeai'] = true;
            $this->amazeeai = new \Symfony\Config\Ai\Platform\AmazeeaiConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "amazeeai()" has already been initialized. You cannot pass values the second time you call amazeeai().');
        }

        return $this->amazeeai;
    }

    public function anthropic(array $value = []): \Symfony\Config\Ai\Platform\AnthropicConfig
    {
        if (null === $this->anthropic) {
            $this->_usedProperties['anthropic'] = true;
            $this->anthropic = new \Symfony\Config\Ai\Platform\AnthropicConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "anthropic()" has already been initialized. You cannot pass values the second time you call anthropic().');
        }

        return $this->anthropic;
    }

    public function azure(string $name, array $value = []): \Symfony\Config\Ai\Platform\AzureConfig
    {
        if (!isset($this->azure[$name])) {
            $this->_usedProperties['azure'] = true;
            $this->azure[$name] = new \Symfony\Config\Ai\Platform\AzureConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "azure()" has already been initialized. You cannot pass values the second time you call azure().');
        }

        return $this->azure[$name];
    }

    public function bedrock(string $name, array $value = []): \Symfony\Config\Ai\Platform\BedrockConfig
    {
        if (!isset($this->bedrock[$name])) {
            $this->_usedProperties['bedrock'] = true;
            $this->bedrock[$name] = new \Symfony\Config\Ai\Platform\BedrockConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "bedrock()" has already been initialized. You cannot pass values the second time you call bedrock().');
        }

        return $this->bedrock[$name];
    }

    public function cache(string $name, array $value = []): \Symfony\Config\Ai\Platform\CacheConfig
    {
        if (!isset($this->cache[$name])) {
            $this->_usedProperties['cache'] = true;
            $this->cache[$name] = new \Symfony\Config\Ai\Platform\CacheConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "cache()" has already been initialized. You cannot pass values the second time you call cache().');
        }

        return $this->cache[$name];
    }

    public function cartesia(array $value = []): \Symfony\Config\Ai\Platform\CartesiaConfig
    {
        if (null === $this->cartesia) {
            $this->_usedProperties['cartesia'] = true;
            $this->cartesia = new \Symfony\Config\Ai\Platform\CartesiaConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "cartesia()" has already been initialized. You cannot pass values the second time you call cartesia().');
        }

        return $this->cartesia;
    }

    public function cerebras(array $value = []): \Symfony\Config\Ai\Platform\CerebrasConfig
    {
        if (null === $this->cerebras) {
            $this->_usedProperties['cerebras'] = true;
            $this->cerebras = new \Symfony\Config\Ai\Platform\CerebrasConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "cerebras()" has already been initialized. You cannot pass values the second time you call cerebras().');
        }

        return $this->cerebras;
    }

    public function cohere(array $value = []): \Symfony\Config\Ai\Platform\CohereConfig
    {
        if (null === $this->cohere) {
            $this->_usedProperties['cohere'] = true;
            $this->cohere = new \Symfony\Config\Ai\Platform\CohereConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "cohere()" has already been initialized. You cannot pass values the second time you call cohere().');
        }

        return $this->cohere;
    }

    public function decart(array $value = []): \Symfony\Config\Ai\Platform\DecartConfig
    {
        if (null === $this->decart) {
            $this->_usedProperties['decart'] = true;
            $this->decart = new \Symfony\Config\Ai\Platform\DecartConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "decart()" has already been initialized. You cannot pass values the second time you call decart().');
        }

        return $this->decart;
    }

    public function deepgram(array $value = []): \Symfony\Config\Ai\Platform\DeepgramConfig
    {
        if (null === $this->deepgram) {
            $this->_usedProperties['deepgram'] = true;
            $this->deepgram = new \Symfony\Config\Ai\Platform\DeepgramConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "deepgram()" has already been initialized. You cannot pass values the second time you call deepgram().');
        }

        return $this->deepgram;
    }

    public function deepseek(array $value = []): \Symfony\Config\Ai\Platform\DeepseekConfig
    {
        if (null === $this->deepseek) {
            $this->_usedProperties['deepseek'] = true;
            $this->deepseek = new \Symfony\Config\Ai\Platform\DeepseekConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "deepseek()" has already been initialized. You cannot pass values the second time you call deepseek().');
        }

        return $this->deepseek;
    }

    public function dockermodelrunner(array $value = []): \Symfony\Config\Ai\Platform\DockermodelrunnerConfig
    {
        if (null === $this->dockermodelrunner) {
            $this->_usedProperties['dockermodelrunner'] = true;
            $this->dockermodelrunner = new \Symfony\Config\Ai\Platform\DockermodelrunnerConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "dockermodelrunner()" has already been initialized. You cannot pass values the second time you call dockermodelrunner().');
        }

        return $this->dockermodelrunner;
    }

    public function edenai(array $value = []): \Symfony\Config\Ai\Platform\EdenaiConfig
    {
        if (null === $this->edenai) {
            $this->_usedProperties['edenai'] = true;
            $this->edenai = new \Symfony\Config\Ai\Platform\EdenaiConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "edenai()" has already been initialized. You cannot pass values the second time you call edenai().');
        }

        return $this->edenai;
    }

    public function elevenlabs(array $value = []): \Symfony\Config\Ai\Platform\ElevenlabsConfig
    {
        if (null === $this->elevenlabs) {
            $this->_usedProperties['elevenlabs'] = true;
            $this->elevenlabs = new \Symfony\Config\Ai\Platform\ElevenlabsConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "elevenlabs()" has already been initialized. You cannot pass values the second time you call elevenlabs().');
        }

        return $this->elevenlabs;
    }

    public function failover(string $name, array $value = []): \Symfony\Config\Ai\Platform\FailoverConfig
    {
        if (!isset($this->failover[$name])) {
            $this->_usedProperties['failover'] = true;
            $this->failover[$name] = new \Symfony\Config\Ai\Platform\FailoverConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "failover()" has already been initialized. You cannot pass values the second time you call failover().');
        }

        return $this->failover[$name];
    }

    public function fireworks(array $value = []): \Symfony\Config\Ai\Platform\FireworksConfig
    {
        if (null === $this->fireworks) {
            $this->_usedProperties['fireworks'] = true;
            $this->fireworks = new \Symfony\Config\Ai\Platform\FireworksConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "fireworks()" has already been initialized. You cannot pass values the second time you call fireworks().');
        }

        return $this->fireworks;
    }

    public function gemini(array $value = []): \Symfony\Config\Ai\Platform\GeminiConfig
    {
        if (null === $this->gemini) {
            $this->_usedProperties['gemini'] = true;
            $this->gemini = new \Symfony\Config\Ai\Platform\GeminiConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "gemini()" has already been initialized. You cannot pass values the second time you call gemini().');
        }

        return $this->gemini;
    }

    public function generic(string $name, array $value = []): \Symfony\Config\Ai\Platform\GenericConfig
    {
        if (!isset($this->generic[$name])) {
            $this->_usedProperties['generic'] = true;
            $this->generic[$name] = new \Symfony\Config\Ai\Platform\GenericConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "generic()" has already been initialized. You cannot pass values the second time you call generic().');
        }

        return $this->generic[$name];
    }

    public function higgsfield(array $value = []): \Symfony\Config\Ai\Platform\HiggsfieldConfig
    {
        if (null === $this->higgsfield) {
            $this->_usedProperties['higgsfield'] = true;
            $this->higgsfield = new \Symfony\Config\Ai\Platform\HiggsfieldConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "higgsfield()" has already been initialized. You cannot pass values the second time you call higgsfield().');
        }

        return $this->higgsfield;
    }

    public function huggingface(array $value = []): \Symfony\Config\Ai\Platform\HuggingfaceConfig
    {
        if (null === $this->huggingface) {
            $this->_usedProperties['huggingface'] = true;
            $this->huggingface = new \Symfony\Config\Ai\Platform\HuggingfaceConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "huggingface()" has already been initialized. You cannot pass values the second time you call huggingface().');
        }

        return $this->huggingface;
    }

    public function lmstudio(array $value = []): \Symfony\Config\Ai\Platform\LmstudioConfig
    {
        if (null === $this->lmstudio) {
            $this->_usedProperties['lmstudio'] = true;
            $this->lmstudio = new \Symfony\Config\Ai\Platform\LmstudioConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "lmstudio()" has already been initialized. You cannot pass values the second time you call lmstudio().');
        }

        return $this->lmstudio;
    }

    public function minimax(array $value = []): \Symfony\Config\Ai\Platform\MinimaxConfig
    {
        if (null === $this->minimax) {
            $this->_usedProperties['minimax'] = true;
            $this->minimax = new \Symfony\Config\Ai\Platform\MinimaxConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "minimax()" has already been initialized. You cannot pass values the second time you call minimax().');
        }

        return $this->minimax;
    }

    public function mistral(array $value = []): \Symfony\Config\Ai\Platform\MistralConfig
    {
        if (null === $this->mistral) {
            $this->_usedProperties['mistral'] = true;
            $this->mistral = new \Symfony\Config\Ai\Platform\MistralConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "mistral()" has already been initialized. You cannot pass values the second time you call mistral().');
        }

        return $this->mistral;
    }

    public function ollama(array $value = []): \Symfony\Config\Ai\Platform\OllamaConfig
    {
        if (null === $this->ollama) {
            $this->_usedProperties['ollama'] = true;
            $this->ollama = new \Symfony\Config\Ai\Platform\OllamaConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "ollama()" has already been initialized. You cannot pass values the second time you call ollama().');
        }

        return $this->ollama;
    }

    public function openai(array $value = []): \Symfony\Config\Ai\Platform\OpenaiConfig
    {
        if (null === $this->openai) {
            $this->_usedProperties['openai'] = true;
            $this->openai = new \Symfony\Config\Ai\Platform\OpenaiConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "openai()" has already been initialized. You cannot pass values the second time you call openai().');
        }

        return $this->openai;
    }

    public function openresponses(string $name, array $value = []): \Symfony\Config\Ai\Platform\OpenresponsesConfig
    {
        if (!isset($this->openresponses[$name])) {
            $this->_usedProperties['openresponses'] = true;
            $this->openresponses[$name] = new \Symfony\Config\Ai\Platform\OpenresponsesConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "openresponses()" has already been initialized. You cannot pass values the second time you call openresponses().');
        }

        return $this->openresponses[$name];
    }

    public function openrouter(array $value = []): \Symfony\Config\Ai\Platform\OpenrouterConfig
    {
        if (null === $this->openrouter) {
            $this->_usedProperties['openrouter'] = true;
            $this->openrouter = new \Symfony\Config\Ai\Platform\OpenrouterConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "openrouter()" has already been initialized. You cannot pass values the second time you call openrouter().');
        }

        return $this->openrouter;
    }

    public function ovh(array $value = []): \Symfony\Config\Ai\Platform\OvhConfig
    {
        if (null === $this->ovh) {
            $this->_usedProperties['ovh'] = true;
            $this->ovh = new \Symfony\Config\Ai\Platform\OvhConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "ovh()" has already been initialized. You cannot pass values the second time you call ovh().');
        }

        return $this->ovh;
    }

    public function perplexity(array $value = []): \Symfony\Config\Ai\Platform\PerplexityConfig
    {
        if (null === $this->perplexity) {
            $this->_usedProperties['perplexity'] = true;
            $this->perplexity = new \Symfony\Config\Ai\Platform\PerplexityConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "perplexity()" has already been initialized. You cannot pass values the second time you call perplexity().');
        }

        return $this->perplexity;
    }

    public function scaleway(array $value = []): \Symfony\Config\Ai\Platform\ScalewayConfig
    {
        if (null === $this->scaleway) {
            $this->_usedProperties['scaleway'] = true;
            $this->scaleway = new \Symfony\Config\Ai\Platform\ScalewayConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "scaleway()" has already been initialized. You cannot pass values the second time you call scaleway().');
        }

        return $this->scaleway;
    }

    public function together(array $value = []): \Symfony\Config\Ai\Platform\TogetherConfig
    {
        if (null === $this->together) {
            $this->_usedProperties['together'] = true;
            $this->together = new \Symfony\Config\Ai\Platform\TogetherConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "together()" has already been initialized. You cannot pass values the second time you call together().');
        }

        return $this->together;
    }

    public function transformersphp(array $value = []): \Symfony\Config\Ai\Platform\TransformersphpConfig
    {
        if (null === $this->transformersphp) {
            $this->_usedProperties['transformersphp'] = true;
            $this->transformersphp = new \Symfony\Config\Ai\Platform\TransformersphpConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "transformersphp()" has already been initialized. You cannot pass values the second time you call transformersphp().');
        }

        return $this->transformersphp;
    }

    public function typesafe(array $value = []): \Symfony\Config\Ai\Platform\TypesafeConfig
    {
        if (null === $this->typesafe) {
            $this->_usedProperties['typesafe'] = true;
            $this->typesafe = new \Symfony\Config\Ai\Platform\TypesafeConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "typesafe()" has already been initialized. You cannot pass values the second time you call typesafe().');
        }

        return $this->typesafe;
    }

    public function venice(array $value = []): \Symfony\Config\Ai\Platform\VeniceConfig
    {
        if (null === $this->venice) {
            $this->_usedProperties['venice'] = true;
            $this->venice = new \Symfony\Config\Ai\Platform\VeniceConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "venice()" has already been initialized. You cannot pass values the second time you call venice().');
        }

        return $this->venice;
    }

    public function vertexai(array $value = []): \Symfony\Config\Ai\Platform\VertexaiConfig
    {
        if (null === $this->vertexai) {
            $this->_usedProperties['vertexai'] = true;
            $this->vertexai = new \Symfony\Config\Ai\Platform\VertexaiConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "vertexai()" has already been initialized. You cannot pass values the second time you call vertexai().');
        }

        return $this->vertexai;
    }

    public function voyage(array $value = []): \Symfony\Config\Ai\Platform\VoyageConfig
    {
        if (null === $this->voyage) {
            $this->_usedProperties['voyage'] = true;
            $this->voyage = new \Symfony\Config\Ai\Platform\VoyageConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "voyage()" has already been initialized. You cannot pass values the second time you call voyage().');
        }

        return $this->voyage;
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('albert', $config)) {
            $this->_usedProperties['albert'] = true;
            $this->albert = new \Symfony\Config\Ai\Platform\AlbertConfig($config['albert']);
            unset($config['albert']);
        }

        if (array_key_exists('amazeeai', $config)) {
            $this->_usedProperties['amazeeai'] = true;
            $this->amazeeai = new \Symfony\Config\Ai\Platform\AmazeeaiConfig($config['amazeeai']);
            unset($config['amazeeai']);
        }

        if (array_key_exists('anthropic', $config)) {
            $this->_usedProperties['anthropic'] = true;
            $this->anthropic = new \Symfony\Config\Ai\Platform\AnthropicConfig($config['anthropic']);
            unset($config['anthropic']);
        }

        if (array_key_exists('azure', $config)) {
            $this->_usedProperties['azure'] = true;
            $this->azure = array_map(fn ($v) => new \Symfony\Config\Ai\Platform\AzureConfig($v), $config['azure']);
            unset($config['azure']);
        }

        if (array_key_exists('bedrock', $config)) {
            $this->_usedProperties['bedrock'] = true;
            $this->bedrock = array_map(fn ($v) => new \Symfony\Config\Ai\Platform\BedrockConfig($v), $config['bedrock']);
            unset($config['bedrock']);
        }

        if (array_key_exists('cache', $config)) {
            $this->_usedProperties['cache'] = true;
            $this->cache = array_map(fn ($v) => new \Symfony\Config\Ai\Platform\CacheConfig($v), $config['cache']);
            unset($config['cache']);
        }

        if (array_key_exists('cartesia', $config)) {
            $this->_usedProperties['cartesia'] = true;
            $this->cartesia = new \Symfony\Config\Ai\Platform\CartesiaConfig($config['cartesia']);
            unset($config['cartesia']);
        }

        if (array_key_exists('cerebras', $config)) {
            $this->_usedProperties['cerebras'] = true;
            $this->cerebras = new \Symfony\Config\Ai\Platform\CerebrasConfig($config['cerebras']);
            unset($config['cerebras']);
        }

        if (array_key_exists('cohere', $config)) {
            $this->_usedProperties['cohere'] = true;
            $this->cohere = new \Symfony\Config\Ai\Platform\CohereConfig($config['cohere']);
            unset($config['cohere']);
        }

        if (array_key_exists('decart', $config)) {
            $this->_usedProperties['decart'] = true;
            $this->decart = new \Symfony\Config\Ai\Platform\DecartConfig($config['decart']);
            unset($config['decart']);
        }

        if (array_key_exists('deepgram', $config)) {
            $this->_usedProperties['deepgram'] = true;
            $this->deepgram = new \Symfony\Config\Ai\Platform\DeepgramConfig($config['deepgram']);
            unset($config['deepgram']);
        }

        if (array_key_exists('deepseek', $config)) {
            $this->_usedProperties['deepseek'] = true;
            $this->deepseek = new \Symfony\Config\Ai\Platform\DeepseekConfig($config['deepseek']);
            unset($config['deepseek']);
        }

        if (array_key_exists('dockermodelrunner', $config)) {
            $this->_usedProperties['dockermodelrunner'] = true;
            $this->dockermodelrunner = new \Symfony\Config\Ai\Platform\DockermodelrunnerConfig($config['dockermodelrunner']);
            unset($config['dockermodelrunner']);
        }

        if (array_key_exists('edenai', $config)) {
            $this->_usedProperties['edenai'] = true;
            $this->edenai = new \Symfony\Config\Ai\Platform\EdenaiConfig($config['edenai']);
            unset($config['edenai']);
        }

        if (array_key_exists('elevenlabs', $config)) {
            $this->_usedProperties['elevenlabs'] = true;
            $this->elevenlabs = new \Symfony\Config\Ai\Platform\ElevenlabsConfig($config['elevenlabs']);
            unset($config['elevenlabs']);
        }

        if (array_key_exists('failover', $config)) {
            $this->_usedProperties['failover'] = true;
            $this->failover = array_map(fn ($v) => new \Symfony\Config\Ai\Platform\FailoverConfig($v), $config['failover']);
            unset($config['failover']);
        }

        if (array_key_exists('fireworks', $config)) {
            $this->_usedProperties['fireworks'] = true;
            $this->fireworks = new \Symfony\Config\Ai\Platform\FireworksConfig($config['fireworks']);
            unset($config['fireworks']);
        }

        if (array_key_exists('gemini', $config)) {
            $this->_usedProperties['gemini'] = true;
            $this->gemini = new \Symfony\Config\Ai\Platform\GeminiConfig($config['gemini']);
            unset($config['gemini']);
        }

        if (array_key_exists('generic', $config)) {
            $this->_usedProperties['generic'] = true;
            $this->generic = array_map(fn ($v) => new \Symfony\Config\Ai\Platform\GenericConfig($v), $config['generic']);
            unset($config['generic']);
        }

        if (array_key_exists('higgsfield', $config)) {
            $this->_usedProperties['higgsfield'] = true;
            $this->higgsfield = new \Symfony\Config\Ai\Platform\HiggsfieldConfig($config['higgsfield']);
            unset($config['higgsfield']);
        }

        if (array_key_exists('huggingface', $config)) {
            $this->_usedProperties['huggingface'] = true;
            $this->huggingface = new \Symfony\Config\Ai\Platform\HuggingfaceConfig($config['huggingface']);
            unset($config['huggingface']);
        }

        if (array_key_exists('lmstudio', $config)) {
            $this->_usedProperties['lmstudio'] = true;
            $this->lmstudio = new \Symfony\Config\Ai\Platform\LmstudioConfig($config['lmstudio']);
            unset($config['lmstudio']);
        }

        if (array_key_exists('minimax', $config)) {
            $this->_usedProperties['minimax'] = true;
            $this->minimax = new \Symfony\Config\Ai\Platform\MinimaxConfig($config['minimax']);
            unset($config['minimax']);
        }

        if (array_key_exists('mistral', $config)) {
            $this->_usedProperties['mistral'] = true;
            $this->mistral = new \Symfony\Config\Ai\Platform\MistralConfig($config['mistral']);
            unset($config['mistral']);
        }

        if (array_key_exists('ollama', $config)) {
            $this->_usedProperties['ollama'] = true;
            $this->ollama = new \Symfony\Config\Ai\Platform\OllamaConfig($config['ollama']);
            unset($config['ollama']);
        }

        if (array_key_exists('openai', $config)) {
            $this->_usedProperties['openai'] = true;
            $this->openai = new \Symfony\Config\Ai\Platform\OpenaiConfig($config['openai']);
            unset($config['openai']);
        }

        if (array_key_exists('openresponses', $config)) {
            $this->_usedProperties['openresponses'] = true;
            $this->openresponses = array_map(fn ($v) => new \Symfony\Config\Ai\Platform\OpenresponsesConfig($v), $config['openresponses']);
            unset($config['openresponses']);
        }

        if (array_key_exists('openrouter', $config)) {
            $this->_usedProperties['openrouter'] = true;
            $this->openrouter = new \Symfony\Config\Ai\Platform\OpenrouterConfig($config['openrouter']);
            unset($config['openrouter']);
        }

        if (array_key_exists('ovh', $config)) {
            $this->_usedProperties['ovh'] = true;
            $this->ovh = new \Symfony\Config\Ai\Platform\OvhConfig($config['ovh']);
            unset($config['ovh']);
        }

        if (array_key_exists('perplexity', $config)) {
            $this->_usedProperties['perplexity'] = true;
            $this->perplexity = new \Symfony\Config\Ai\Platform\PerplexityConfig($config['perplexity']);
            unset($config['perplexity']);
        }

        if (array_key_exists('scaleway', $config)) {
            $this->_usedProperties['scaleway'] = true;
            $this->scaleway = new \Symfony\Config\Ai\Platform\ScalewayConfig($config['scaleway']);
            unset($config['scaleway']);
        }

        if (array_key_exists('together', $config)) {
            $this->_usedProperties['together'] = true;
            $this->together = new \Symfony\Config\Ai\Platform\TogetherConfig($config['together']);
            unset($config['together']);
        }

        if (array_key_exists('transformersphp', $config)) {
            $this->_usedProperties['transformersphp'] = true;
            $this->transformersphp = new \Symfony\Config\Ai\Platform\TransformersphpConfig($config['transformersphp']);
            unset($config['transformersphp']);
        }

        if (array_key_exists('typesafe', $config)) {
            $this->_usedProperties['typesafe'] = true;
            $this->typesafe = new \Symfony\Config\Ai\Platform\TypesafeConfig($config['typesafe']);
            unset($config['typesafe']);
        }

        if (array_key_exists('venice', $config)) {
            $this->_usedProperties['venice'] = true;
            $this->venice = new \Symfony\Config\Ai\Platform\VeniceConfig($config['venice']);
            unset($config['venice']);
        }

        if (array_key_exists('vertexai', $config)) {
            $this->_usedProperties['vertexai'] = true;
            $this->vertexai = new \Symfony\Config\Ai\Platform\VertexaiConfig($config['vertexai']);
            unset($config['vertexai']);
        }

        if (array_key_exists('voyage', $config)) {
            $this->_usedProperties['voyage'] = true;
            $this->voyage = new \Symfony\Config\Ai\Platform\VoyageConfig($config['voyage']);
            unset($config['voyage']);
        }

        if ($config) {
            throw new InvalidConfigurationException(sprintf('The following keys are not supported by "%s": ', __CLASS__).implode(', ', array_keys($config)));
        }
    }

    public function toArray(): array
    {
        $output = [];
        if (isset($this->_usedProperties['albert'])) {
            $output['albert'] = $this->albert->toArray();
        }
        if (isset($this->_usedProperties['amazeeai'])) {
            $output['amazeeai'] = $this->amazeeai->toArray();
        }
        if (isset($this->_usedProperties['anthropic'])) {
            $output['anthropic'] = $this->anthropic->toArray();
        }
        if (isset($this->_usedProperties['azure'])) {
            $output['azure'] = array_map(fn ($v) => $v->toArray(), $this->azure);
        }
        if (isset($this->_usedProperties['bedrock'])) {
            $output['bedrock'] = array_map(fn ($v) => $v->toArray(), $this->bedrock);
        }
        if (isset($this->_usedProperties['cache'])) {
            $output['cache'] = array_map(fn ($v) => $v->toArray(), $this->cache);
        }
        if (isset($this->_usedProperties['cartesia'])) {
            $output['cartesia'] = $this->cartesia->toArray();
        }
        if (isset($this->_usedProperties['cerebras'])) {
            $output['cerebras'] = $this->cerebras->toArray();
        }
        if (isset($this->_usedProperties['cohere'])) {
            $output['cohere'] = $this->cohere->toArray();
        }
        if (isset($this->_usedProperties['decart'])) {
            $output['decart'] = $this->decart->toArray();
        }
        if (isset($this->_usedProperties['deepgram'])) {
            $output['deepgram'] = $this->deepgram->toArray();
        }
        if (isset($this->_usedProperties['deepseek'])) {
            $output['deepseek'] = $this->deepseek->toArray();
        }
        if (isset($this->_usedProperties['dockermodelrunner'])) {
            $output['dockermodelrunner'] = $this->dockermodelrunner->toArray();
        }
        if (isset($this->_usedProperties['edenai'])) {
            $output['edenai'] = $this->edenai->toArray();
        }
        if (isset($this->_usedProperties['elevenlabs'])) {
            $output['elevenlabs'] = $this->elevenlabs->toArray();
        }
        if (isset($this->_usedProperties['failover'])) {
            $output['failover'] = array_map(fn ($v) => $v->toArray(), $this->failover);
        }
        if (isset($this->_usedProperties['fireworks'])) {
            $output['fireworks'] = $this->fireworks->toArray();
        }
        if (isset($this->_usedProperties['gemini'])) {
            $output['gemini'] = $this->gemini->toArray();
        }
        if (isset($this->_usedProperties['generic'])) {
            $output['generic'] = array_map(fn ($v) => $v->toArray(), $this->generic);
        }
        if (isset($this->_usedProperties['higgsfield'])) {
            $output['higgsfield'] = $this->higgsfield->toArray();
        }
        if (isset($this->_usedProperties['huggingface'])) {
            $output['huggingface'] = $this->huggingface->toArray();
        }
        if (isset($this->_usedProperties['lmstudio'])) {
            $output['lmstudio'] = $this->lmstudio->toArray();
        }
        if (isset($this->_usedProperties['minimax'])) {
            $output['minimax'] = $this->minimax->toArray();
        }
        if (isset($this->_usedProperties['mistral'])) {
            $output['mistral'] = $this->mistral->toArray();
        }
        if (isset($this->_usedProperties['ollama'])) {
            $output['ollama'] = $this->ollama->toArray();
        }
        if (isset($this->_usedProperties['openai'])) {
            $output['openai'] = $this->openai->toArray();
        }
        if (isset($this->_usedProperties['openresponses'])) {
            $output['openresponses'] = array_map(fn ($v) => $v->toArray(), $this->openresponses);
        }
        if (isset($this->_usedProperties['openrouter'])) {
            $output['openrouter'] = $this->openrouter->toArray();
        }
        if (isset($this->_usedProperties['ovh'])) {
            $output['ovh'] = $this->ovh->toArray();
        }
        if (isset($this->_usedProperties['perplexity'])) {
            $output['perplexity'] = $this->perplexity->toArray();
        }
        if (isset($this->_usedProperties['scaleway'])) {
            $output['scaleway'] = $this->scaleway->toArray();
        }
        if (isset($this->_usedProperties['together'])) {
            $output['together'] = $this->together->toArray();
        }
        if (isset($this->_usedProperties['transformersphp'])) {
            $output['transformersphp'] = $this->transformersphp->toArray();
        }
        if (isset($this->_usedProperties['typesafe'])) {
            $output['typesafe'] = $this->typesafe->toArray();
        }
        if (isset($this->_usedProperties['venice'])) {
            $output['venice'] = $this->venice->toArray();
        }
        if (isset($this->_usedProperties['vertexai'])) {
            $output['vertexai'] = $this->vertexai->toArray();
        }
        if (isset($this->_usedProperties['voyage'])) {
            $output['voyage'] = $this->voyage->toArray();
        }

        return $output;
    }

}
