<?php
namespace PishTop\AI;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registry of supported AI engines, capabilities, endpoints, and curated model presets.
 */
class Providers {

	/**
	 * Return all supported AI provider definitions keyed by slug.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	public static function get_all(): array {
		return [
			'openrouter' => [
				'id'                 => 'openrouter',
				'name'               => 'OpenRouter',
				'protocol'           => 'openai_compat',
				'base_url'           => 'https://openrouter.ai/api/v1',
				'capabilities'       => [ 'embedding', 'ranking' ],
				'supports_models'    => true,
				'requires_key'       => true,
				'key_placeholder'    => 'sk-or-v1-...',
				'default_embedding'  => 'openai/text-embedding-3-small',
				'default_ranking'    => 'google/gemini-2.5-flash',
				'terms_url'          => 'https://openrouter.ai/terms',
				'privacy_url'        => 'https://openrouter.ai/privacy',
				'website_url'        => 'https://openrouter.ai',
				'preset_embeddings'  => [
					[ 'id' => 'openai/text-embedding-3-small', 'name' => 'openai/text-embedding-3-small' ],
					[ 'id' => 'openai/text-embedding-3-large', 'name' => 'openai/text-embedding-3-large' ],
					[ 'id' => 'cohere/embed-english-v3.0', 'name' => 'cohere/embed-english-v3.0' ],
					[ 'id' => 'cohere/embed-multilingual-v3.0', 'name' => 'cohere/embed-multilingual-v3.0' ],
				],
				'preset_rankings'    => [
					[ 'id' => 'google/gemini-2.5-flash', 'name' => 'google/gemini-2.5-flash' ],
					[ 'id' => 'google/gemini-2.5-pro', 'name' => 'google/gemini-2.5-pro' ],
					[ 'id' => 'openai/gpt-4o-mini', 'name' => 'openai/gpt-4o-mini' ],
					[ 'id' => 'meta-llama/llama-3.1-8b-instruct', 'name' => 'meta-llama/llama-3.1-8b-instruct' ],
				],
			],
			'openai' => [
				'id'                 => 'openai',
				'name'               => 'OpenAI Direct',
				'protocol'           => 'openai_compat',
				'base_url'           => 'https://api.openai.com/v1',
				'capabilities'       => [ 'embedding', 'ranking' ],
				'supports_models'    => true,
				'requires_key'       => true,
				'key_placeholder'    => 'sk-...',
				'default_embedding'  => 'text-embedding-3-small',
				'default_ranking'    => 'gpt-4o-mini',
				'terms_url'          => 'https://openai.com/policies/terms-of-use',
				'privacy_url'        => 'https://openai.com/policies/privacy-policy',
				'website_url'        => 'https://api.openai.com',
				'preset_embeddings'  => [
					[ 'id' => 'text-embedding-3-small', 'name' => 'text-embedding-3-small' ],
					[ 'id' => 'text-embedding-3-large', 'name' => 'text-embedding-3-large' ],
					[ 'id' => 'text-embedding-ada-002', 'name' => 'text-embedding-ada-002' ],
				],
				'preset_rankings'    => [
					[ 'id' => 'gpt-4o-mini', 'name' => 'gpt-4o-mini' ],
					[ 'id' => 'gpt-4o', 'name' => 'gpt-4o' ],
					[ 'id' => 'gpt-4.1-mini', 'name' => 'gpt-4.1-mini' ],
					[ 'id' => 'gpt-4.1-nano', 'name' => 'gpt-4.1-nano' ],
				],
			],
			'gemini' => [
				'id'                 => 'gemini',
				'name'               => 'Google Gemini Direct',
				'protocol'           => 'gemini',
				'base_url'           => 'https://generativelanguage.googleapis.com/v1beta',
				'capabilities'       => [ 'embedding', 'ranking' ],
				'supports_models'    => true,
				'requires_key'       => true,
				'key_placeholder'    => 'AIza...',
				'default_embedding'  => 'text-embedding-004',
				'default_ranking'    => 'gemini-2.5-flash',
				'terms_url'          => 'https://ai.google.dev/terms',
				'privacy_url'        => 'https://policies.google.com/privacy',
				'website_url'        => 'https://generativelanguage.googleapis.com',
				'preset_embeddings'  => [
					[ 'id' => 'text-embedding-004', 'name' => 'text-embedding-004' ],
					[ 'id' => 'gemini-embedding-001', 'name' => 'gemini-embedding-001' ],
				],
				'preset_rankings'    => [
					[ 'id' => 'gemini-2.5-flash', 'name' => 'gemini-2.5-flash' ],
					[ 'id' => 'gemini-2.5-pro', 'name' => 'gemini-2.5-pro' ],
					[ 'id' => 'gemini-2.0-flash', 'name' => 'gemini-2.0-flash' ],
				],
			],
			'jina' => [
				'id'                 => 'jina',
				'name'               => 'Jina AI',
				'protocol'           => 'openai_compat',
				'base_url'           => 'https://api.jina.ai/v1',
				'capabilities'       => [ 'embedding' ],
				'supports_models'    => false,
				'requires_key'       => true,
				'key_placeholder'    => 'jina_...',
				'default_embedding'  => 'jina-embeddings-v3',
				'default_ranking'    => '',
				'website_url'        => 'https://jina.ai/',
				'preset_embeddings'  => [
					[ 'id' => 'jina-embeddings-v3', 'name' => 'jina-embeddings-v3' ],
					[ 'id' => 'jina-embeddings-v2-base-en', 'name' => 'jina-embeddings-v2-base-en' ],
					[ 'id' => 'jina-clip-v2', 'name' => 'jina-clip-v2' ],
				],
				'preset_rankings'    => [],
			],
			'voyageai' => [
				'id'                 => 'voyageai',
				'name'               => 'Voyage AI',
				'protocol'           => 'openai_compat',
				'base_url'           => 'https://api.voyageai.com/v1',
				'capabilities'       => [ 'embedding' ],
				'supports_models'    => false,
				'requires_key'       => true,
				'key_placeholder'    => 'pa-...',
				'default_embedding'  => 'voyage-3',
				'default_ranking'    => '',
				'website_url'        => 'https://www.voyageai.com/',
				'preset_embeddings'  => [
					[ 'id' => 'voyage-3-large', 'name' => 'voyage-3-large' ],
					[ 'id' => 'voyage-3', 'name' => 'voyage-3' ],
					[ 'id' => 'voyage-3-lite', 'name' => 'voyage-3-lite' ],
					[ 'id' => 'voyage-multilingual-2', 'name' => 'voyage-multilingual-2' ],
					[ 'id' => 'voyage-code-3', 'name' => 'voyage-code-3' ],
				],
				'preset_rankings'    => [],
			],
			'cohere' => [
				'id'                 => 'cohere',
				'name'               => 'Cohere',
				'protocol'           => 'cohere',
				'base_url'           => 'https://api.cohere.com/v2',
				'models_url'         => 'https://api.cohere.com/v1/models',
				'capabilities'       => [ 'embedding', 'ranking' ],
				'supports_models'    => true,
				'requires_key'       => true,
				'key_placeholder'    => '...',
				'default_embedding'  => 'embed-multilingual-v3.0',
				'default_ranking'    => 'command-r-plus',
				'terms_url'          => 'https://cohere.com/terms-of-use',
				'privacy_url'        => 'https://cohere.com/privacy',
				'website_url'        => 'https://api.cohere.com',
				'preset_embeddings'  => [
					[ 'id' => 'embed-multilingual-v3.0', 'name' => 'embed-multilingual-v3.0' ],
					[ 'id' => 'embed-english-v3.0', 'name' => 'embed-english-v3.0' ],
					[ 'id' => 'embed-v4.0', 'name' => 'embed-v4.0' ],
				],
				'preset_rankings'    => [
					[ 'id' => 'command-r-plus', 'name' => 'command-r-plus' ],
					[ 'id' => 'command-r', 'name' => 'command-r' ],
					[ 'id' => 'command-a-03-2025', 'name' => 'command-a-03-2025' ],
				],
			],
			'groq' => [
				'id'                 => 'groq',
				'name'               => 'Groq',
				'protocol'           => 'openai_compat',
				'base_url'           => 'https://api.groq.com/openai/v1',
				'capabilities'       => [ 'ranking' ],
				'supports_models'    => true,
				'requires_key'       => true,
				'key_placeholder'    => 'gsk_...',
				'default_embedding'  => '',
				'default_ranking'    => 'llama-3.3-70b-versatile',
				'terms_url'          => 'https://groq.com/terms-of-use/',
				'privacy_url'        => 'https://groq.com/privacy-policy/',
				'website_url'        => 'https://api.groq.com',
				'preset_embeddings'  => [],
				'preset_rankings'    => [
					[ 'id' => 'llama-3.3-70b-versatile', 'name' => 'llama-3.3-70b-versatile' ],
					[ 'id' => 'llama-3.1-8b-instant', 'name' => 'llama-3.1-8b-instant' ],
					[ 'id' => 'mixtral-8x7b-32768', 'name' => 'mixtral-8x7b-32768' ],
				],
			],
			'avalai' => [
				'id'                 => 'avalai',
				'name'               => 'AvalAI',
				'protocol'           => 'openai_compat',
				'base_url'           => 'https://api.avalai.ir/v1',
				'capabilities'       => [ 'embedding', 'ranking' ],
				'supports_models'    => true,
				'requires_key'       => true,
				'key_placeholder'    => 'aa-...',
				'default_embedding'  => 'text-embedding-3-small',
				'default_ranking'    => 'gpt-4o-mini',
				'website_url'        => 'https://avalai.ir/',
				'preset_embeddings'  => [
					[ 'id' => 'text-embedding-3-small', 'name' => 'text-embedding-3-small' ],
					[ 'id' => 'text-embedding-3-large', 'name' => 'text-embedding-3-large' ],
				],
				'preset_rankings'    => [
					[ 'id' => 'gpt-4o-mini', 'name' => 'gpt-4o-mini' ],
					[ 'id' => 'gemini-2.5-flash', 'name' => 'gemini-2.5-flash' ],
				],
			],
			'gapgpt' => [
				'id'                 => 'gapgpt',
				'name'               => 'GapGPT',
				'protocol'           => 'openai_compat',
				'base_url'           => 'https://api.gapgpt.app/v1',
				'capabilities'       => [ 'embedding', 'ranking' ],
				'supports_models'    => true,
				'requires_key'       => true,
				'key_placeholder'    => 'sk-...',
				'default_embedding'  => 'text-embedding-3-small',
				'default_ranking'    => 'gpt-4o-mini',
				'website_url'        => 'https://gapgpt.app/',
				'preset_embeddings'  => [
					[ 'id' => 'text-embedding-3-small', 'name' => 'text-embedding-3-small' ],
					[ 'id' => 'text-embedding-3-large', 'name' => 'text-embedding-3-large' ],
				],
				'preset_rankings'    => [
					[ 'id' => 'gpt-4o-mini', 'name' => 'gpt-4o-mini' ],
					[ 'id' => 'gpt-4o', 'name' => 'gpt-4o' ],
				],
			],
			'nvidia' => [
				'id'                 => 'nvidia',
				'name'               => 'NVIDIA NIM',
				'protocol'           => 'openai_compat',
				'base_url'           => 'https://integrate.api.nvidia.com/v1',
				'capabilities'       => [ 'embedding', 'ranking' ],
				'supports_models'    => true,
				'requires_key'       => true,
				'key_placeholder'    => 'nvapi-...',
				'default_embedding'  => 'nvidia/nv-embedqa-e5-v5',
				'default_ranking'    => 'meta/llama-3.1-70b-instruct',
				'website_url'        => 'https://build.nvidia.com/',
				'preset_embeddings'  => [
					[ 'id' => 'nvidia/nv-embedqa-e5-v5', 'name' => 'nvidia/nv-embedqa-e5-v5' ],
					[ 'id' => 'baai/bge-m3', 'name' => 'baai/bge-m3' ],
				],
				'preset_rankings'    => [
					[ 'id' => 'meta/llama-3.1-70b-instruct', 'name' => 'meta/llama-3.1-70b-instruct' ],
					[ 'id' => 'meta/llama-3.1-8b-instruct', 'name' => 'meta/llama-3.1-8b-instruct' ],
				],
			],
			'mistral' => [
				'id'                 => 'mistral',
				'name'               => 'Mistral AI',
				'protocol'           => 'openai_compat',
				'base_url'           => 'https://api.mistral.ai/v1',
				'capabilities'       => [ 'embedding', 'ranking' ],
				'supports_models'    => true,
				'requires_key'       => true,
				'key_placeholder'    => '...',
				'default_embedding'  => 'mistral-embed',
				'default_ranking'    => 'mistral-small-latest',
				'terms_url'          => 'https://mistral.ai/terms/',
				'website_url'        => 'https://api.mistral.ai',
				'preset_embeddings'  => [
					[ 'id' => 'mistral-embed', 'name' => 'mistral-embed' ],
				],
				'preset_rankings'    => [
					[ 'id' => 'mistral-small-latest', 'name' => 'mistral-small-latest' ],
					[ 'id' => 'mistral-large-latest', 'name' => 'mistral-large-latest' ],
				],
			],
			'together' => [
				'id'                 => 'together',
				'name'               => 'Together AI',
				'protocol'           => 'openai_compat',
				'base_url'           => 'https://api.together.xyz/v1',
				'capabilities'       => [ 'embedding', 'ranking' ],
				'supports_models'    => true,
				'requires_key'       => true,
				'key_placeholder'    => '...',
				'default_embedding'  => 'BAAI/bge-large-en-v1.5',
				'default_ranking'    => 'meta-llama/Meta-Llama-3.1-8B-Instruct-Turbo',
				'website_url'        => 'https://www.together.ai/',
				'preset_embeddings'  => [
					[ 'id' => 'BAAI/bge-large-en-v1.5', 'name' => 'BAAI/bge-large-en-v1.5' ],
					[ 'id' => 'togethercomputer/m2-bert-80M-8k-retrieval', 'name' => 'togethercomputer/m2-bert-80M-8k-retrieval' ],
				],
				'preset_rankings'    => [
					[ 'id' => 'meta-llama/Meta-Llama-3.1-8B-Instruct-Turbo', 'name' => 'meta-llama/Meta-Llama-3.1-8B-Instruct-Turbo' ],
					[ 'id' => 'meta-llama/Meta-Llama-3.1-70B-Instruct-Turbo', 'name' => 'meta-llama/Meta-Llama-3.1-70B-Instruct-Turbo' ],
				],
			],
			'fireworks' => [
				'id'                 => 'fireworks',
				'name'               => 'Fireworks AI',
				'protocol'           => 'openai_compat',
				'base_url'           => 'https://api.fireworks.ai/inference/v1',
				'capabilities'       => [ 'embedding', 'ranking' ],
				'supports_models'    => true,
				'requires_key'       => true,
				'key_placeholder'    => 'fw_...',
				'default_embedding'  => 'nomic-ai/nomic-embed-text-v1.5',
				'default_ranking'    => 'accounts/fireworks/models/llama-v3p1-8b-instruct',
				'website_url'        => 'https://fireworks.ai/',
				'preset_embeddings'  => [
					[ 'id' => 'nomic-ai/nomic-embed-text-v1.5', 'name' => 'nomic-ai/nomic-embed-text-v1.5' ],
					[ 'id' => 'WhereIsAI/UAE-Large-V1', 'name' => 'WhereIsAI/UAE-Large-V1' ],
				],
				'preset_rankings'    => [
					[ 'id' => 'accounts/fireworks/models/llama-v3p1-8b-instruct', 'name' => 'llama-v3p1-8b-instruct' ],
					[ 'id' => 'accounts/fireworks/models/llama-v3p1-70b-instruct', 'name' => 'llama-v3p1-70b-instruct' ],
				],
			],
			'twelvelabs' => [
				'id'                 => 'twelvelabs',
				'name'               => 'TwelveLabs',
				'protocol'           => 'twelvelabs',
				'base_url'           => 'https://api.twelvelabs.io/v1.3',
				'capabilities'       => [ 'embedding' ],
				'supports_models'    => false,
				'requires_key'       => true,
				'key_placeholder'    => 'tlk_...',
				'default_embedding'  => 'Marengo-retrieval-2.7',
				'default_ranking'    => '',
				'website_url'        => 'https://www.twelvelabs.io/',
				'preset_embeddings'  => [
					[ 'id' => 'Marengo-retrieval-2.7', 'name' => 'Marengo-retrieval-2.7' ],
				],
				'preset_rankings'    => [],
			],
			'xai' => [
				'id'                 => 'xai',
				'name'               => 'xAI (Grok)',
				'protocol'           => 'openai_compat',
				'base_url'           => 'https://api.x.ai/v1',
				'capabilities'       => [ 'ranking' ],
				'supports_models'    => true,
				'requires_key'       => true,
				'key_placeholder'    => 'xai-...',
				'default_embedding'  => '',
				'default_ranking'    => 'grok-3-mini',
				'website_url'        => 'https://x.ai/',
				'preset_embeddings'  => [],
				'preset_rankings'    => [
					[ 'id' => 'grok-3-mini', 'name' => 'grok-3-mini' ],
					[ 'id' => 'grok-3', 'name' => 'grok-3' ],
				],
			],
			'dashscope' => [
				'id'                 => 'dashscope',
				'name'               => 'Alibaba Cloud Model Studio (Qwen DashScope)',
				'protocol'           => 'openai_compat',
				'base_url'           => 'https://dashscope-intl.aliyuncs.com/compatible-mode/v1',
				'capabilities'       => [ 'embedding', 'ranking' ],
				'supports_models'    => true,
				'requires_key'       => true,
				'key_placeholder'    => 'sk-...',
				'default_embedding'  => 'text-embedding-v3',
				'default_ranking'    => 'qwen-plus',
				'website_url'        => 'https://www.alibabacloud.com/',
				'preset_embeddings'  => [
					[ 'id' => 'text-embedding-v3', 'name' => 'text-embedding-v3' ],
					[ 'id' => 'text-embedding-v4', 'name' => 'text-embedding-v4' ],
				],
				'preset_rankings'    => [
					[ 'id' => 'qwen-plus', 'name' => 'qwen-plus' ],
					[ 'id' => 'qwen-turbo', 'name' => 'qwen-turbo' ],
					[ 'id' => 'qwen-max', 'name' => 'qwen-max' ],
				],
			],
			'cloudflare' => [
				'id'                 => 'cloudflare',
				'name'               => 'Cloudflare Workers AI',
				'protocol'           => 'openai_compat',
				'base_url'           => 'https://api.cloudflare.com/client/v4/accounts/{account_id}/ai/v1',
				'capabilities'       => [ 'embedding', 'ranking' ],
				'supports_models'    => false,
				'requires_key'       => true,
				'requires_account_id'=> true,
				'key_placeholder'    => '...',
				'default_embedding'  => '@cf/baai/bge-base-en-v1.5',
				'default_ranking'    => '@cf/meta/llama-3.1-8b-instruct',
				'website_url'        => 'https://www.cloudflare.com/',
				'preset_embeddings'  => [
					[ 'id' => '@cf/baai/bge-base-en-v1.5', 'name' => '@cf/baai/bge-base-en-v1.5' ],
					[ 'id' => '@cf/baai/bge-large-en-v1.5', 'name' => '@cf/baai/bge-large-en-v1.5' ],
					[ 'id' => '@cf/baai/bge-m3', 'name' => '@cf/baai/bge-m3' ],
				],
				'preset_rankings'    => [
					[ 'id' => '@cf/meta/llama-3.1-8b-instruct', 'name' => '@cf/meta/llama-3.1-8b-instruct' ],
					[ 'id' => '@cf/meta/llama-3.3-70b-instruct-fp8-fast', 'name' => '@cf/meta/llama-3.3-70b-instruct-fp8-fast' ],
				],
			],
			'arvancloud' => [
				'id'                 => 'arvancloud',
				'name'               => 'ArvanCloud AI',
				'protocol'           => 'openai_compat',
				'base_url'           => 'https://api.arvancloudai.ir/v1',
				'capabilities'       => [ 'embedding', 'ranking' ],
				'supports_models'    => true,
				'requires_key'       => true,
				'key_placeholder'    => '...',
				'default_embedding'  => 'text-embedding-3-small',
				'default_ranking'    => 'gpt-4o-mini',
				'website_url'        => 'https://www.arvancloud.ir/',
				'preset_embeddings'  => [
					[ 'id' => 'text-embedding-3-small', 'name' => 'text-embedding-3-small' ],
				],
				'preset_rankings'    => [
					[ 'id' => 'gpt-4o-mini', 'name' => 'gpt-4o-mini' ],
				],
			],
			'metisai' => [
				'id'                 => 'metisai',
				'name'               => 'MetisAI',
				'protocol'           => 'openai_compat',
				'base_url'           => 'https://api.metisai.ir/openai/v1',
				'capabilities'       => [ 'embedding', 'ranking' ],
				'supports_models'    => true,
				'requires_key'       => true,
				'key_placeholder'    => 'tpsg-...',
				'default_embedding'  => 'text-embedding-3-small',
				'default_ranking'    => 'gpt-4o-mini',
				'website_url'        => 'https://metisai.ir/',
				'preset_embeddings'  => [
					[ 'id' => 'text-embedding-3-small', 'name' => 'text-embedding-3-small' ],
					[ 'id' => 'text-embedding-3-large', 'name' => 'text-embedding-3-large' ],
				],
				'preset_rankings'    => [
					[ 'id' => 'gpt-4o-mini', 'name' => 'gpt-4o-mini' ],
					[ 'id' => 'gpt-4o', 'name' => 'gpt-4o' ],
				],
			],
			'liara' => [
				'id'                 => 'liara',
				'name'               => 'Liara AI',
				'protocol'           => 'openai_compat',
				'base_url'           => 'https://ai.liara.ir/api/v1',
				'capabilities'       => [ 'embedding', 'ranking' ],
				'supports_models'    => true,
				'requires_key'       => true,
				'key_placeholder'    => '...',
				'default_embedding'  => 'openai/text-embedding-3-small',
				'default_ranking'    => 'openai/gpt-4o-mini',
				'website_url'        => 'https://liara.ir/',
				'preset_embeddings'  => [
					[ 'id' => 'openai/text-embedding-3-small', 'name' => 'openai/text-embedding-3-small' ],
				],
				'preset_rankings'    => [
					[ 'id' => 'openai/gpt-4o-mini', 'name' => 'openai/gpt-4o-mini' ],
					[ 'id' => 'google/gemini-2.5-flash', 'name' => 'google/gemini-2.5-flash' ],
				],
			],
			'heroai' => [
				'id'                 => 'heroai',
				'name'               => 'HeroAI',
				'protocol'           => 'openai_compat',
				'base_url'           => 'https://api.heroai.ir/v1',
				'capabilities'       => [ 'embedding', 'ranking' ],
				'supports_models'    => true,
				'requires_key'       => true,
				'key_placeholder'    => 'sk-...',
				'default_embedding'  => 'text-embedding-3-small',
				'default_ranking'    => 'gpt-4o-mini',
				'website_url'        => 'https://heroai.ir/',
				'preset_embeddings'  => [
					[ 'id' => 'text-embedding-3-small', 'name' => 'text-embedding-3-small' ],
				],
				'preset_rankings'    => [
					[ 'id' => 'gpt-4o-mini', 'name' => 'gpt-4o-mini' ],
				],
			],
			'talkbot' => [
				'id'                 => 'talkbot',
				'name'               => 'TalkBot',
				'protocol'           => 'openai_compat',
				'base_url'           => 'https://api.talkbot.ir/v1',
				'capabilities'       => [ 'embedding', 'ranking' ],
				'supports_models'    => true,
				'requires_key'       => true,
				'key_placeholder'    => 'sk-...',
				'default_embedding'  => 'text-embedding-3-small',
				'default_ranking'    => 'gpt-4o-mini',
				'website_url'        => 'https://talkbot.ir/',
				'preset_embeddings'  => [
					[ 'id' => 'text-embedding-3-small', 'name' => 'text-embedding-3-small' ],
				],
				'preset_rankings'    => [
					[ 'id' => 'gpt-4o-mini', 'name' => 'gpt-4o-mini' ],
				],
			],
			'cupai' => [
				'id'                 => 'cupai',
				'name'               => 'CupAI',
				'protocol'           => 'openai_compat',
				'base_url'           => 'https://api.cupai.ir/v1',
				'capabilities'       => [ 'embedding', 'ranking' ],
				'supports_models'    => true,
				'requires_key'       => true,
				'key_placeholder'    => 'sk-...',
				'default_embedding'  => 'text-embedding-3-small',
				'default_ranking'    => 'gpt-4o-mini',
				'website_url'        => 'https://cupai.ir/',
				'preset_embeddings'  => [
					[ 'id' => 'text-embedding-3-small', 'name' => 'text-embedding-3-small' ],
				],
				'preset_rankings'    => [
					[ 'id' => 'gpt-4o-mini', 'name' => 'gpt-4o-mini' ],
				],
			],
			'hooshang' => [
				'id'                 => 'hooshang',
				'name'               => 'Hooshang',
				'protocol'           => 'openai_compat',
				'base_url'           => 'https://hushang.cloud/v1',
				'capabilities'       => [ 'embedding', 'ranking' ],
				'supports_models'    => true,
				'requires_key'       => true,
				'key_placeholder'    => 'sk-...',
				'default_embedding'  => 'text-embedding-3-small',
				'default_ranking'    => 'gpt-4o-mini',
				'website_url'        => 'https://hushang.cloud/',
				'preset_embeddings'  => [
					[ 'id' => 'text-embedding-3-small', 'name' => 'text-embedding-3-small' ],
				],
				'preset_rankings'    => [
					[ 'id' => 'gpt-4o-mini', 'name' => 'gpt-4o-mini' ],
				],
			],
			'hormouz' => [
				'id'                 => 'hormouz',
				'name'               => 'Hormouz',
				'protocol'           => 'openai_compat',
				'base_url'           => 'https://api.hormouz.net/v1',
				'capabilities'       => [ 'embedding', 'ranking' ],
				'supports_models'    => true,
				'requires_key'       => true,
				'key_placeholder'    => 'sk-...',
				'default_embedding'  => 'text-embedding-3-small',
				'default_ranking'    => 'gpt-4o-mini',
				'website_url'        => 'https://api.hormouz.net',
				'preset_embeddings'  => [
					[ 'id' => 'text-embedding-3-small', 'name' => 'text-embedding-3-small' ],
				],
				'preset_rankings'    => [
					[ 'id' => 'gpt-4o-mini', 'name' => 'gpt-4o-mini' ],
				],
			],
			'custom' => [
				'id'                 => 'custom',
				'name'               => 'Custom OpenAI-Compatible / Self-Hosted Ollama',
				'protocol'           => 'openai_compat',
				'base_url'           => '',
				'capabilities'       => [ 'embedding', 'ranking' ],
				'supports_models'    => true,
				'requires_key'       => false,
				'requires_base_url'  => true,
				'key_placeholder'    => 'Optional for local Ollama',
				'default_embedding'  => 'nomic-embed-text',
				'default_ranking'    => 'llama3.2',
				'website_url'        => '',
				'preset_embeddings'  => [
					[ 'id' => 'nomic-embed-text', 'name' => 'nomic-embed-text (Ollama)' ],
					[ 'id' => 'mxbai-embed-large', 'name' => 'mxbai-embed-large (Ollama)' ],
					[ 'id' => 'bge-m3', 'name' => 'bge-m3 (Ollama)' ],
				],
				'preset_rankings'    => [
					[ 'id' => 'llama3.2', 'name' => 'llama3.2 (Ollama)' ],
					[ 'id' => 'qwen2.5:7b', 'name' => 'qwen2.5:7b (Ollama)' ],
				],
			],
		];
	}

	/**
	 * Retrieve a single provider definition, falling back to OpenRouter.
	 *
	 * @param string $provider_id Provider slug.
	 * @return array<string, mixed>
	 */
	public static function get( string $provider_id ): array {
		$all = self::get_all();
		return $all[ $provider_id ] ?? $all['openrouter'];
	}

	/**
	 * Check whether a provider ID is registered.
	 *
	 * @param string $provider_id Provider slug.
	 * @return bool
	 */
	public static function exists( string $provider_id ): bool {
		$all = self::get_all();
		return isset( $all[ $provider_id ] );
	}

	/**
	 * Return providers supporting a given capability ('embedding' or 'ranking').
	 *
	 * @param string $capability Capability name.
	 * @return array<string, array<string, mixed>>
	 */
	public static function get_by_capability( string $capability ): array {
		return array_filter(
			self::get_all(),
			static function ( $provider ) use ( $capability ) {
				return in_array( $capability, $provider['capabilities'], true );
			}
		);
	}

	/**
	 * Validate a custom OpenAI-compatible base URL.
	 * Allows HTTPS URLs or HTTP strictly on localhost / loopback for self-hosted Ollama.
	 *
	 * @param string $url Raw URL.
	 * @return string Sanitized URL without trailing slash, or empty string if invalid.
	 */
	public static function validate_custom_base_url( string $url ): string {
		$url = trim( $url );
		if ( '' === $url ) {
			return '';
		}

		$parts = wp_parse_url( $url );
		if ( ! is_array( $parts ) || empty( $parts['scheme'] ) || empty( $parts['host'] ) ) {
			return '';
		}

		$scheme = strtolower( $parts['scheme'] );
		$host   = strtolower( $parts['host'] );

		$is_localhost = in_array( $host, [ 'localhost', '127.0.0.1', '::1', '[::1]' ], true );

		if ( 'https' !== $scheme && ! ( 'http' === $scheme && $is_localhost ) ) {
			return '';
		}

		return untrailingslashit( esc_url_raw( $url ) );
	}

	/**
	 * Check whether a URL targets localhost / loopback.
	 *
	 * @param string $url URL to check.
	 * @return bool
	 */
	public static function is_localhost_url( string $url ): bool {
		$parts = wp_parse_url( $url );
		if ( ! is_array( $parts ) || empty( $parts['host'] ) ) {
			return false;
		}
		$host = strtolower( $parts['host'] );
		return in_array( $host, [ 'localhost', '127.0.0.1', '::1', '[::1]' ], true );
	}
}
