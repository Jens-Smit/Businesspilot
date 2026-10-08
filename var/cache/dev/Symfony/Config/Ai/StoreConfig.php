<?php

namespace Symfony\Config\Ai;

require_once __DIR__.\DIRECTORY_SEPARATOR.'Store'.\DIRECTORY_SEPARATOR.'AzuresearchConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Store'.\DIRECTORY_SEPARATOR.'CacheConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Store'.\DIRECTORY_SEPARATOR.'ChromadbConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Store'.\DIRECTORY_SEPARATOR.'ClickhouseConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Store'.\DIRECTORY_SEPARATOR.'CloudflareConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Store'.\DIRECTORY_SEPARATOR.'ElasticsearchConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Store'.\DIRECTORY_SEPARATOR.'ManticoresearchConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Store'.\DIRECTORY_SEPARATOR.'MariadbConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Store'.\DIRECTORY_SEPARATOR.'MeilisearchConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Store'.\DIRECTORY_SEPARATOR.'MemoryConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Store'.\DIRECTORY_SEPARATOR.'MilvusConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Store'.\DIRECTORY_SEPARATOR.'MongodbConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Store'.\DIRECTORY_SEPARATOR.'Neo4jConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Store'.\DIRECTORY_SEPARATOR.'OpensearchConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Store'.\DIRECTORY_SEPARATOR.'PineconeConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Store'.\DIRECTORY_SEPARATOR.'PostgresConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Store'.\DIRECTORY_SEPARATOR.'QdrantConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Store'.\DIRECTORY_SEPARATOR.'RedisConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Store'.\DIRECTORY_SEPARATOR.'S3vectorsConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Store'.\DIRECTORY_SEPARATOR.'SqliteConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Store'.\DIRECTORY_SEPARATOR.'SupabaseConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Store'.\DIRECTORY_SEPARATOR.'SurrealdbConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Store'.\DIRECTORY_SEPARATOR.'TypesenseConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Store'.\DIRECTORY_SEPARATOR.'WeaviateConfig.php';
require_once __DIR__.\DIRECTORY_SEPARATOR.'Store'.\DIRECTORY_SEPARATOR.'VektorConfig.php';

use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class StoreConfig 
{
    private $azuresearch;
    private $cache;
    private $chromadb;
    private $clickhouse;
    private $cloudflare;
    private $elasticsearch;
    private $manticoresearch;
    private $mariadb;
    private $meilisearch;
    private $memory;
    private $milvus;
    private $mongodb;
    private $neo4j;
    private $opensearch;
    private $pinecone;
    private $postgres;
    private $qdrant;
    private $redis;
    private $s3vectors;
    private $sqlite;
    private $supabase;
    private $surrealdb;
    private $typesense;
    private $weaviate;
    private $vektor;
    private $_usedProperties = [];

    public function azuresearch(string $name, array $value = []): \Symfony\Config\Ai\Store\AzuresearchConfig
    {
        if (!isset($this->azuresearch[$name])) {
            $this->_usedProperties['azuresearch'] = true;
            $this->azuresearch[$name] = new \Symfony\Config\Ai\Store\AzuresearchConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "azuresearch()" has already been initialized. You cannot pass values the second time you call azuresearch().');
        }

        return $this->azuresearch[$name];
    }

    public function cache(string $name, array $value = []): \Symfony\Config\Ai\Store\CacheConfig
    {
        if (!isset($this->cache[$name])) {
            $this->_usedProperties['cache'] = true;
            $this->cache[$name] = new \Symfony\Config\Ai\Store\CacheConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "cache()" has already been initialized. You cannot pass values the second time you call cache().');
        }

        return $this->cache[$name];
    }

    public function chromadb(string $name, array $value = []): \Symfony\Config\Ai\Store\ChromadbConfig
    {
        if (!isset($this->chromadb[$name])) {
            $this->_usedProperties['chromadb'] = true;
            $this->chromadb[$name] = new \Symfony\Config\Ai\Store\ChromadbConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "chromadb()" has already been initialized. You cannot pass values the second time you call chromadb().');
        }

        return $this->chromadb[$name];
    }

    public function clickhouse(string $name, array $value = []): \Symfony\Config\Ai\Store\ClickhouseConfig
    {
        if (!isset($this->clickhouse[$name])) {
            $this->_usedProperties['clickhouse'] = true;
            $this->clickhouse[$name] = new \Symfony\Config\Ai\Store\ClickhouseConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "clickhouse()" has already been initialized. You cannot pass values the second time you call clickhouse().');
        }

        return $this->clickhouse[$name];
    }

    public function cloudflare(string $name, array $value = []): \Symfony\Config\Ai\Store\CloudflareConfig
    {
        if (!isset($this->cloudflare[$name])) {
            $this->_usedProperties['cloudflare'] = true;
            $this->cloudflare[$name] = new \Symfony\Config\Ai\Store\CloudflareConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "cloudflare()" has already been initialized. You cannot pass values the second time you call cloudflare().');
        }

        return $this->cloudflare[$name];
    }

    public function elasticsearch(string $name, array $value = []): \Symfony\Config\Ai\Store\ElasticsearchConfig
    {
        if (!isset($this->elasticsearch[$name])) {
            $this->_usedProperties['elasticsearch'] = true;
            $this->elasticsearch[$name] = new \Symfony\Config\Ai\Store\ElasticsearchConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "elasticsearch()" has already been initialized. You cannot pass values the second time you call elasticsearch().');
        }

        return $this->elasticsearch[$name];
    }

    public function manticoresearch(string $name, array $value = []): \Symfony\Config\Ai\Store\ManticoresearchConfig
    {
        if (!isset($this->manticoresearch[$name])) {
            $this->_usedProperties['manticoresearch'] = true;
            $this->manticoresearch[$name] = new \Symfony\Config\Ai\Store\ManticoresearchConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "manticoresearch()" has already been initialized. You cannot pass values the second time you call manticoresearch().');
        }

        return $this->manticoresearch[$name];
    }

    public function mariadb(string $name, array $value = []): \Symfony\Config\Ai\Store\MariadbConfig
    {
        if (!isset($this->mariadb[$name])) {
            $this->_usedProperties['mariadb'] = true;
            $this->mariadb[$name] = new \Symfony\Config\Ai\Store\MariadbConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "mariadb()" has already been initialized. You cannot pass values the second time you call mariadb().');
        }

        return $this->mariadb[$name];
    }

    public function meilisearch(string $name, array $value = []): \Symfony\Config\Ai\Store\MeilisearchConfig
    {
        if (!isset($this->meilisearch[$name])) {
            $this->_usedProperties['meilisearch'] = true;
            $this->meilisearch[$name] = new \Symfony\Config\Ai\Store\MeilisearchConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "meilisearch()" has already been initialized. You cannot pass values the second time you call meilisearch().');
        }

        return $this->meilisearch[$name];
    }

    public function memory(string $name, array $value = []): \Symfony\Config\Ai\Store\MemoryConfig
    {
        if (!isset($this->memory[$name])) {
            $this->_usedProperties['memory'] = true;
            $this->memory[$name] = new \Symfony\Config\Ai\Store\MemoryConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "memory()" has already been initialized. You cannot pass values the second time you call memory().');
        }

        return $this->memory[$name];
    }

    public function milvus(string $name, array $value = []): \Symfony\Config\Ai\Store\MilvusConfig
    {
        if (!isset($this->milvus[$name])) {
            $this->_usedProperties['milvus'] = true;
            $this->milvus[$name] = new \Symfony\Config\Ai\Store\MilvusConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "milvus()" has already been initialized. You cannot pass values the second time you call milvus().');
        }

        return $this->milvus[$name];
    }

    public function mongodb(string $name, array $value = []): \Symfony\Config\Ai\Store\MongodbConfig
    {
        if (!isset($this->mongodb[$name])) {
            $this->_usedProperties['mongodb'] = true;
            $this->mongodb[$name] = new \Symfony\Config\Ai\Store\MongodbConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "mongodb()" has already been initialized. You cannot pass values the second time you call mongodb().');
        }

        return $this->mongodb[$name];
    }

    public function neo4j(string $name, array $value = []): \Symfony\Config\Ai\Store\Neo4jConfig
    {
        if (!isset($this->neo4j[$name])) {
            $this->_usedProperties['neo4j'] = true;
            $this->neo4j[$name] = new \Symfony\Config\Ai\Store\Neo4jConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "neo4j()" has already been initialized. You cannot pass values the second time you call neo4j().');
        }

        return $this->neo4j[$name];
    }

    public function opensearch(string $name, array $value = []): \Symfony\Config\Ai\Store\OpensearchConfig
    {
        if (!isset($this->opensearch[$name])) {
            $this->_usedProperties['opensearch'] = true;
            $this->opensearch[$name] = new \Symfony\Config\Ai\Store\OpensearchConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "opensearch()" has already been initialized. You cannot pass values the second time you call opensearch().');
        }

        return $this->opensearch[$name];
    }

    public function pinecone(string $name, array $value = []): \Symfony\Config\Ai\Store\PineconeConfig
    {
        if (!isset($this->pinecone[$name])) {
            $this->_usedProperties['pinecone'] = true;
            $this->pinecone[$name] = new \Symfony\Config\Ai\Store\PineconeConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "pinecone()" has already been initialized. You cannot pass values the second time you call pinecone().');
        }

        return $this->pinecone[$name];
    }

    public function postgres(string $name, array $value = []): \Symfony\Config\Ai\Store\PostgresConfig
    {
        if (!isset($this->postgres[$name])) {
            $this->_usedProperties['postgres'] = true;
            $this->postgres[$name] = new \Symfony\Config\Ai\Store\PostgresConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "postgres()" has already been initialized. You cannot pass values the second time you call postgres().');
        }

        return $this->postgres[$name];
    }

    public function qdrant(string $name, array $value = []): \Symfony\Config\Ai\Store\QdrantConfig
    {
        if (!isset($this->qdrant[$name])) {
            $this->_usedProperties['qdrant'] = true;
            $this->qdrant[$name] = new \Symfony\Config\Ai\Store\QdrantConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "qdrant()" has already been initialized. You cannot pass values the second time you call qdrant().');
        }

        return $this->qdrant[$name];
    }

    public function redis(string $name, array $value = []): \Symfony\Config\Ai\Store\RedisConfig
    {
        if (!isset($this->redis[$name])) {
            $this->_usedProperties['redis'] = true;
            $this->redis[$name] = new \Symfony\Config\Ai\Store\RedisConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "redis()" has already been initialized. You cannot pass values the second time you call redis().');
        }

        return $this->redis[$name];
    }

    public function s3vectors(string $name, array $value = []): \Symfony\Config\Ai\Store\S3vectorsConfig
    {
        if (!isset($this->s3vectors[$name])) {
            $this->_usedProperties['s3vectors'] = true;
            $this->s3vectors[$name] = new \Symfony\Config\Ai\Store\S3vectorsConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "s3vectors()" has already been initialized. You cannot pass values the second time you call s3vectors().');
        }

        return $this->s3vectors[$name];
    }

    public function sqlite(string $name, array $value = []): \Symfony\Config\Ai\Store\SqliteConfig
    {
        if (!isset($this->sqlite[$name])) {
            $this->_usedProperties['sqlite'] = true;
            $this->sqlite[$name] = new \Symfony\Config\Ai\Store\SqliteConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "sqlite()" has already been initialized. You cannot pass values the second time you call sqlite().');
        }

        return $this->sqlite[$name];
    }

    public function supabase(string $name, array $value = []): \Symfony\Config\Ai\Store\SupabaseConfig
    {
        if (!isset($this->supabase[$name])) {
            $this->_usedProperties['supabase'] = true;
            $this->supabase[$name] = new \Symfony\Config\Ai\Store\SupabaseConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "supabase()" has already been initialized. You cannot pass values the second time you call supabase().');
        }

        return $this->supabase[$name];
    }

    public function surrealdb(string $name, array $value = []): \Symfony\Config\Ai\Store\SurrealdbConfig
    {
        if (!isset($this->surrealdb[$name])) {
            $this->_usedProperties['surrealdb'] = true;
            $this->surrealdb[$name] = new \Symfony\Config\Ai\Store\SurrealdbConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "surrealdb()" has already been initialized. You cannot pass values the second time you call surrealdb().');
        }

        return $this->surrealdb[$name];
    }

    public function typesense(string $name, array $value = []): \Symfony\Config\Ai\Store\TypesenseConfig
    {
        if (!isset($this->typesense[$name])) {
            $this->_usedProperties['typesense'] = true;
            $this->typesense[$name] = new \Symfony\Config\Ai\Store\TypesenseConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "typesense()" has already been initialized. You cannot pass values the second time you call typesense().');
        }

        return $this->typesense[$name];
    }

    public function weaviate(string $name, array $value = []): \Symfony\Config\Ai\Store\WeaviateConfig
    {
        if (!isset($this->weaviate[$name])) {
            $this->_usedProperties['weaviate'] = true;
            $this->weaviate[$name] = new \Symfony\Config\Ai\Store\WeaviateConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "weaviate()" has already been initialized. You cannot pass values the second time you call weaviate().');
        }

        return $this->weaviate[$name];
    }

    public function vektor(string $name, array $value = []): \Symfony\Config\Ai\Store\VektorConfig
    {
        if (!isset($this->vektor[$name])) {
            $this->_usedProperties['vektor'] = true;
            $this->vektor[$name] = new \Symfony\Config\Ai\Store\VektorConfig($value);
        } elseif (1 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "vektor()" has already been initialized. You cannot pass values the second time you call vektor().');
        }

        return $this->vektor[$name];
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('azuresearch', $config)) {
            $this->_usedProperties['azuresearch'] = true;
            $this->azuresearch = array_map(fn ($v) => new \Symfony\Config\Ai\Store\AzuresearchConfig($v), $config['azuresearch']);
            unset($config['azuresearch']);
        }

        if (array_key_exists('cache', $config)) {
            $this->_usedProperties['cache'] = true;
            $this->cache = array_map(fn ($v) => new \Symfony\Config\Ai\Store\CacheConfig($v), $config['cache']);
            unset($config['cache']);
        }

        if (array_key_exists('chromadb', $config)) {
            $this->_usedProperties['chromadb'] = true;
            $this->chromadb = array_map(fn ($v) => new \Symfony\Config\Ai\Store\ChromadbConfig($v), $config['chromadb']);
            unset($config['chromadb']);
        }

        if (array_key_exists('clickhouse', $config)) {
            $this->_usedProperties['clickhouse'] = true;
            $this->clickhouse = array_map(fn ($v) => new \Symfony\Config\Ai\Store\ClickhouseConfig($v), $config['clickhouse']);
            unset($config['clickhouse']);
        }

        if (array_key_exists('cloudflare', $config)) {
            $this->_usedProperties['cloudflare'] = true;
            $this->cloudflare = array_map(fn ($v) => new \Symfony\Config\Ai\Store\CloudflareConfig($v), $config['cloudflare']);
            unset($config['cloudflare']);
        }

        if (array_key_exists('elasticsearch', $config)) {
            $this->_usedProperties['elasticsearch'] = true;
            $this->elasticsearch = array_map(fn ($v) => new \Symfony\Config\Ai\Store\ElasticsearchConfig($v), $config['elasticsearch']);
            unset($config['elasticsearch']);
        }

        if (array_key_exists('manticoresearch', $config)) {
            $this->_usedProperties['manticoresearch'] = true;
            $this->manticoresearch = array_map(fn ($v) => new \Symfony\Config\Ai\Store\ManticoresearchConfig($v), $config['manticoresearch']);
            unset($config['manticoresearch']);
        }

        if (array_key_exists('mariadb', $config)) {
            $this->_usedProperties['mariadb'] = true;
            $this->mariadb = array_map(fn ($v) => new \Symfony\Config\Ai\Store\MariadbConfig($v), $config['mariadb']);
            unset($config['mariadb']);
        }

        if (array_key_exists('meilisearch', $config)) {
            $this->_usedProperties['meilisearch'] = true;
            $this->meilisearch = array_map(fn ($v) => new \Symfony\Config\Ai\Store\MeilisearchConfig($v), $config['meilisearch']);
            unset($config['meilisearch']);
        }

        if (array_key_exists('memory', $config)) {
            $this->_usedProperties['memory'] = true;
            $this->memory = array_map(fn ($v) => new \Symfony\Config\Ai\Store\MemoryConfig($v), $config['memory']);
            unset($config['memory']);
        }

        if (array_key_exists('milvus', $config)) {
            $this->_usedProperties['milvus'] = true;
            $this->milvus = array_map(fn ($v) => new \Symfony\Config\Ai\Store\MilvusConfig($v), $config['milvus']);
            unset($config['milvus']);
        }

        if (array_key_exists('mongodb', $config)) {
            $this->_usedProperties['mongodb'] = true;
            $this->mongodb = array_map(fn ($v) => new \Symfony\Config\Ai\Store\MongodbConfig($v), $config['mongodb']);
            unset($config['mongodb']);
        }

        if (array_key_exists('neo4j', $config)) {
            $this->_usedProperties['neo4j'] = true;
            $this->neo4j = array_map(fn ($v) => new \Symfony\Config\Ai\Store\Neo4jConfig($v), $config['neo4j']);
            unset($config['neo4j']);
        }

        if (array_key_exists('opensearch', $config)) {
            $this->_usedProperties['opensearch'] = true;
            $this->opensearch = array_map(fn ($v) => new \Symfony\Config\Ai\Store\OpensearchConfig($v), $config['opensearch']);
            unset($config['opensearch']);
        }

        if (array_key_exists('pinecone', $config)) {
            $this->_usedProperties['pinecone'] = true;
            $this->pinecone = array_map(fn ($v) => new \Symfony\Config\Ai\Store\PineconeConfig($v), $config['pinecone']);
            unset($config['pinecone']);
        }

        if (array_key_exists('postgres', $config)) {
            $this->_usedProperties['postgres'] = true;
            $this->postgres = array_map(fn ($v) => new \Symfony\Config\Ai\Store\PostgresConfig($v), $config['postgres']);
            unset($config['postgres']);
        }

        if (array_key_exists('qdrant', $config)) {
            $this->_usedProperties['qdrant'] = true;
            $this->qdrant = array_map(fn ($v) => new \Symfony\Config\Ai\Store\QdrantConfig($v), $config['qdrant']);
            unset($config['qdrant']);
        }

        if (array_key_exists('redis', $config)) {
            $this->_usedProperties['redis'] = true;
            $this->redis = array_map(fn ($v) => new \Symfony\Config\Ai\Store\RedisConfig($v), $config['redis']);
            unset($config['redis']);
        }

        if (array_key_exists('s3vectors', $config)) {
            $this->_usedProperties['s3vectors'] = true;
            $this->s3vectors = array_map(fn ($v) => new \Symfony\Config\Ai\Store\S3vectorsConfig($v), $config['s3vectors']);
            unset($config['s3vectors']);
        }

        if (array_key_exists('sqlite', $config)) {
            $this->_usedProperties['sqlite'] = true;
            $this->sqlite = array_map(fn ($v) => new \Symfony\Config\Ai\Store\SqliteConfig($v), $config['sqlite']);
            unset($config['sqlite']);
        }

        if (array_key_exists('supabase', $config)) {
            $this->_usedProperties['supabase'] = true;
            $this->supabase = array_map(fn ($v) => new \Symfony\Config\Ai\Store\SupabaseConfig($v), $config['supabase']);
            unset($config['supabase']);
        }

        if (array_key_exists('surrealdb', $config)) {
            $this->_usedProperties['surrealdb'] = true;
            $this->surrealdb = array_map(fn ($v) => new \Symfony\Config\Ai\Store\SurrealdbConfig($v), $config['surrealdb']);
            unset($config['surrealdb']);
        }

        if (array_key_exists('typesense', $config)) {
            $this->_usedProperties['typesense'] = true;
            $this->typesense = array_map(fn ($v) => new \Symfony\Config\Ai\Store\TypesenseConfig($v), $config['typesense']);
            unset($config['typesense']);
        }

        if (array_key_exists('weaviate', $config)) {
            $this->_usedProperties['weaviate'] = true;
            $this->weaviate = array_map(fn ($v) => new \Symfony\Config\Ai\Store\WeaviateConfig($v), $config['weaviate']);
            unset($config['weaviate']);
        }

        if (array_key_exists('vektor', $config)) {
            $this->_usedProperties['vektor'] = true;
            $this->vektor = array_map(fn ($v) => new \Symfony\Config\Ai\Store\VektorConfig($v), $config['vektor']);
            unset($config['vektor']);
        }

        if ($config) {
            throw new InvalidConfigurationException(sprintf('The following keys are not supported by "%s": ', __CLASS__).implode(', ', array_keys($config)));
        }
    }

    public function toArray(): array
    {
        $output = [];
        if (isset($this->_usedProperties['azuresearch'])) {
            $output['azuresearch'] = array_map(fn ($v) => $v->toArray(), $this->azuresearch);
        }
        if (isset($this->_usedProperties['cache'])) {
            $output['cache'] = array_map(fn ($v) => $v->toArray(), $this->cache);
        }
        if (isset($this->_usedProperties['chromadb'])) {
            $output['chromadb'] = array_map(fn ($v) => $v->toArray(), $this->chromadb);
        }
        if (isset($this->_usedProperties['clickhouse'])) {
            $output['clickhouse'] = array_map(fn ($v) => $v->toArray(), $this->clickhouse);
        }
        if (isset($this->_usedProperties['cloudflare'])) {
            $output['cloudflare'] = array_map(fn ($v) => $v->toArray(), $this->cloudflare);
        }
        if (isset($this->_usedProperties['elasticsearch'])) {
            $output['elasticsearch'] = array_map(fn ($v) => $v->toArray(), $this->elasticsearch);
        }
        if (isset($this->_usedProperties['manticoresearch'])) {
            $output['manticoresearch'] = array_map(fn ($v) => $v->toArray(), $this->manticoresearch);
        }
        if (isset($this->_usedProperties['mariadb'])) {
            $output['mariadb'] = array_map(fn ($v) => $v->toArray(), $this->mariadb);
        }
        if (isset($this->_usedProperties['meilisearch'])) {
            $output['meilisearch'] = array_map(fn ($v) => $v->toArray(), $this->meilisearch);
        }
        if (isset($this->_usedProperties['memory'])) {
            $output['memory'] = array_map(fn ($v) => $v->toArray(), $this->memory);
        }
        if (isset($this->_usedProperties['milvus'])) {
            $output['milvus'] = array_map(fn ($v) => $v->toArray(), $this->milvus);
        }
        if (isset($this->_usedProperties['mongodb'])) {
            $output['mongodb'] = array_map(fn ($v) => $v->toArray(), $this->mongodb);
        }
        if (isset($this->_usedProperties['neo4j'])) {
            $output['neo4j'] = array_map(fn ($v) => $v->toArray(), $this->neo4j);
        }
        if (isset($this->_usedProperties['opensearch'])) {
            $output['opensearch'] = array_map(fn ($v) => $v->toArray(), $this->opensearch);
        }
        if (isset($this->_usedProperties['pinecone'])) {
            $output['pinecone'] = array_map(fn ($v) => $v->toArray(), $this->pinecone);
        }
        if (isset($this->_usedProperties['postgres'])) {
            $output['postgres'] = array_map(fn ($v) => $v->toArray(), $this->postgres);
        }
        if (isset($this->_usedProperties['qdrant'])) {
            $output['qdrant'] = array_map(fn ($v) => $v->toArray(), $this->qdrant);
        }
        if (isset($this->_usedProperties['redis'])) {
            $output['redis'] = array_map(fn ($v) => $v->toArray(), $this->redis);
        }
        if (isset($this->_usedProperties['s3vectors'])) {
            $output['s3vectors'] = array_map(fn ($v) => $v->toArray(), $this->s3vectors);
        }
        if (isset($this->_usedProperties['sqlite'])) {
            $output['sqlite'] = array_map(fn ($v) => $v->toArray(), $this->sqlite);
        }
        if (isset($this->_usedProperties['supabase'])) {
            $output['supabase'] = array_map(fn ($v) => $v->toArray(), $this->supabase);
        }
        if (isset($this->_usedProperties['surrealdb'])) {
            $output['surrealdb'] = array_map(fn ($v) => $v->toArray(), $this->surrealdb);
        }
        if (isset($this->_usedProperties['typesense'])) {
            $output['typesense'] = array_map(fn ($v) => $v->toArray(), $this->typesense);
        }
        if (isset($this->_usedProperties['weaviate'])) {
            $output['weaviate'] = array_map(fn ($v) => $v->toArray(), $this->weaviate);
        }
        if (isset($this->_usedProperties['vektor'])) {
            $output['vektor'] = array_map(fn ($v) => $v->toArray(), $this->vektor);
        }

        return $output;
    }

}
